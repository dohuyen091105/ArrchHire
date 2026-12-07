<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Candidate\CandidateActionController;
use App\Http\Controllers\Candidate\CandidatePageController;
use App\Http\Controllers\Candidate\ProfileController;
use App\Http\Controllers\Admin\AdminActionController;
use App\Http\Controllers\Admin\AdminPageController;
use App\Http\Controllers\Employer\EmployerActionController;
use App\Http\Controllers\Employer\EmployerPageController;


use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
Route::post('/employer/ai/generate-jd', [EmployerActionController::class, 'generateJdWithAi'])
    ->name('employer.ai.generate-jd');
    
Route::get('/', function () {
    return view('legacy.index');
});

Route::get('/index.php', function () {
    return view('legacy.index');
});
// Lấy dữ liệu từ form đăng nhập và đăng ký
Route::post('/login', [AuthController::class, 'login'])->name('login.store');
Route::post('/register', [AuthController::class, 'register'])->name('register.store');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
// Tải dữ liệu từ form trang cá nhân của ứng viên và cập nhật thông tin
Route::get('/views/candidate/profile.php', [ProfileController::class, 'show'])->name('candidate.profile');
// Cập nhật thông tin cá nhân, mật khẩu và cài đặt của ứng viên
Route::put('/candidate/profile', [ProfileController::class, 'updateProfile'])->name('candidate.profile.update');
Route::put('/candidate/password', [CandidateActionController::class, 'updatePassword'])->name('candidate.password.update');
Route::put('/candidate/settings', [CandidateActionController::class, 'updateSettings'])->name('candidate.settings.update');
// Lấy dữ liệu từ form lưu công việc, nộp đơn xin việc, tải lên CV, tải xuống CV, đặt CV mặc định, xóa CV, lưu CV từ trình tạo CV và đánh dấu thông báo là đã đọc
Route::post('/candidate/jobs/save', [CandidateActionController::class, 'saveJob'])->name('candidate.jobs.save');
Route::post('/candidate/applications', [CandidateActionController::class, 'apply'])->name('candidate.applications.store');
Route::post('/candidate/ai/cover-letter', [CandidateActionController::class, 'generateCoverLetter'])->name('candidate.ai.cover-letter');
Route::post('/candidate/ai/analyze-cv', [CandidateActionController::class, 'analyzeCv'])->name('candidate.ai.analyze-cv');
Route::post('/candidate/ai/interview-prep', [CandidateActionController::class, 'generateInterviewPrep'])->name('candidate.ai.interview-prep');
Route::delete('/candidate/applications/{application}', [CandidateActionController::class, 'withdrawApplication'])
    ->whereNumber('application')
    ->name('candidate.applications.withdraw');
Route::put('/candidate/applications/{application}/cv', [CandidateActionController::class, 'updateApplicationCv'])
    ->whereNumber('application')
    ->name('candidate.applications.cv.update');
Route::post('/candidate/cvs', [CandidateActionController::class, 'uploadCv'])->name('candidate.cvs.store');
// Tải xuống CV của ứng viên
Route::get('/candidate/cvs/{cv}/download', [CandidateActionController::class, 'downloadCv'])->name('candidate.cvs.download');
// Cập nhật CV mặc định của ứng viên
Route::put('/candidate/cvs/{cv}/default', [CandidateActionController::class, 'setDefaultCv'])->name('candidate.cvs.default');
// Xóa CV của ứng viên
Route::delete('/candidate/cvs/{cv}', [CandidateActionController::class, 'deleteCv'])->name('candidate.cvs.destroy');
// Lưu CV từ trình tạo CV của ứng viên
Route::post('/candidate/cv-builder', [CandidateActionController::class, 'saveCvBuilder'])->name('candidate.cv-builder.store');
// Đánh dấu thông báo của ứng viên là đã đọc
Route::put('/candidate/notifications/{notification}/read', [CandidateActionController::class, 'markNotificationRead'])->name('candidate.notifications.read');
Route::put('/candidate/notifications/read-all', [CandidateActionController::class, 'markAllNotificationsRead'])->name('candidate.notifications.read-all');
// Hiển thị các trang của ứng viên dựa trên vai trò của người dùng
Route::get('/views/candidate/{page}.php', [CandidatePageController::class, 'show'])
    ->where('page', 'dashboard|jobs|saved-jobs|applications|application-detail|my-cv|create-cv|notifications|job-detail|apply')
    ->name('candidate.page');
// Hiển thị các trang của nhà tuyển dụng dựa trên vai trò của người dùng
Route::get('/views/employer/{page}.php', [EmployerPageController::class, 'show'])
    ->where('page', 'dashboard|jobs|post-job|company|review-applications|candidates|interviews|notifications|job-detail|application-detail')
    ->name('employer.page');
//  Hiển thị công việc
Route::post('/employer/jobs', [EmployerActionController::class, 'storeJob'])
    ->name('employer.jobs.store');
// Cập nhật công việc
Route::put('/employer/jobs/{job}', [EmployerActionController::class, 'updateJob'])
    ->whereNumber('job')
    ->name('employer.jobs.update');
Route::patch('/employer/jobs/{job}/status', [EmployerActionController::class, 'setJobStatus'])->whereNumber('job')->name('employer.jobs.status');
Route::put('/employer/company', [EmployerActionController::class, 'updateCompany'])->name('employer.company.update');
Route::patch('/employer/applications/{application}', [EmployerActionController::class, 'updateApplication'])->whereNumber('application')->name('employer.applications.update');
Route::patch('/employer/interviews/{interview}/result', [EmployerActionController::class, 'updateInterviewResult'])
    ->whereNumber('interview')->name('employer.interviews.result');
Route::get('/employer/applications/{application}/cv/view', [EmployerActionController::class, 'viewApplicationCv'])
    ->whereNumber('application')->name('employer.applications.cv.view');
Route::get('/employer/applications/{application}/cv', [EmployerActionController::class, 'downloadApplicationCv'])->whereNumber('application')->name('employer.applications.cv');
Route::post('/employer/interviews', [EmployerActionController::class, 'scheduleInterview'])->name('employer.interviews.store');
Route::put('/employer/notifications/{notification}/read', [EmployerActionController::class, 'markNotificationRead'])->whereNumber('notification')->name('employer.notifications.read');
Route::put('/employer/notifications/read-all', [EmployerActionController::class, 'markAllNotificationsRead'])->name('employer.notifications.read-all');
Route::get('/views/admin/{page}.php', [AdminPageController::class, 'show'])
    ->where('page', 'accounts|account-detail|analytics|company-detail|dashboard|job-detail|manage-categories|manage-companies|moderation|notifications|verify-companies')
    ->name('admin.page');
Route::patch('/admin/jobs/{job}/moderation', [AdminActionController::class, 'moderateJob'])
    ->whereNumber('job')->name('admin.jobs.moderate');
Route::post('/admin/jobs/bulk-moderation', [AdminActionController::class, 'bulkModerateJobs'])
    ->name('admin.jobs.bulk-moderate');
Route::patch('/admin/companies/{company}/verification', [AdminActionController::class, 'verifyCompany'])
    ->whereNumber('company')
    ->name('admin.companies.verify');
Route::post('/admin/companies/bulk-verification', [AdminActionController::class, 'bulkVerifyCompanies'])
    ->name('admin.companies.bulk-verify');
Route::patch('/admin/companies/{company}/status', [AdminActionController::class, 'updateCompanyStatus'])
    ->whereNumber('company')->name('admin.companies.status');
Route::patch('/admin/users/{user}/status', [AdminActionController::class, 'updateAccountStatus'])
    ->whereNumber('user')->name('admin.users.status');
Route::post('/admin/users/bulk-status', [AdminActionController::class, 'bulkUpdateAccountStatus'])
    ->name('admin.users.bulk-status');
Route::patch('/admin/users/{user}/role', [AdminActionController::class, 'updateAccountRole'])->whereNumber('user')->name('admin.users.role');
Route::put('/admin/avatar', [AdminActionController::class, 'updateAvatar'])->name('admin.avatar.update');
Route::post('/admin/users', [AdminActionController::class, 'createAccount'])
    ->name('admin.users.store');
Route::post('/admin/notifications', [AdminActionController::class, 'broadcastNotice'])
    ->name('admin.notifications.broadcast');
Route::post('/admin/categories', [AdminActionController::class, 'storeCategory'])
    ->name('admin.categories.store');
Route::delete('/admin/categories/{category}', [AdminActionController::class, 'deleteCategory'])
    ->whereNumber('category')
    ->name('admin.categories.destroy');
// Cập nhật thông báo đã đọc
Route::put('/admin/notifications/{notification}/read', [AdminActionController::class, 'markNotificationRead'])
    ->whereNumber('notification')
    ->name('admin.notifications.read');
Route::put('/admin/notifications/read-all', [AdminActionController::class, 'markAllNotificationsRead'])
    ->name('admin.notifications.read-all');
    
// Trả về trang dashboard tương ứng với vai trò của người dùng
Route::get('/views/{area}/{page}.php', function (string $area, string $page) {
    $view = "legacy.views.{$area}.{$page}";

    abort_unless(View::exists($view), 404);

    $requiredRole = match ($area) {
        'admin', 'candidate', 'employer' => $area,
        default => null,
    };
// Kiểm tra vai trò của người dùng và chuyển hướng đến trang đăng nhập nếu người dùng chưa đăng nhập hoặc không có quyền truy cập
    if ($requiredRole !== null) {
        if (! Auth::check()) {
            return redirect()->guest('/views/auth/login.php');
        }

        abort_unless(Auth::user()->role === $requiredRole, 403);
    }

    return view($view);
})->where([
    'area' => 'admin|auth|candidate|companies|employer|jobs',
    'page' => '[A-Za-z0-9_-]+',
]);
