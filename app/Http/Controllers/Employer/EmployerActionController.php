<?php

namespace App\Http\Controllers\Employer;

use App\Http\Controllers\Controller;
use App\Services\GeminiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class EmployerActionController extends Controller
{
    public function storeJob(Request $request): RedirectResponse
    {
        $company = $this->company($request);
        $validated = $this->validateJob($request);
        [$salaryMin, $salaryMax] = $this->parseSalary($validated['salary']);

        $jobId = DB::table('jobs')->insertGetId($this->jobValues($validated, (int) $company->id, $salaryMin, $salaryMax) + ['created_at' => now()]);

        $this->notifyAdmins('job_submitted', 'Tin tuyển dụng mới cần kiểm duyệt', $validated['title'], 'job', $jobId);

        return back()->with('success', 'Tin tuyển dụng đã được gửi và đang chờ quản trị viên duyệt.');
    }

    public function updateJob(Request $request, int $job): RedirectResponse
    {
        $company = $this->company($request);
        $validated = $this->validateJob($request);
        [$salaryMin, $salaryMax] = $this->parseSalary($validated['salary']);
        $owned = DB::table('jobs')->where('id', $job)->where('company_id', $company->id)->exists();
        abort_unless($owned, 404);
        DB::table('jobs')->where('id', $job)->where('company_id', $company->id)
            ->update($this->jobValues($validated, (int) $company->id, $salaryMin, $salaryMax));
        $this->notifyAdmins('job_updated', 'Tin tuyển dụng đã được chỉnh sửa', $validated['title'], 'job', $job);
        return back()->with('success', 'Tin đã cập nhật và được chuyển lại sang hàng chờ kiểm duyệt.');
    }

    public function updateCompany(Request $request): RedirectResponse
    {
        $company = $this->company($request);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['required', 'string', 'max:40'],
            'website' => ['nullable', 'url', 'max:255'],
            'address' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:5000'],
            'tax_id' => ['required', 'string', 'max:32'],
            'business_license' => ['nullable', 'file', 'mimes:pdf,png,jpg,jpeg', 'max:10240'],
            'logo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif', 'max:2048'],
        ]);

        $updates = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'website' => $validated['website'] ?? null,
            'address' => $validated['address'],
            'description' => $validated['description'],
            'tax_id' => $validated['tax_id'],
            'updated_at' => now(),
        ];
        if ($request->hasFile('business_license')) {
            $updates['business_license_path'] = $request->file('business_license')->store('business-licenses', 'public');
        }
        if ($request->hasFile('logo')) {
            $oldLogo = $company->logo;
            $directory = public_path('uploads/companies/'.$company->id);
            if (! is_dir($directory)) {
                mkdir($directory, 0775, true);
            }
            $extension = strtolower($request->file('logo')->getClientOriginalExtension());
            $filename = time().'_'.bin2hex(random_bytes(6)).'.'.$extension;
            $request->file('logo')->move($directory, $filename);
            $updates['logo'] = '/uploads/companies/'.$company->id.'/'.$filename;
            if ($oldLogo) {
                if (str_starts_with($oldLogo, '/uploads/')) {
                    @unlink(public_path(ltrim($oldLogo, '/')));
                } else {
                    Storage::disk('public')->delete($oldLogo);
                }
            }
        }

        if ($company->tax_id !== $validated['tax_id'] || $request->hasFile('business_license')) {
            $updates['verification_status'] = 'pending';
            $updates['verification_feedback'] = null;
        }
        DB::table('companies')->where('id', $company->id)->update($updates);
        if (isset($updates['verification_status'])) {
            $this->notifyAdmins('company_updated', 'Hồ sơ doanh nghiệp cần xác minh', $validated['name'], 'company', (int) $company->id);
        }

        return back()->with('success', 'Thông tin công ty đã được lưu.');
    }

    public function setJobStatus(Request $request, int $job): RedirectResponse
    {
        $company = $this->company($request);
        $validated = $request->validate(['status' => ['required', 'in:approved,paused,closed']]);
        $owned = DB::table('jobs')->where('id', $job)->where('company_id', $company->id)->exists();
        abort_unless($owned, 404);
        DB::table('jobs')->where('id', $job)->where('company_id', $company->id)
            ->update(['status' => $validated['status'], 'updated_at' => now()]);
        return back()->with('success', 'Đã cập nhật trạng thái tin tuyển dụng.');
    }

    public function updateApplication(Request $request, int $application): RedirectResponse
    {
        $company = $this->company($request);
        $rules = ['status' => ['required', 'in:reviewing,interview,accepted,rejected']];
        if ($request->input('status') === 'interview') {
            $rules += [
                'date' => ['required', 'date', 'after_or_equal:today'],
                'time' => ['required', 'date_format:H:i'],
                'type' => ['required', 'in:online,offline'],
                'location' => $request->input('type') === 'online'
                    ? ['required', 'url', 'max:500']
                    : ['required', 'string', 'max:500'],
                'notes' => ['nullable', 'string', 'max:2000'],
            ];
        }
        $validated = $request->validate($rules);
        $applicationRow = DB::table('applications')->join('jobs', 'jobs.id', '=', 'applications.job_id')
            ->where('applications.id', $application)
            ->where('jobs.company_id', $company->id)
            ->where('applications.status', '<>', 'withdrawn')
            ->select('applications.candidate_id', 'applications.status')
            ->first();
        abort_unless($applicationRow, 404);

        if ($validated['status'] === 'interview') {
            DB::transaction(function () use ($application, $applicationRow, $validated): void {
                $interview = DB::table('interviews')
                    ->where('application_id', $application)
                    ->where('status', 'scheduled')
                    ->latest('scheduled_at')
                    ->first();
                $interviewValues = [
                    'scheduled_at' => $validated['date'].' '.$validated['time'].':00',
                    'type' => $validated['type'],
                    'location' => $validated['type'] === 'online' ? null : $validated['location'],
                    'meeting_url' => $validated['type'] === 'online' ? $validated['location'] : null,
                    'notes' => $validated['notes'] ?? null,
                    'updated_at' => now(),
                ];

                if ($interview) {
                    DB::table('interviews')->where('id', $interview->id)->update($interviewValues);
                } else {
                    DB::table('interviews')->insert($interviewValues + [
                        'application_id' => $application,
                        'status' => 'scheduled',
                        'created_at' => now(),
                    ]);
                }

                DB::table('applications')->where('id', $application)->update([
                    'status' => 'interview',
                    'updated_at' => now(),
                ]);
                $scheduledAt = \Illuminate\Support\Carbon::parse($interviewValues['scheduled_at'])->format('d/m/Y H:i');
                $this->notifyCandidate(
                    (int) $applicationRow->candidate_id,
                    'interview_scheduled',
                    'Bạn có lịch phỏng vấn mới',
                    'Nhà tuyển dụng đã mời bạn phỏng vấn lúc '.$scheduledAt.'.',
                    'application',
                    $application,
                );
            });

            return back()->with('success', 'Đã lưu lịch phỏng vấn và thông báo cho ứng viên.');
        }

        DB::table('applications')->where('id', $application)->update([
            'status' => $validated['status'],
            'updated_at' => now(),
        ]);
        if ($applicationRow->status !== $validated['status']) {
            $statusLabels = [
                'reviewing' => 'đang được xem xét',
                'accepted' => 'đã được chấp nhận',
                'rejected' => 'chưa được nhà tuyển dụng lựa chọn',
            ];
            $this->notifyCandidate(
                (int) $applicationRow->candidate_id,
                'application_'.$validated['status'],
                'Cập nhật hồ sơ ứng tuyển',
                'Hồ sơ ứng tuyển của bạn '.$statusLabels[$validated['status']].'.',
                'application',
                $application,
            );
        }

        return back()->with('success', 'Trạng thái hồ sơ ứng tuyển đã được cập nhật.');
    }

    public function updateInterviewResult(Request $request, int $interview): RedirectResponse
    {
        $company = $this->company($request);
        $validated = $request->validate([
            'status' => ['required', 'in:accepted,rejected'],
        ]);
        $interviewRow = DB::table('interviews')
            ->join('applications', 'applications.id', '=', 'interviews.application_id')
            ->join('jobs', 'jobs.id', '=', 'applications.job_id')
            ->where('interviews.id', $interview)
            ->where('interviews.status', 'scheduled')
            ->where('jobs.company_id', $company->id)
            ->where('applications.status', 'interview')
            ->select('applications.id as application_id', 'applications.candidate_id')
            ->first();
        abort_unless($interviewRow, 404);

        DB::transaction(function () use ($interview, $interviewRow, $validated): void {
            DB::table('interviews')->where('id', $interview)->update([
                'status' => 'completed',
                'updated_at' => now(),
            ]);
            DB::table('applications')->where('id', $interviewRow->application_id)->update([
                'status' => $validated['status'],
                'updated_at' => now(),
            ]);
            $statusLabel = $validated['status'] === 'accepted' ? 'đã được chấp nhận' : 'chưa được nhà tuyển dụng lựa chọn';
            $this->notifyCandidate(
                (int) $interviewRow->candidate_id,
                'interview_'.$validated['status'],
                'Kết quả phỏng vấn',
                'Kết quả phỏng vấn của bạn: '.$statusLabel.'.',
                'application',
                (int) $interviewRow->application_id,
            );
        });

        return back()->with('success', 'Đã lưu kết quả phỏng vấn và thông báo cho ứng viên.');
    }

    public function downloadApplicationCv(Request $request, int $application): StreamedResponse
    {
        $company = $this->company($request);
        $cv = $this->applicationCv($application, (int) $company->id);

        abort_unless(
            $cv && $cv->file_type !== 'archhire-builder' && Storage::exists($cv->file_path),
            404,
        );

        return Storage::download($cv->file_path, $cv->file_name);
    }

    public function viewApplicationCv(Request $request, int $application): StreamedResponse
    {
        $company = $this->company($request);
        $cv = $this->applicationCv($application, (int) $company->id);
        abort_unless($cv && $cv->file_type !== 'archhire-builder' && Storage::exists($cv->file_path), 404);

        $extension = strtolower(pathinfo($cv->file_name, PATHINFO_EXTENSION));
        $contentType = match ($extension) {
            'pdf' => 'application/pdf',
            'doc' => 'application/msword',
            'docx' => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            default => abort(415, 'Định dạng CV này không hỗ trợ xem trực tiếp.'),
        };

        return Storage::response($cv->file_path, basename($cv->file_name), [
            'Content-Type' => $contentType,
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ], 'inline');
    }

    private function applicationCv(int $application, int $companyId): ?object
    {
        return DB::table('applications')
            ->join('jobs', 'jobs.id', '=', 'applications.job_id')
            ->join('cvs', 'cvs.id', '=', 'applications.cv_id')
            ->where('applications.id', $application)
            ->where('jobs.company_id', $companyId)
            ->select('cvs.file_name', 'cvs.file_path', 'cvs.file_type')
            ->first();
    }

    public function scheduleInterview(Request $request): RedirectResponse
    {
        $company = $this->company($request);
        $locationRules = $request->input('type') === 'online'
            ? ['required', 'url', 'max:500']
            : ['required', 'string', 'max:500'];
        $validated = $request->validate([
            'application_id' => ['required', 'integer'],
            'date' => ['required', 'date', 'after_or_equal:today'],
            'time' => ['required', 'date_format:H:i'],
            'type' => ['required', 'in:online,offline'],
            'location' => $locationRules,
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);
        $application = DB::table('applications')->join('jobs', 'jobs.id', '=', 'applications.job_id')
            ->where('applications.id', $validated['application_id'])->where('jobs.company_id', $company->id)
            ->select('applications.*')->first();
        abort_unless($application && ! in_array($application->status, ['accepted', 'rejected', 'withdrawn'], true), 404);

        DB::table('interviews')->insert([
            'application_id' => $application->id,
            'scheduled_at' => $validated['date'].' '.$validated['time'].':00',
            'type' => $validated['type'],
            'location' => $validated['type'] === 'online' ? null : $validated['location'],
            'meeting_url' => $validated['type'] === 'online' ? $validated['location'] : null,
            'notes' => $validated['notes'] ?? null,
            'status' => 'scheduled',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('applications')->where('id', $application->id)->update(['status' => 'interview', 'updated_at' => now()]);
        $this->notifyCandidate((int) $application->candidate_id, 'interview_scheduled', 'Bạn có lịch phỏng vấn mới', 'Nhà tuyển dụng đã gửi lịch phỏng vấn cho hồ sơ của bạn.', 'application', (int) $application->id);

        return back()->with('success', 'Đã lập lịch và gửi thông báo phỏng vấn cho ứng viên.');
    }

    public function markNotificationRead(Request $request, int $notification): RedirectResponse
    {
        $this->company($request);
        DB::table('notifications')->where('id', $notification)->where('user_id', $request->user()->id)
            ->update(['is_read' => true]);
        return back();
    }

    public function markAllNotificationsRead(Request $request): RedirectResponse
    {
        $this->company($request);
        DB::table('notifications')->where('user_id', $request->user()->id)->update(['is_read' => true]);
        return back()->with('success', 'Đã đánh dấu tất cả thông báo là đã đọc.');
    }

    private function company(Request $request): object
    {
        $user = $request->user();
        abort_unless($user && strtolower($user->role) === 'employer', 403);
        $company = DB::table('companies')->where('user_id', $user->id)->first();
        abort_unless($company, 404);
        return $company;
    }

    private function validateJob(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'category_id' => ['required', 'integer', 'exists:job_categories,id'],
            'type' => ['required', 'string', 'max:32'],
            'location' => ['required', 'string', 'max:100'],
            'salary' => ['required', 'string', 'max:100'],
            'level' => ['nullable', 'string', 'max:100'],
            'deadline' => ['required', 'date', 'after_or_equal:today'],
            'description' => ['required', 'string', 'max:5000'],
            'requirements' => ['required', 'string', 'max:4000'],
            'benefits' => ['nullable', 'string', 'max:3000'],
        ]);
    }

    private function jobValues(array $validated, int $companyId, float $salaryMin, float $salaryMax): array
    {
        return [
            'company_id' => $companyId,
            'category_id' => $validated['category_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'requirements' => $validated['requirements'],
            'benefits' => $validated['benefits'] ?? null,
            'salary_min' => $salaryMin,
            'salary_max' => $salaryMax,
            'location' => $validated['location'],
            'experience' => $validated['level'] ?? null,
            'employment_type' => $this->employmentType($validated['type']),
            'deadline' => $validated['deadline'],
            'status' => 'pending',
            'updated_at' => now(),
        ];
    }

    private function parseSalary(string $salary): array
    {
        preg_match_all('/\d+(?:[.,]\d+)?/', str_replace(',', '.', $salary), $matches);
        if (count($matches[0]) === 0) {
            abort(422, 'Mức lương cần có ít nhất một giá trị số.');
        }
        $numbers = array_map(static fn (string $number): float => (float) $number, $matches[0]);
        $multiplier = str_contains(mb_strtolower($salary), 'tỷ') ? 1000000000 : (str_contains(mb_strtolower($salary), 'triệu') ? 1000000 : 1);
        return [min($numbers) * $multiplier, max($numbers) * $multiplier];
    }

    private function employmentType(string $type): string
    {
        return match (mb_strtolower($type)) {
            'bán thời gian', 'part-time' => 'part_time',
            'thực tập', 'internship' => 'internship',
            'hybrid' => 'hybrid',
            'remote' => 'remote',
            default => 'full_time',
        };
    }

    private function notifyAdmins(string $type, string $title, string $message, string $referenceType, int $referenceId): void
    {
        $admins = DB::table('users')->whereIn('role', ['admin', 'mod'])->pluck('id');
        foreach ($admins as $adminId) {
            DB::table('notifications')->insert([
                'user_id' => $adminId, 'type' => $type, 'title' => $title, 'message' => $message,
                'reference_type' => $referenceType, 'reference_id' => $referenceId, 'is_read' => false, 'created_at' => now(),
            ]);
        }
    }

    private function notifyCandidate(int $candidateId, string $type, string $title, string $message, string $referenceType, int $referenceId): void
    {
        $userId = DB::table('candidates')->where('id', $candidateId)->value('user_id');
        if ($userId) {
            DB::table('notifications')->insert([
                'user_id' => $userId, 'type' => $type, 'title' => $title, 'message' => $message,
                'reference_type' => $referenceType, 'reference_id' => $referenceId, 'is_read' => false, 'created_at' => now(),
            ]);
        }
    }

    public function generateJdWithAi(Request $request, GeminiService $gemini)
    {
        $this->company($request);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'keywords' => ['nullable', 'string', 'max:1000'],
            'level' => ['nullable', 'string', 'max:100'],
        ]);

        $level = trim((string) ($validated['level'] ?? ''));
        $keywords = trim((string) ($validated['keywords'] ?? ''));
        $prompt = <<<PROMPT
Bạn là chuyên gia tuyển dụng nhân sự (HR). Hãy viết mô tả công việc (JD) bằng tiếng Việt chuyên nghiệp cho vị trí:
- Chức danh: {$validated['title']}
- Cấp bậc: {$level}
- Kỹ năng/Từ khóa yêu cầu: {$keywords}

Trả về JSON hợp lệ, không dùng markdown, với đúng 3 trường sau:
{
  "description": "Mô tả trách nhiệm công việc chính",
  "requirements": "Yêu cầu về kỹ năng, kinh nghiệm",
  "benefits": "Quyền lợi và chế độ đãi ngộ hấp dẫn"
}
Mỗi trường nên có nhiều gạch đầu dòng "- " và không chứa ký tự xuống dòng ngoài JSON.
PROMPT;

        try {
            $jsonResult = $gemini->generateText($prompt, true);
            $data = json_decode($jsonResult, true);

            if (!is_array($data) || !isset($data['description'], $data['requirements'], $data['benefits'])) {
                throw new \RuntimeException('Gemini trả về JSON không hợp lệ.');
            }

            return response()->json(['status' => 'success', 'data' => $data]);
        } catch (\Throwable $exception) {
            report($exception);

            return response()->json([
                'status' => 'error',
                'message' => 'Không thể tạo nội dung lúc này, vui lòng thử lại.',
            ], 502);
        }
    }
}
