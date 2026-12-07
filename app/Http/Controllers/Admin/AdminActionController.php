<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class AdminActionController extends Controller
{
    public function updateAvatar(Request $request): RedirectResponse
    {
        $user = $this->admin($request);
        $validated = $request->validate([
            'avatar' => ['required', 'image', 'mimes:jpg,jpeg,png,gif', 'max:2048'],
        ]);

        $oldAvatar = $user->avatar;
        $directory = public_path('uploads/admins/'.$user->id);
        if (! is_dir($directory)) {
            mkdir($directory, 0775, true);
        }
        $extension = strtolower($request->file('avatar')->getClientOriginalExtension());
        $filename = time().'_'.bin2hex(random_bytes(6)).'.'.$extension;
        $request->file('avatar')->move($directory, $filename);
        $newAvatar = '/uploads/admins/'.$user->id.'/'.$filename;
        $user->avatar = $newAvatar;
        $user->save();
        if ($oldAvatar) {
            if (str_starts_with($oldAvatar, '/uploads/')) {
                @unlink(public_path(ltrim($oldAvatar, '/')));
            } else {
                Storage::disk('public')->delete($oldAvatar);
            }
        }

        return back()->with('success', 'Đã cập nhật ảnh đại diện quản trị viên.');
    }

    public function moderateJob(Request $request, int $job): RedirectResponse
    {
        $this->admin($request);
        $validated = $request->validate([
            'status' => ['required', 'in:approved,rejected,needs_revision'],
            'feedback' => ['nullable', 'string', 'max:2000'],
        ]);
        $jobRow = DB::table('jobs')->join('companies', 'companies.id', '=', 'jobs.company_id')
            ->where('jobs.id', $job)->select('jobs.title', 'companies.user_id')->first();
        abort_unless($jobRow, 404);
        DB::table('jobs')->where('id', $job)->update(['status' => $validated['status'], 'updated_at' => now()]);
        $message = $validated['feedback'] ?: 'Trạng thái tin tuyển dụng của bạn đã được cập nhật.';
        $this->notify($jobRow->user_id, 'job_'.$validated['status'], 'Cập nhật kiểm duyệt tin tuyển dụng', $message, 'job', $job);

        return back()->with('success', 'Đã cập nhật trạng thái kiểm duyệt tin tuyển dụng.');
    }

    public function bulkModerateJobs(Request $request): RedirectResponse
    {
        $this->admin($request);
        $validated = $request->validate([
            'job_ids' => ['required', 'array', 'min:1', 'max:100'],
            'job_ids.*' => ['required', 'integer', 'distinct', 'exists:jobs,id'],
            'status' => ['required', 'in:approved,rejected'],
        ]);
        DB::transaction(function () use ($validated): void {
            $jobs = DB::table('jobs')->join('companies', 'companies.id', '=', 'jobs.company_id')
                ->whereIn('jobs.id', $validated['job_ids'])
                ->select('jobs.id', 'jobs.title', 'companies.user_id')->get();
            foreach ($jobs as $job) {
                DB::table('jobs')->where('id', $job->id)->update(['status' => $validated['status'], 'updated_at' => now()]);
                $this->notify($job->user_id, 'job_'.$validated['status'], 'Cập nhật kiểm duyệt tin tuyển dụng', 'Trạng thái tin '.$job->title.' đã được cập nhật.', 'job', (int) $job->id);
            }
        });
        return back()->with('success', 'Đã cập nhật trạng thái cho các tin đã chọn.');
    }

    public function verifyCompany(Request $request, int $company): RedirectResponse
    {
        $admin = $this->admin($request);
        $validated = $request->validate([
            'verification_status' => ['required', 'in:verified,needs_revision,rejected'],
            'feedback' => ['nullable', 'string', 'max:2000'],
        ]);
        $companyRow = DB::table('companies')->where('id', $company)->first();
        abort_unless($companyRow, 404);
        DB::table('companies')->where('id', $company)->update([
            'verification_status' => $validated['verification_status'],
            'verification_feedback' => $validated['feedback'] ?? null,
            'updated_at' => now(),
        ]);
        $this->notify($companyRow->user_id, 'company_'.$validated['verification_status'], 'Cập nhật hồ sơ xác minh doanh nghiệp', $validated['feedback'] ?: 'Trạng thái hồ sơ doanh nghiệp đã được cập nhật.', 'company', $company);

        return back()->with('success', 'Đã cập nhật trạng thái xác minh doanh nghiệp.');
    }

    public function bulkVerifyCompanies(Request $request): RedirectResponse
    {
        $this->admin($request);
        $validated = $request->validate([
            'company_ids' => ['required', 'array', 'min:1', 'max:100'],
            'company_ids.*' => ['required', 'integer', 'distinct', 'exists:companies,id'],
            'verification_status' => ['required', 'in:verified,rejected'],
            'feedback' => ['nullable', 'string', 'max:2000'],
        ]);
        DB::transaction(function () use ($validated): void {
            $companies = DB::table('companies')->whereIn('id', $validated['company_ids'])->get(['id', 'name', 'user_id']);
            foreach ($companies as $company) {
                DB::table('companies')->where('id', $company->id)->update([
                    'verification_status' => $validated['verification_status'],
                    'verification_feedback' => $validated['feedback'] ?? null,
                    'updated_at' => now(),
                ]);
                $this->notify($company->user_id, 'company_'.$validated['verification_status'], 'Cập nhật hồ sơ xác minh doanh nghiệp', $validated['feedback'] ?: 'Trạng thái hồ sơ doanh nghiệp đã được cập nhật.', 'company', (int) $company->id);
            }
        });
        return back()->with('success', 'Đã cập nhật trạng thái xác minh cho các doanh nghiệp đã chọn.');
    }

    public function updateCompanyStatus(Request $request, int $company): RedirectResponse
    {
        $this->admin($request);
        $validated = $request->validate(['status' => ['required', 'in:approved,blocked']]);
        abort_unless(DB::table('companies')->where('id', $company)->exists(), 404);
        DB::table('companies')->where('id', $company)->update(['status' => $validated['status'], 'updated_at' => now()]);
        return back()->with('success', 'Đã cập nhật trạng thái doanh nghiệp.');
    }

    public function updateAccountStatus(Request $request, int $user): RedirectResponse
    {
        $this->admin($request);
        abort_if((int) $request->user()->id === $user, 422, 'Không thể khóa chính tài khoản đang đăng nhập.');
        $validated = $request->validate(['status' => ['required', 'in:active,blocked']]);
        abort_unless(DB::table('users')->where('id', $user)->exists(), 404);
        DB::table('users')->where('id', $user)->update(['status' => $validated['status'], 'updated_at' => now()]);
        return back()->with('success', 'Đã cập nhật trạng thái tài khoản.');
    }

    public function bulkUpdateAccountStatus(Request $request): RedirectResponse
    {
        $this->admin($request);
        $validated = $request->validate([
            'user_ids' => ['required', 'array', 'min:1', 'max:100'],
            'user_ids.*' => ['required', 'integer', 'distinct', 'exists:users,id'],
            'status' => ['required', 'in:active,blocked'],
        ]);
        abort_if(in_array((int) $request->user()->id, array_map('intval', $validated['user_ids']), true), 422, 'Không thể khóa chính tài khoản đang đăng nhập.');
        DB::table('users')->whereIn('id', $validated['user_ids'])->update(['status' => $validated['status'], 'updated_at' => now()]);
        return back()->with('success', 'Đã cập nhật trạng thái cho các tài khoản đã chọn.');
    }

    public function updateAccountRole(Request $request, int $user): RedirectResponse
    {
        $this->admin($request);
        abort_if((int) $request->user()->id === $user, 422, 'Không thể tự thay đổi vai trò tài khoản đang đăng nhập.');
        $validated = $request->validate(['role' => ['required', Rule::in(['candidate', 'employer', 'admin', 'mod'])]]);
        abort_unless(DB::table('users')->where('id', $user)->exists(), 404);
        DB::table('users')->where('id', $user)->update(['role' => $validated['role'], 'updated_at' => now()]);
        return back()->with('success', 'Đã cập nhật vai trò tài khoản.');
    }

    public function createAccount(Request $request): RedirectResponse
    {
        $this->admin($request);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'role' => ['required', Rule::in(['admin', 'mod'])],
            'password' => ['required', 'string', 'min:12', 'confirmed'],
        ]);
        DB::table('users')->insert([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        return back()->with('success', 'Đã tạo tài khoản nội bộ.');
    }

    public function broadcastNotice(Request $request): RedirectResponse
    {
        $this->admin($request);
        $validated = $request->validate([
            'audience' => ['required', 'in:all,employers,candidates'],
            'title' => ['required', 'string', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
        ]);
        $roles = match ($validated['audience']) {
            'employers' => ['employer'],
            'candidates' => ['candidate'],
            default => ['employer', 'candidate'],
        };
        DB::table('users')->whereIn('role', $roles)->where(function ($query): void {
            $query->whereNull('status')->orWhere('status', '!=', 'blocked');
        })->select('id')->orderBy('id')->chunk(500, function ($users) use ($validated): void {
            $timestamp = now();
            $notifications = $users->map(static fn (object $user): array => [
                'user_id' => $user->id,
                'type' => 'announcement',
                'title' => $validated['title'],
                'message' => $validated['message'],
                'reference_type' => 'announcement',
                'is_read' => false,
                'created_at' => $timestamp,
            ])->all();
            if ($notifications) {
                DB::table('notifications')->insert($notifications);
            }
        });

        return back()->with('success', 'Đã phát thông báo tới nhóm người dùng đã chọn.');
    }

    public function storeCategory(Request $request): RedirectResponse
    {
        $this->admin($request);
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:100', 'unique:job_categories,name'],
            'icon' => ['nullable', 'string', 'max:50'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);
        DB::table('job_categories')->insert($validated + ['created_at' => now(), 'updated_at' => now()]);
        return back()->with('success', 'Đã thêm danh mục ngành nghề.');
    }

    public function deleteCategory(Request $request, int $category): RedirectResponse
    {
        $this->admin($request);
        $used = DB::table('jobs')->where('category_id', $category)->exists();
        if ($used) {
            return back()->withErrors(['category' => 'Không thể xóa danh mục đang được tin tuyển dụng sử dụng.']);
        }
        $deleted = DB::table('job_categories')->where('id', $category)->delete();
        abort_unless($deleted, 404);
        return back()->with('success', 'Đã xóa danh mục.');
    }

    public function markNotificationRead(Request $request, int $notification): RedirectResponse
    {
        $this->admin($request);
        DB::table('notifications')->where('id', $notification)->where('user_id', $request->user()->id)
            ->update(['is_read' => true]);
        return back();
    }

    public function markAllNotificationsRead(Request $request): RedirectResponse
    {
        $this->admin($request);
        DB::table('notifications')->where('user_id', $request->user()->id)->update(['is_read' => true]);
        return back()->with('success', 'Đã đánh dấu tất cả thông báo là đã đọc.');
    }

    private function admin(Request $request): object
    {
        $user = $request->user();
        abort_unless($user && in_array(strtolower($user->role), ['admin', 'mod'], true), 403);
        return $user;
    }

    private function notify(?int $userId, string $type, string $title, string $message, string $referenceType, int $referenceId): void
    {
        if (! $userId) {
            return;
        }
        DB::table('notifications')->insert([
            'user_id' => $userId,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'reference_type' => $referenceType,
            'reference_id' => $referenceId,
            'is_read' => false,
            'created_at' => now(),
        ]);
    }
}
