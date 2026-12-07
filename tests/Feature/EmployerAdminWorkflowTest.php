<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EmployerAdminWorkflowTest extends TestCase
{
    public function test_employer_and_admin_can_update_profile_images(): void
    {
        $png = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mNk+A8AAQUBAScY42YAAAAASUVORK5CYII=');

        $employer = User::factory()->create(['role' => 'employer']);
        $companyId = $this->createCompany($employer);
        $this->actingAs($employer)->put(route('employer.company.update'), [
            'name' => 'Updated Company',
            'email' => 'company@example.com',
            'phone' => '0901234567',
            'website' => 'https://example.com',
            'address' => 'Ha Noi',
            'description' => 'Company description',
            'tax_id' => '0123456789',
            'logo' => UploadedFile::fake()->createWithContent('company-logo.png', $png),
        ])->assertRedirect()->assertSessionHas('success');

        $companyLogo = DB::table('companies')->where('id', $companyId)->value('logo');
        $this->assertNotNull($companyLogo);
        $companyLogoPath = public_path(ltrim($companyLogo, '/'));
        $this->assertFileExists($companyLogoPath);

        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->put(route('admin.avatar.update'), [
            'avatar' => UploadedFile::fake()->createWithContent('admin-avatar.png', $png),
        ])->assertRedirect()->assertSessionHas('success');

        $adminAvatar = $admin->fresh()->avatar;
        $this->assertNotNull($adminAvatar);
        $adminAvatarPath = public_path(ltrim($adminAvatar, '/'));
        $this->assertFileExists($adminAvatarPath);

        unlink($companyLogoPath);
        unlink($adminAvatarPath);
    }

    use RefreshDatabase;

    public function test_employer_pages_load_and_new_jobs_are_saved_for_their_company(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);
        $companyId = $this->createCompany($employer);
        $categoryId = DB::table('job_categories')->insertGetId([
            'name' => 'Backend',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach (['dashboard', 'jobs', 'post-job', 'company', 'review-applications', 'candidates', 'interviews', 'notifications'] as $page) {
            $this->actingAs($employer)->get("/views/employer/{$page}.php")->assertOk();
        }

        $this->actingAs($employer)->post(route('employer.jobs.store'), [
            'title' => 'Laravel Engineer',
            'category_id' => $categoryId,
            'type' => 'Toàn thời gian',
            'location' => 'Hà Nội',
            'salary' => '25 - 40 triệu VNĐ',
            'level' => 'Senior',
            'deadline' => now()->addMonth()->toDateString(),
            'description' => 'Build reliable applications.',
            'requirements' => 'Laravel experience required.',
            'benefits' => 'Health insurance.',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('jobs', [
            'company_id' => $companyId,
            'title' => 'Laravel Engineer',
            'salary_min' => 25000000,
            'salary_max' => 40000000,
            'status' => 'pending',
        ]);

        $jobId = DB::table('jobs')->where('company_id', $companyId)->value('id');
        $this->actingAs($employer)->get(route('employer.page', ['page' => 'job-detail', 'id' => $jobId]))
            ->assertOk()
            ->assertSee('Laravel Engineer')
            ->assertSee('Tin tuyển dụng');
        $this->actingAs($employer)->put(route('employer.jobs.update', $jobId), [
            'title' => 'Updated Laravel Engineer',
            'category_id' => $categoryId,
            'type' => 'Remote',
            'location' => 'Remote',
            'salary' => '30 - 45 triệu VNĐ',
            'level' => 'Senior',
            'deadline' => now()->addMonth()->toDateString(),
            'description' => 'Updated description.',
            'requirements' => 'Updated requirements.',
            'benefits' => '',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('jobs', [
            'id' => $jobId,
            'title' => 'Updated Laravel Engineer',
            'salary_min' => 30000000,
            'salary_max' => 45000000,
            'status' => 'pending',
        ]);
    }

    public function test_employer_cannot_update_an_application_for_another_company(): void
    {
        $owner = User::factory()->create(['role' => 'employer']);
        $otherEmployer = User::factory()->create(['role' => 'employer']);
        $otherCompanyId = $this->createCompany($otherEmployer);
        $candidateUser = User::factory()->create(['role' => 'candidate']);
        $candidateId = DB::table('candidates')->insertGetId([
            'user_id' => $candidateUser->id,
            'full_name' => $candidateUser->name,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $cvId = DB::table('cvs')->insertGetId([
            'candidate_id' => $candidateId,
            'file_name' => 'resume.pdf',
            'file_path' => 'private/resume.pdf',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $jobId = DB::table('jobs')->insertGetId([
            'company_id' => $otherCompanyId,
            'title' => 'Private employer job',
            'description' => 'Description',
            'status' => 'approved',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $applicationId = DB::table('applications')->insertGetId([
            'job_id' => $jobId,
            'candidate_id' => $candidateId,
            'cv_id' => $cvId,
            'status' => 'pending',
            'applied_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($owner)->patch(route('employer.applications.update', $applicationId), [
            'status' => 'accepted',
        ])->assertNotFound();
        $this->actingAs($owner)->get(route('employer.page', ['page' => 'application-detail', 'id' => $applicationId]))
            ->assertNotFound();
        $this->actingAs($owner)->get(route('employer.page', ['page' => 'job-detail', 'id' => $jobId]))
            ->assertNotFound();

        $this->assertDatabaseHas('applications', ['id' => $applicationId, 'status' => 'pending']);
    }

    public function test_employer_can_download_only_cv_files_attached_to_their_company_applications(): void
    {
        Storage::fake('local');
        Storage::disk('local')->put('candidate-cvs/resume.pdf', 'resume contents');

        $employer = User::factory()->create(['role' => 'employer']);
        $otherEmployer = User::factory()->create(['role' => 'employer']);
        $companyId = $this->createCompany($employer);
        $otherCompanyId = $this->createCompany($otherEmployer);
        $candidate = User::factory()->create(['role' => 'candidate']);
        $candidateId = DB::table('candidates')->insertGetId([
            'user_id' => $candidate->id,
            'full_name' => $candidate->name,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $cvId = DB::table('cvs')->insertGetId([
            'candidate_id' => $candidateId,
            'file_name' => 'resume.pdf',
            'file_path' => 'candidate-cvs/resume.pdf',
            'file_type' => 'application/pdf',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $jobId = DB::table('jobs')->insertGetId([
            'company_id' => $companyId,
            'title' => 'Private CV role',
            'description' => 'Description',
            'status' => 'approved',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $applicationId = DB::table('applications')->insertGetId([
            'job_id' => $jobId,
            'candidate_id' => $candidateId,
            'cv_id' => $cvId,
            'status' => 'pending',
            'applied_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($employer)->get(route('employer.applications.cv', $applicationId))
            ->assertOk()
            ->assertDownload('resume.pdf');
        $previewResponse = $this->actingAs($employer)->get(route('employer.applications.cv.view', $applicationId));
        $previewResponse->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('inline', $previewResponse->headers->get('Content-Disposition'));

        DB::table('jobs')->where('id', $jobId)->update(['company_id' => $otherCompanyId]);
        $this->actingAs($employer)->get(route('employer.applications.cv', $applicationId))->assertNotFound();
        $this->actingAs($employer)->get(route('employer.applications.cv.view', $applicationId))->assertNotFound();
    }

    public function test_admin_pages_load_and_moderation_actions_persist(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employer = User::factory()->create(['role' => 'employer']);
        $companyId = $this->createCompany($employer);
        $jobId = DB::table('jobs')->insertGetId([
            'company_id' => $companyId,
            'title' => 'Pending job',
            'description' => 'Description',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        foreach (['accounts', 'analytics', 'dashboard', 'manage-categories', 'manage-companies', 'moderation', 'notifications', 'verify-companies'] as $page) {
            $this->actingAs($admin)->get("/views/admin/{$page}.php")->assertOk();
        }
        $this->actingAs($admin)->get('/views/admin/moderation.php')
            ->assertOk()
            ->assertSee('Chờ duyệt (1)')
            ->assertSee('Tin đang chờ xử lý');
        $this->actingAs($admin)->get('/views/admin/verify-companies.php')
            ->assertOk()
            ->assertSee('Chờ xác minh (1)')
            ->assertSee('Example Company');

        $this->actingAs($admin)->patch(route('admin.jobs.moderate', $jobId), [
            'status' => 'approved',
            'feedback' => 'Approved.',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('jobs', ['id' => $jobId, 'status' => 'approved']);
        $this->assertDatabaseHas('notifications', [
            'user_id' => $employer->id,
            'type' => 'job_approved',
            'reference_id' => $jobId,
        ]);
    }

    public function test_admin_detail_pages_load_database_records_and_reject_missing_ids(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employer = User::factory()->create(['role' => 'employer']);
        $companyId = $this->createCompany($employer);
        $jobId = DB::table('jobs')->insertGetId([
            'company_id' => $companyId,
            'title' => 'Detail page job',
            'description' => 'Job description from the database.',
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $candidate = User::factory()->create(['role' => 'candidate']);
        $candidateId = DB::table('candidates')->insertGetId([
            'user_id' => $candidate->id,
            'full_name' => $candidate->name,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)->get(route('admin.page', ['page' => 'job-detail', 'id' => $jobId]))
            ->assertOk()
            ->assertSee('Detail page job')
            ->assertSee('Job description from the database.')
            ->assertSee(route('admin.jobs.moderate', $jobId), false);
        $this->actingAs($admin)->get(route('admin.page', ['page' => 'company-detail', 'id' => $companyId]))
            ->assertOk()
            ->assertSee('Example Company')
            ->assertSee('Detail page job');
        $this->actingAs($admin)->get(route('admin.page', ['page' => 'account-detail', 'id' => $candidate->id]))
            ->assertOk()
            ->assertSee($candidate->email)
            ->assertSee('Ứng viên');

        $this->actingAs($admin)->get(route('admin.page', ['page' => 'job-detail', 'id' => 999999]))->assertNotFound();
        $this->actingAs($admin)->get(route('admin.page', ['page' => 'company-detail', 'id' => 999999]))->assertNotFound();
        $this->actingAs($admin)->get(route('admin.page', ['page' => 'account-detail', 'id' => 999999]))->assertNotFound();
    }

    public function test_admin_broadcasts_notifications_to_the_selected_roles(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $candidate = User::factory()->create(['role' => 'candidate']);
        $employer = User::factory()->create(['role' => 'employer']);

        $this->actingAs($admin)->post(route('admin.notifications.broadcast'), [
            'audience' => 'employers',
            'title' => 'Platform notice',
            'message' => 'Please review the new policy.',
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertDatabaseHas('notifications', ['user_id' => $employer->id, 'title' => 'Platform notice']);
        $this->assertDatabaseMissing('notifications', ['user_id' => $candidate->id, 'title' => 'Platform notice']);
    }

    public function test_admin_category_page_counts_jobs_and_prevents_deleting_categories_in_use(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employer = User::factory()->create(['role' => 'employer']);
        $companyId = $this->createCompany($employer);
        $categoryId = DB::table('job_categories')->insertGetId([
            'name' => 'Platform Engineering',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('jobs')->insert([
            'company_id' => $companyId,
            'category_id' => $categoryId,
            'title' => 'Platform Engineer',
            'description' => 'Description',
            'status' => 'approved',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($admin)->get('/views/admin/manage-categories.php')
            ->assertOk()
            ->assertSee('Platform Engineering')
            ->assertSee('Đang sử dụng');

        $this->actingAs($admin)->delete(route('admin.categories.destroy', $categoryId))
            ->assertRedirect()
            ->assertSessionHasErrors('category');
        $this->assertDatabaseHas('job_categories', ['id' => $categoryId, 'name' => 'Platform Engineering']);

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Design Systems',
            'icon' => 'palette',
            'description' => 'Product and interface design roles.',
        ])->assertRedirect()->assertSessionHas('success');
        $this->assertDatabaseHas('job_categories', [
            'name' => 'Design Systems',
            'icon' => 'palette',
            'description' => 'Product and interface design roles.',
        ]);
    }

    public function test_employer_can_update_company_review_applications_and_schedule_interviews(): void
    {
        $employer = User::factory()->create(['role' => 'employer']);
        $companyId = $this->createCompany($employer);
        $candidateUser = User::factory()->create(['role' => 'candidate']);
        $candidateId = DB::table('candidates')->insertGetId([
            'user_id' => $candidateUser->id,
            'full_name' => $candidateUser->name,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $cvId = DB::table('cvs')->insertGetId([
            'candidate_id' => $candidateId,
            'file_name' => 'resume.pdf',
            'file_path' => 'private/resume.pdf',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $jobId = DB::table('jobs')->insertGetId([
            'company_id' => $companyId,
            'title' => 'Interview role',
            'description' => 'Description',
            'status' => 'approved',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $applicationId = DB::table('applications')->insertGetId([
            'job_id' => $jobId,
            'candidate_id' => $candidateId,
            'cv_id' => $cvId,
            'status' => 'pending',
            'applied_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($employer)->get('/views/employer/dashboard.php')
            ->assertOk()
            ->assertSee($candidateUser->name)
            ->assertSee(route('employer.applications.cv', $applicationId), false);

        $this->actingAs($employer)->patch(route('employer.applications.update', $applicationId), [
            'status' => 'reviewing',
        ])->assertSessionHas('success');
        $this->actingAs($employer)->patch(route('employer.applications.update', $applicationId), [
            'status' => 'interview',
        ])->assertSessionHasErrors(['date', 'time', 'type', 'location']);
        $this->assertDatabaseHas('applications', ['id' => $applicationId, 'status' => 'reviewing']);

        $this->actingAs($employer)->patch(route('employer.applications.update', $applicationId), [
            'status' => 'interview',
            'date' => now()->addDay()->toDateString(),
            'time' => '14:30',
            'type' => 'online',
            'location' => 'https://meet.example.test/meeting',
            'notes' => 'Bring a portfolio.',
        ])->assertSessionHas('success');

        $this->assertDatabaseHas('interviews', ['application_id' => $applicationId, 'type' => 'online']);
        $this->assertDatabaseHas('applications', ['id' => $applicationId, 'status' => 'interview']);
        $this->assertDatabaseHas('notifications', ['user_id' => $candidateUser->id, 'type' => 'interview_scheduled']);
        $interviewId = DB::table('interviews')->where('application_id', $applicationId)->value('id');
        $otherEmployer = User::factory()->create(['role' => 'employer']);
        $this->createCompany($otherEmployer);

        $this->actingAs($employer)->get(route('employer.page', ['page' => 'application-detail', 'id' => $applicationId]))
            ->assertOk()
            ->assertSee($candidateUser->name)
            ->assertSee('interview-date')
            ->assertSee('Bring a portfolio.')
            ->assertSee('Xem CV trực tiếp')
            ->assertSee(route('employer.applications.cv', $applicationId), false);
        $this->actingAs($employer)->get('/views/employer/interviews.php')
            ->assertOk()
            ->assertSee('Lưu kết quả')
            ->assertSee(route('employer.interviews.result', $interviewId), false);
        $this->actingAs($otherEmployer)->patch(route('employer.interviews.result', $interviewId), [
            'status' => 'rejected',
        ])->assertNotFound();
        $this->actingAs($employer)->patch(route('employer.interviews.result', $interviewId), [
            'status' => 'accepted',
        ])->assertRedirect()->assertSessionHas('success');
        $this->actingAs($employer)->patch(route('employer.interviews.result', $interviewId), [
            'status' => 'rejected',
        ])->assertNotFound();

        $this->assertDatabaseHas('interviews', ['id' => $interviewId, 'status' => 'completed']);
        $this->assertDatabaseHas('applications', ['id' => $applicationId, 'status' => 'accepted']);
        $this->assertDatabaseHas('notifications', ['user_id' => $candidateUser->id, 'type' => 'interview_accepted']);

        $notificationId = DB::table('notifications')->insertGetId([
            'user_id' => $employer->id,
            'type' => 'job_approved',
            'title' => 'Tin đã được duyệt',
            'message' => 'Tin tuyển dụng đã được duyệt.',
            'reference_type' => 'job',
            'reference_id' => $jobId,
            'is_read' => false,
            'created_at' => now(),
        ]);
        $this->actingAs($employer)->get('/views/employer/notifications.php')
            ->assertOk()
            ->assertSee(route('employer.page', ['page' => 'job-detail', 'id' => $jobId]), false);
        $this->actingAs($employer)->put(route('employer.notifications.read', $notificationId))
            ->assertRedirect();
        $this->assertDatabaseHas('notifications', ['id' => $notificationId, 'is_read' => true]);

        $this->actingAs($employer)->put(route('employer.company.update'), [
            'name' => 'Updated Company',
            'email' => $employer->email,
            'phone' => '0900000000',
            'website' => 'https://example.test',
            'address' => 'Hà Nội',
            'description' => 'Updated company profile.',
            'tax_id' => '0123456789',
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('companies', [
            'id' => $companyId,
            'name' => 'Updated Company',
            'tax_id' => '0123456789',
            'verification_status' => 'pending',
        ]);
    }

    public function test_admin_can_manage_accounts_categories_and_company_verification(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $employer = User::factory()->create(['role' => 'employer']);
        $companyId = $this->createCompany($employer);

        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Moderator User',
            'email' => 'moderator@example.test',
            'role' => 'mod',
            'password' => 'a-strong-password',
            'password_confirmation' => 'a-strong-password',
        ])->assertSessionHas('success');
        $moderatorId = DB::table('users')->where('email', 'moderator@example.test')->value('id');
        $this->actingAs($admin)->patch(route('admin.users.status', $moderatorId), ['status' => 'blocked'])->assertSessionHas('success');
        $this->assertDatabaseHas('users', ['id' => $moderatorId, 'status' => 'blocked']);

        $this->actingAs($admin)->post(route('admin.categories.store'), [
            'name' => 'Product Design',
            'icon' => 'palette',
        ])->assertSessionHas('success');
        $categoryId = DB::table('job_categories')->where('name', 'Product Design')->value('id');
        $this->actingAs($admin)->delete(route('admin.categories.destroy', $categoryId))->assertSessionHas('success');

        $this->actingAs($admin)->patch(route('admin.companies.verify', $companyId), [
            'verification_status' => 'needs_revision',
            'feedback' => 'Please upload the business license.',
        ])->assertSessionHas('success');
        $this->assertDatabaseHas('companies', [
            'id' => $companyId,
            'verification_status' => 'needs_revision',
            'verification_feedback' => 'Please upload the business license.',
        ]);
    }

    private function createCompany(User $employer): int
    {
        return DB::table('companies')->insertGetId([
            'user_id' => $employer->id,
            'name' => 'Example Company',
            'email' => $employer->email,
            'status' => 'approved',
            'verification_status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
