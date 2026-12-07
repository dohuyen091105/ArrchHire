<?php

namespace App\Http\Controllers\Candidate;

use App\Http\Controllers\Controller;
use App\Models\Candidate;
use App\Services\CandidateAiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Smalot\PdfParser\Parser;

class CandidateActionController extends Controller
{
    public function saveJob(Request $request): RedirectResponse
    {
        $candidate = $this->candidate($request);
        $validated = $request->validate(['job_id' => ['required', 'integer', 'exists:jobs,id']]);
        $job = DB::table('jobs')->where('id', $validated['job_id'])->where('status', 'approved')->first();
        abort_unless($job, 404); // Lỗi không có quyền truy cập nếu công việc không tồn tại hoặc không được phê duyệt

        $savedJob = DB::table('saved_jobs')
            ->where('candidate_id', $candidate->id)
            ->where('job_id', $job->id);

        if ($savedJob->exists()) {
            $savedJob->delete();
            $message = 'Đã bỏ lưu công việc.';
        } else {
            DB::table('saved_jobs')->insertOrIgnore([
                'candidate_id' => $candidate->id,
                'job_id' => $job->id,
                'created_at' => now(),
            ]);
            $message = 'Đã lưu công việc.';
        }

        return back()->with('status', $message);
    }

    public function apply(Request $request): RedirectResponse
    {
        $candidate = $this->candidate($request);
        $validated = $request->validate([
            'job_id' => ['required', 'integer', 'exists:jobs,id'],
            'full_name' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:20', 'regex:/^[0-9+\s().-]{8,20}$/'],
            'address' => ['nullable', 'string', 'max:255'],
            'cover_letter' => ['nullable', 'string', 'max:1000'],
            'cv_id' => [
                'nullable',
                'required_without:cv',
                'integer',
                Rule::exists('cvs', 'id')->where(fn ($query) => $query->where('candidate_id', $candidate->id)
                    ->where(fn ($cvQuery) => $cvQuery->whereNull('file_type')->orWhere('file_type', '<>', 'archhire-builder'))),
            ],
            'cv' => ['nullable', 'required_without:cv_id', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
            'agree_terms' => ['accepted'],
        ]);

        $job = DB::table('jobs')
            ->where('id', $validated['job_id'])
            ->where('status', 'approved')
            ->where(fn ($query) => $query->whereNull('deadline')->orWhereDate('deadline', '>=', today()))
            ->first();

        abort_unless($job, 404); 

        $existingApplication = DB::table('applications')
            ->where('candidate_id', $candidate->id)
            ->where('job_id', $job->id)
            ->first();

        if ($existingApplication && $existingApplication->status !== 'withdrawn') {
            return back()->withErrors(['job_id' => 'Bạn đã ứng tuyển vị trí này rồi.'])->withInput();
        }

        $path = isset($validated['cv']) ? $validated['cv']->store('candidate-cvs') : null;

        try {
            $applicationId = DB::transaction(function () use ($validated, $candidate, $job, $path, $existingApplication): ?int {
                $cvId = $validated['cv_id'] ?? null;
                if ($path) {
                    $hasDefaultCv = DB::table('cvs')->where('candidate_id', $candidate->id)->where('is_default', true)->exists();
                    $cvId = DB::table('cvs')->insertGetId([
                        'candidate_id' => $candidate->id,
                        'file_name' => $validated['cv']->getClientOriginalName(),
                        'file_path' => $path,
                        'file_type' => $validated['cv']->getMimeType(),
                        'file_size' => $validated['cv']->getSize(),
                        'is_default' => ! $hasDefaultCv,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                if ($existingApplication?->status === 'withdrawn') {
                    DB::table('applications')
                        ->where('id', $existingApplication->id)
                        ->where('candidate_id', $candidate->id)
                        ->where('status', 'withdrawn')
                        ->update([
                            'cv_id' => $cvId,
                            'cover_letter' => $validated['cover_letter'] ?? null,
                            'applicant_name' => $validated['full_name'],
                            'applicant_email' => $validated['email'],
                            'applicant_phone' => $validated['phone'],
                            'applicant_address' => $validated['address'] ?? null,
                            'status' => 'pending',
                            'applied_at' => now(),
                            'updated_at' => now(),
                        ]);

                    return (int) $existingApplication->id;
                }

                return DB::table('applications')->insertGetId([
                    'job_id' => $job->id,
                    'candidate_id' => $candidate->id,
                    'cv_id' => $cvId,
                    'cover_letter' => $validated['cover_letter'] ?? null,
                    'applicant_name' => $validated['full_name'],
                    'applicant_email' => $validated['email'],
                    'applicant_phone' => $validated['phone'],
                    'applicant_address' => $validated['address'] ?? null,
                    'status' => 'pending',
                    'applied_at' => now(),
                    'updated_at' => now(),
                ]);
            });

            if ($applicationId === null) {
                if ($path) {
                    Storage::delete($path);
                }

                return back()->withErrors(['job_id' => 'Bạn đã ứng tuyển vị trí này rồi.'])->withInput();
            }
        } catch (\Throwable $exception) {
            if ($path) {
                Storage::delete($path);
            }
            throw $exception;
        }

        return redirect("/views/candidate/application-detail.php?id={$applicationId}")
            ->with('status', $existingApplication?->status === 'withdrawn'
                ? 'Đã ứng tuyển lại vị trí này thành công.'
                : 'Đã gửi hồ sơ ứng tuyển thành công.');
    }

    public function withdrawApplication(Request $request, int $application): RedirectResponse
    {
        $candidate = $this->candidate($request);
        $record = DB::table('applications')
            ->where('id', $application)
            ->where('candidate_id', $candidate->id)
            ->first();
        abort_unless($record, 404);

        if (! in_array($record->status, ['pending', 'reviewing', 'interview'], true)) {
            return back()->withErrors(['application' => 'Không thể hủy đơn ở trạng thái hiện tại.']);
        }

        DB::transaction(function () use ($application, $candidate): void {
            $updated = DB::update(
                "UPDATE applications
                 SET status = ?, updated_at = ?
                 WHERE id = ? AND candidate_id = ?",
                ['withdrawn', now(), $application, $candidate->id],
            );
            if ($updated !== 1) {
                throw new \RuntimeException('Không thể hủy đơn ứng tuyển.');
            }

            DB::table('interviews')
                ->where('application_id', $application)
                ->where('status', 'scheduled')
                ->update(['status' => 'cancelled', 'updated_at' => now()]);
        });

        return back()->with('status', 'Đã hủy đơn ứng tuyển.');
    }

    public function updateApplicationCv(Request $request, int $application): RedirectResponse
    {
        $candidate = $this->candidate($request);
        $validated = $request->validate([
            'cv_id' => [
                'nullable',
                'required_without:cv',
                'integer',
                Rule::exists('cvs', 'id')->where(fn ($query) => $query->where('candidate_id', $candidate->id)
                    ->where(fn ($cvQuery) => $cvQuery->whereNull('file_type')->orWhere('file_type', '<>', 'archhire-builder'))),
            ],
            'cv' => ['nullable', 'required_without:cv_id', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);
        $record = DB::table('applications')
            ->where('id', $application)
            ->where('candidate_id', $candidate->id)
            ->first();
        abort_unless($record, 404);

        if (! in_array($record->status, ['pending', 'reviewing', 'interview'], true)) {
            return back()->withErrors(['cv' => 'Không thể chỉnh sửa CV sau khi đơn đã có kết quả cuối cùng.']);
        }

        $path = isset($validated['cv']) ? $validated['cv']->store('candidate-cvs') : null;

        try {
            DB::transaction(function () use ($validated, $candidate, $application, $path): void {
                $cvId = $validated['cv_id'] ?? null;
                if ($path) {
                    $cvId = DB::table('cvs')->insertGetId([
                        'candidate_id' => $candidate->id,
                        'file_name' => $validated['cv']->getClientOriginalName(),
                        'file_path' => $path,
                        'file_type' => $validated['cv']->getMimeType(),
                        'file_size' => $validated['cv']->getSize(),
                        'is_default' => false,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }

                DB::table('applications')
                    ->where('id', $application)
                    ->where('candidate_id', $candidate->id)
                    ->update(['cv_id' => $cvId, 'updated_at' => now()]);
            });
        } catch (\Throwable $exception) {
            if ($path) {
                Storage::delete($path);
            }
            throw $exception;
        }

        return back()->with('status', 'Đã cập nhật CV trong đơn ứng tuyển.');
    }

    public function uploadCv(Request $request): RedirectResponse
    {
        $candidate = $this->candidate($request);
        $validated = $request->validate([
            'cv' => ['required', 'file', 'mimes:pdf,doc,docx', 'max:5120'],
        ]);
        $path = $validated['cv']->store('candidate-cvs');

        DB::transaction(function () use ($validated, $candidate, $path): void {
            $hasDefaultCv = DB::table('cvs')->where('candidate_id', $candidate->id)->where('is_default', true)->exists();
            DB::table('cvs')->insert([
                'candidate_id' => $candidate->id,
                'file_name' => $validated['cv']->getClientOriginalName(),
                'file_path' => $path,
                'file_type' => $validated['cv']->getMimeType(),
                'file_size' => $validated['cv']->getSize(),
                'is_default' => ! $hasDefaultCv,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return back()->with('status', 'Tải CV lên thành công.');
    }

    public function downloadCv(Request $request, int $cv): \Symfony\Component\HttpFoundation\StreamedResponse
    {
        $candidate = $this->candidate($request);
        $record = DB::table('cvs')->where('id', $cv)->where('candidate_id', $candidate->id)->first();
        abort_unless($record && $record->file_type !== 'archhire-builder' && Storage::exists($record->file_path), 404);

        return Storage::download($record->file_path, $record->file_name);
    }

    public function setDefaultCv(Request $request, int $cv): RedirectResponse
    {
        $candidate = $this->candidate($request);
        abort_unless(DB::table('cvs')->where('id', $cv)->where('candidate_id', $candidate->id)->exists(), 404);

        DB::transaction(function () use ($candidate, $cv): void {
            DB::table('cvs')->where('candidate_id', $candidate->id)->update(['is_default' => false]);
            DB::table('cvs')->where('id', $cv)->where('candidate_id', $candidate->id)->update(['is_default' => true]);
        });

        return back()->with('status', 'Đã đặt CV làm hồ sơ mặc định.');
    }

    public function deleteCv(Request $request, int $cv): RedirectResponse
    {
        $candidate = $this->candidate($request);
        $record = DB::table('cvs')->where('id', $cv)->where('candidate_id', $candidate->id)->first();
        abort_unless($record, 404);

        if (DB::table('applications')->where('cv_id', $cv)->exists()) {
            return back()->withErrors(['cv' => 'CV này đã được dùng trong hồ sơ ứng tuyển nên không thể xóa.']);
        }

        DB::transaction(function () use ($record, $cv): void {
            DB::table('cvs')->where('id', $cv)->delete();
            if ($record->file_type !== 'archhire-builder') {
                Storage::delete($record->file_path);
            }
        });

        return back()->with('status', 'Đã xóa CV.');
    }

    public function saveCvBuilder(Request $request): RedirectResponse
    {
        $candidate = $this->candidate($request);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'title' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:150'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:160'],
            'objective' => ['nullable', 'string', 'max:1200'],
            'experienceTitle' => ['nullable', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:120'],
            'experiencePeriod' => ['nullable', 'string', 'max:80'],
            'experienceLocation' => ['nullable', 'string', 'max:100'],
            'experienceDescription' => ['nullable', 'string', 'max:1600'],
            'school' => ['nullable', 'string', 'max:150'],
            'major' => ['nullable', 'string', 'max:120'],
            'educationPeriod' => ['nullable', 'string', 'max:80'],
            'educationNote' => ['nullable', 'string', 'max:1200'],
            'skills' => ['nullable', 'string', 'max:1000'],
        ]);

        $record = DB::table('cvs')
            ->where('candidate_id', $candidate->id)
            ->where('file_type', 'archhire-builder')
            ->first();

        $attributes = [
            'file_name' => $validated['name'].' - '.$validated['title'],
            'file_path' => 'builder-data',
            'file_type' => 'archhire-builder',
            'builder_data' => json_encode($validated, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE),
            'updated_at' => now(),
        ];

        if ($record) {
            DB::table('cvs')->where('id', $record->id)->update($attributes);
        } else {
            DB::table('cvs')->insert($attributes + [
                'candidate_id' => $candidate->id,
                'file_size' => 0,
                'is_default' => false,
                'created_at' => now(),
            ]);
        }

        return back()->with('status', 'Đã lưu CV vào tài khoản của bạn.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $user = $this->candidateUser($request);
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'new_password' => ['required', 'string', 'min:8', 'confirmed', 'different:current_password'],
        ]);

        $user->password = Hash::make($validated['new_password']);
        $user->save();

        return back()->with('status', 'Đổi mật khẩu thành công.');
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        $candidate = $this->candidate($request);
        $validated = $request->validate([
            'weekly_jobs' => ['sometimes', 'boolean'],
            'application_updates' => ['sometimes', 'boolean'],
            'profile_visible' => ['sometimes', 'boolean'],
        ]);

        $settings = collect(['weekly_jobs', 'application_updates', 'profile_visible'])
            ->mapWithKeys(fn (string $key): array => [$key => (bool) ($validated[$key] ?? false)])
            ->all();

        DB::table('candidate_preferences')->updateOrInsert(
            ['candidate_id' => $candidate->id],
            ['settings' => json_encode($settings, JSON_THROW_ON_ERROR), 'updated_at' => now(), 'created_at' => now()],
        );

        return back()->with('status', 'Đã lưu cài đặt thông báo và quyền riêng tư.');
    }

    public function markNotificationRead(Request $request, int $notification): RedirectResponse
    {
        $user = $this->candidateUser($request);
        $updated = DB::table('notifications')
            ->where('id', $notification)
            ->where('user_id', $user->id)
            ->update(['is_read' => true]);
        abort_unless($updated, 404);

        return back()->with('status', 'Đã đánh dấu thông báo đã đọc.');
    }

    public function markAllNotificationsRead(Request $request): RedirectResponse
    {
        $user = $this->candidateUser($request);
        DB::table('notifications')->where('user_id', $user->id)->where('is_read', false)->update(['is_read' => true]);

        return back()->with('status', 'Đã đánh dấu tất cả thông báo đã đọc.');
    }

    public function generateCoverLetter(Request $request, CandidateAiService $ai)
    {
        $candidate = $this->candidate($request);
        $validated = $request->validate([
            'job_id' => ['required', 'integer', 'exists:jobs,id'],
        ]);
        $job = DB::table('jobs')
            ->join('companies', 'companies.id', '=', 'jobs.company_id')
            ->where('jobs.id', $validated['job_id'])
            ->where('jobs.status', 'approved')
            ->select('jobs.*', 'companies.name as company_name')
            ->first();
        abort_unless($job, 404);

        $profile = [
            'name' => $candidate->full_name ?: $request->user()->name,
            'job_title' => $candidate->job_title,
            'city' => $candidate->city,
            'bio' => $candidate->bio,
        ];

        try {
            return response()->json([
                'status' => 'success',
                'data' => $ai->generateCoverLetter($profile, $job),
            ]);
        } catch (\Throwable $exception) {
            report($exception);
            return response()->json([
                'status' => 'error',
                'message' => 'Không thể tạo thư giới thiệu lúc này.',
            ], 502);
        }
    }

    public function analyzeCv(Request $request, CandidateAiService $ai)
    {
        $candidate = $this->candidate($request);
        $validated = $request->validate([
            'job_id' => ['required', 'integer', 'exists:jobs,id'],
            'cv_id' => ['nullable', 'integer'],
        ]);
        $job = DB::table('jobs')
            ->join('companies', 'companies.id', '=', 'jobs.company_id')
            ->where('jobs.id', $validated['job_id'])
            ->where('jobs.status', 'approved')
            ->select('jobs.*', 'companies.name as company_name')
            ->first();
        abort_unless($job, 404);

        $cvQuery = DB::table('cvs')
            ->where('candidate_id', $candidate->id)
            ->where(function ($query): void {
                $query->whereNull('file_type')->orWhere('file_type', '<>', 'archhire-builder');
            });
        $cv = isset($validated['cv_id'])
            ? (clone $cvQuery)->where('id', $validated['cv_id'])->first()
            : (clone $cvQuery)->where('is_default', true)->first();
        if (!$cv) {
            return response()->json([
                'status' => 'error',
                'message' => 'Bạn cần tải lên hoặc chọn một CV PDF để phân tích.',
            ], 422);
        }

        $extension = strtolower(pathinfo($cv->file_name ?: $cv->file_path, PATHINFO_EXTENSION));
        if (!str_contains((string) $cv->file_type, 'pdf') && $extension !== 'pdf') {
            return response()->json([
                'status' => 'error',
                'message' => 'Tính năng phân tích hiện hỗ trợ CV định dạng PDF.',
            ], 422);
        }
        if (!Storage::exists($cv->file_path)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Không tìm thấy file CV trong hệ thống.',
            ], 404);
        }

        try {
            $text = (new Parser())->parseFile(Storage::path($cv->file_path))->getText();
            $text = mb_substr(trim(preg_replace('/\s+/', ' ', $text) ?? $text), 0, 12000);
            if ($text === '') {
                throw new \RuntimeException('Không đọc được nội dung CV.');
            }

            return response()->json([
                'status' => 'success',
                'data' => $ai->analyzeCv($text, $job),
            ]);
        } catch (\Throwable $exception) {
            report($exception);
            return response()->json([
                'status' => 'error',
                'message' => 'Không thể phân tích CV lúc này.',
            ], 502);
        }
    }

    public function generateInterviewPrep(Request $request, CandidateAiService $ai)
    {
        $this->candidate($request);
        $validated = $request->validate([
            'job_id' => ['required', 'integer', 'exists:jobs,id'],
        ]);
        $job = DB::table('jobs')
            ->join('companies', 'companies.id', '=', 'jobs.company_id')
            ->where('jobs.id', $validated['job_id'])
            ->where('jobs.status', 'approved')
            ->select('jobs.*', 'companies.name as company_name')
            ->first();
        abort_unless($job, 404);

        try {
            return response()->json([
                'status' => 'success',
                'data' => $ai->generateInterviewPrep($job),
            ]);
        } catch (\Throwable $exception) {
            report($exception);
            return response()->json([
                'status' => 'error',
                'message' => 'Không thể tạo gợi ý phỏng vấn lúc này.',
            ], 502);
        }
    }

    private function candidate(Request $request): Candidate
    {
        return Candidate::firstOrCreate(
            ['user_id' => $this->candidateUser($request)->id],
            ['full_name' => $request->user()->name],
        );
    }

    private function candidateUser(Request $request)
    {
        $user = $request->user();
        abort_unless($user && $user->role === 'candidate', 403);

        return $user;
    }
}
