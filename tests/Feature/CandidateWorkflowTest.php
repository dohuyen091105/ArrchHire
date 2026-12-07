<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CandidateWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_candidate_pages_render_for_an_authenticated_candidate(): void
    {
        $user = User::factory()->create(['role' => 'candidate']);

        foreach (['dashboard', 'jobs', 'saved-jobs', 'applications', 'profile', 'my-cv', 'create-cv', 'notifications'] as $page) {
            $this->actingAs($user)
                ->get("/views/candidate/{$page}.php")
                ->assertOk();
        }
    }

    public function test_candidate_settings_save_button_is_inside_its_form(): void
    {
        $user = User::factory()->create(['role' => 'candidate']);
        $response = $this->actingAs($user)->get('/views/candidate/profile.php')->assertOk();

        $document = new \DOMDocument();
        $previousLibxmlErrorSetting = libxml_use_internal_errors(true);
        try {
            $loaded = $document->loadHTML($response->getContent());
        } finally {
            libxml_clear_errors();
            libxml_use_internal_errors($previousLibxmlErrorSetting);
        }
        $this->assertTrue($loaded);

        $xpath = new \DOMXPath($document);
        $form = $xpath->query('//*[@id="form-settings"]')->item(0);
        $button = $xpath->query('//*[@id="btn-save-settings"]')->item(0);

        $this->assertNotNull($form);
        $this->assertNotNull($button);

        $formAncestor = $button;
        while ($formAncestor && strtolower($formAncestor->nodeName) !== 'form') {
            $formAncestor = $formAncestor->parentNode;
        }

        $this->assertSame($form, $formAncestor);
    }

    public function test_job_views_navigate_to_full_job_and_application_pages(): void
    {
        $user = User::factory()->create(['role' => 'candidate']);
        $jobId = $this->createJob();

        $this->actingAs($user)
            ->get('/views/candidate/jobs.php')
            ->assertOk()
            ->assertSee('href="/views/candidate/job-detail.php?id='.$jobId.'"', false)
            ->assertSee('href="/views/candidate/apply.php?id='.$jobId.'"', false)
            ->assertDontSee('data-open-job-details', false);

        $this->actingAs($user)
            ->post(route('candidate.jobs.save'), ['job_id' => $jobId])
            ->assertSessionHas('status');

        $this->actingAs($user)
            ->get('/views/candidate/saved-jobs.php')
            ->assertOk()
            ->assertSee('href="/views/candidate/job-detail.php?id='.$jobId.'"', false)
            ->assertDontSee('data-open-job-details', false);
    }

    public function test_application_detail_is_a_separate_page_and_only_shows_owned_applications(): void
    {
        $user = User::factory()->create(['role' => 'candidate']);
        $otherUser = User::factory()->create(['role' => 'candidate']);
        $jobId = $this->createJob();
        $this->actingAs($user)->get('/views/candidate/applications.php')->assertOk();
        $candidateId = DB::table('candidates')->where('user_id', $user->id)->value('id');
        $cvId = DB::table('cvs')->insertGetId([
            'candidate_id' => $candidateId,
            'file_name' => 'resume.pdf',
            'file_path' => 'candidate-cvs/resume.pdf',
            'file_type' => 'application/pdf',
            'file_size' => 100,
            'is_default' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $applicationId = DB::table('applications')->insertGetId([
            'job_id' => $jobId,
            'candidate_id' => $candidateId,
            'cv_id' => $cvId,
            'status' => 'reviewing',
            'applied_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($user)
            ->get("/views/candidate/application-detail.php?id={$applicationId}")
            ->assertOk()
            ->assertSee('Chi tiết đơn ứng tuyển')
            ->assertSee('Test Candidate Job')
            ->assertSee('Đang xem xét')
            ->assertSee('Cập nhật CV đã ứng tuyển')
            ->assertSee('Hủy đơn ứng tuyển');

        $this->actingAs($otherUser)
            ->get("/views/candidate/application-detail.php?id={$applicationId}")
            ->assertNotFound();
    }

    public function test_candidate_can_save_and_remove_a_job(): void
    {
        $user = User::factory()->create(['role' => 'candidate']);
        $jobId = $this->createJob();

        $this->actingAs($user)
            ->get("/views/candidate/job-detail.php?id={$jobId}")
            ->assertOk()
            ->assertSee('Test Candidate Job')
            ->assertSee('id="sidebar-candidate"', false)
            ->assertSee('pl-0 md:pl-64', false)
            ->assertSee('PHP experience.')
            ->assertSee('Flexible work.');

        $this->actingAs($user)
            ->get("/views/candidate/apply.php?id={$jobId}")
            ->assertOk()
            ->assertSee('Test Candidate Job');

        $this->actingAs($user)->post(route('candidate.jobs.save'), ['job_id' => $jobId])->assertSessionHas('status');
        $candidateId = DB::table('candidates')->where('user_id', $user->id)->value('id');
        $this->assertDatabaseHas('saved_jobs', ['candidate_id' => $candidateId, 'job_id' => $jobId]);
        $this->actingAs($user)
            ->get('/views/candidate/saved-jobs.php')
            ->assertOk()
            ->assertSee('Test Candidate Job');

        $this->actingAs($user)->post(route('candidate.jobs.save'), ['job_id' => $jobId])->assertSessionHas('status');
        $this->assertDatabaseMissing('saved_jobs', ['candidate_id' => $candidateId, 'job_id' => $jobId]);
    }

    public function test_saved_jobs_page_shows_real_status_counts_and_application_state(): void
    {
        $user = User::factory()->create(['role' => 'candidate']);
        $jobIds = [$this->createJob(), $this->createJob(), $this->createJob()];

        foreach ($jobIds as $jobId) {
            $this->actingAs($user)
                ->post(route('candidate.jobs.save'), ['job_id' => $jobId])
                ->assertSessionHas('status');
        }

        DB::table('jobs')->where('id', $jobIds[1])->update(['deadline' => today()->addDays(2)]);
        DB::table('jobs')->where('id', $jobIds[2])->update(['status' => 'pending']);
        $candidateId = DB::table('candidates')->where('user_id', $user->id)->value('id');
        $cvId = DB::table('cvs')->insertGetId([
            'candidate_id' => $candidateId,
            'file_name' => 'candidate.pdf',
            'file_path' => 'candidate-cvs/candidate.pdf',
            'file_type' => 'application/pdf',
            'file_size' => 100,
            'is_default' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('applications')->insert([
            'job_id' => $jobIds[0],
            'candidate_id' => $candidateId,
            'cv_id' => $cvId,
            'status' => 'pending',
            'applied_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($user)
            ->get('/views/candidate/saved-jobs.php')
            ->assertOk()
            ->assertSee('Tất cả (3)')
            ->assertSee('Đang tuyển (2)')
            ->assertSee('Sắp hết hạn (1)')
            ->assertSee('Đã ứng tuyển (1)')
            ->assertSee('data-status="closed"', false)
            ->assertSee('data-applied="true"', false);
    }

    public function test_candidate_job_search_filters_real_records_and_shows_the_result_count(): void
    {
        $user = User::factory()->create(['role' => 'candidate']);
        $categoryId = DB::table('job_categories')->insertGetId([
            'name' => 'Backend Engineering',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        $matchingJobId = $this->createJob();
        DB::table('jobs')->where('id', $matchingJobId)->update([
            'title' => 'Filtered Backend Role',
            'category_id' => $categoryId,
            'salary_min' => 18000000,
            'salary_max' => 24000000,
            'employment_type' => 'hybrid',
            'experience' => 'Junior',
        ]);
        $otherJobId = $this->createJob();
        DB::table('jobs')->where('id', $otherJobId)->update(['title' => 'Other Candidate Role']);

        $this->actingAs($user)
            ->get('/views/candidate/jobs.php?location=hn&category_id='.$categoryId.'&salary=15-25&employment_type=hybrid&experience=Junior')
            ->assertOk()
            ->assertSee('Filtered Backend Role')
            ->assertDontSee('Other Candidate Role')
            ->assertSee('Tìm thấy <span class="text-secondary font-bold">1</span> việc làm phù hợp', false);
    }

    public function test_job_detail_hides_unavailable_jobs_and_prevents_reapplying(): void
    {
        $user = User::factory()->create(['role' => 'candidate']);
        $jobId = $this->createJob();

        $this->actingAs($user)
            ->get('/views/candidate/job-detail.php?id=999999')
            ->assertNotFound();

        DB::table('jobs')->where('id', $jobId)->update(['status' => 'pending']);
        $this->actingAs($user)
            ->get("/views/candidate/job-detail.php?id={$jobId}")
            ->assertNotFound();

        DB::table('jobs')->where('id', $jobId)->update(['status' => 'approved']);
        $this->actingAs($user)
            ->get("/views/candidate/job-detail.php?id={$jobId}")
            ->assertOk();

        $candidateId = DB::table('candidates')->where('user_id', $user->id)->value('id');
        $cvId = DB::table('cvs')->insertGetId([
            'candidate_id' => $candidateId,
            'file_name' => 'candidate.pdf',
            'file_path' => 'candidate-cvs/candidate.pdf',
            'file_type' => 'application/pdf',
            'file_size' => 100,
            'is_default' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('applications')->insert([
            'job_id' => $jobId,
            'candidate_id' => $candidateId,
            'cv_id' => $cvId,
            'status' => 'pending',
            'applied_at' => now(),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($user)
            ->get("/views/candidate/job-detail.php?id={$jobId}")
            ->assertOk()
            ->assertSee('Đã ứng tuyển · Xem đơn')
            ->assertDontSee('Ứng tuyển ngay');
    }

    public function test_candidate_can_apply_with_a_cv_upload(): void
    {
        Storage::fake('local');
        $user = User::factory()->create(['role' => 'candidate']);
        $jobId = $this->createJob();

        $response = $this->actingAs($user)
            ->post(route('candidate.applications.store'), [
                'job_id' => $jobId,
                'full_name' => $user->name,
                'email' => $user->email,
                'phone' => '0901234567',
                'cover_letter' => 'I am interested in this role.',
                'cv' => UploadedFile::fake()->create('candidate-cv.pdf', 100, 'application/pdf'),
                'agree_terms' => '1',
            ])
            ->assertSessionHas('status');

        $application = DB::table('applications')->where('job_id', $jobId)->first();
        $this->assertNotNull($application);
        $response->assertRedirect("/views/candidate/application-detail.php?id={$application->id}");
        $this->assertSame('pending', $application->status);
        $this->assertSame($user->name, $application->applicant_name);
        $this->assertSame($user->email, $application->applicant_email);
        $this->assertSame('0901234567', $application->applicant_phone);
        $cv = DB::table('cvs')->where('id', $application->cv_id)->first();
        $this->assertNotNull($cv);
        Storage::disk('local')->assertExists($cv->file_path);

        $this->actingAs($user)
            ->get('/views/candidate/applications.php')
            ->assertOk()
            ->assertSee('Test Candidate Job');
    }

    public function test_candidate_can_apply_with_an_existing_cv(): void
    {
        $user = User::factory()->create(['role' => 'candidate']);
        $jobId = $this->createJob();
        $this->actingAs($user)->get('/views/candidate/applications.php')->assertOk();
        $candidateId = DB::table('candidates')->where('user_id', $user->id)->value('id');
        $cvId = DB::table('cvs')->insertGetId([
            'candidate_id' => $candidateId,
            'file_name' => 'existing-resume.pdf',
            'file_path' => 'candidate-cvs/existing-resume.pdf',
            'file_type' => 'application/pdf',
            'file_size' => 100,
            'is_default' => true,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->actingAs($user)
            ->get("/views/candidate/apply.php?id={$jobId}")
            ->assertOk()
            ->assertSee('id="sidebar-candidate"', false)
            ->assertSee('existing-resume.pdf');

        $this->actingAs($user)
            ->post(route('candidate.applications.store'), [
                'job_id' => $jobId,
                'full_name' => $user->name,
                'email' => $user->email,
                'phone' => '0901234567',
                'cv_id' => $cvId,
                'agree_terms' => '1',
            ])
            ->assertSessionHas('status');

        $this->assertDatabaseHas('applications', [
            'job_id' => $jobId,
            'candidate_id' => $candidateId,
            'cv_id' => $cvId,
            'status' => 'pending',
        ]);
    }

    public function test_candidate_can_replace_cv_and_withdraw_owned_application(): void
    {
        Storage::fake('local');
        $user = User::factory()->create(['role' => 'candidate']);
        $otherUser = User::factory()->create(['role' => 'candidate']);
        $jobId = $this->createJob();
        $this->actingAs($user)->get('/views/candidate/applications.php')->assertOk();
        $candidateId = DB::table('candidates')->where('user_id', $user->id)->value('id');
        $cvId = DB::table('cvs')->insertGetId([
            'candidate_id' => $candidateId,
            'file_name' => 'old-resume.pdf',
            'file_path' => 'candidate-cvs/old-resume.pdf',
            'file_type' => 'application/pdf',
            'file_size' => 100,
            'is_default' => true,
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

        $this->actingAs($otherUser)
            ->delete(route('candidate.applications.withdraw', $applicationId))
            ->assertNotFound();

        $this->actingAs($user)
            ->put(route('candidate.applications.cv.update', $applicationId), [
                'cv' => UploadedFile::fake()->create('updated-resume.pdf', 120, 'application/pdf'),
            ])
            ->assertSessionHas('status');

        $updatedApplication = DB::table('applications')->where('id', $applicationId)->first();
        $this->assertNotSame($cvId, $updatedApplication->cv_id);
        $updatedCv = DB::table('cvs')->where('id', $updatedApplication->cv_id)->first();
        Storage::disk('local')->assertExists($updatedCv->file_path);

        $this->actingAs($user)
            ->delete(route('candidate.applications.withdraw', $applicationId))
            ->assertSessionHas('status');
        $this->assertDatabaseHas('applications', ['id' => $applicationId, 'status' => 'withdrawn']);

        $this->actingAs($user)
            ->put(route('candidate.applications.cv.update', $applicationId), ['cv_id' => $cvId])
            ->assertSessionHasErrors('cv');

        $this->actingAs($user)
            ->post(route('candidate.applications.store'), [
                'job_id' => $jobId,
                'full_name' => $user->name,
                'email' => $user->email,
                'phone' => '0901234567',
                'cv_id' => $cvId,
                'agree_terms' => '1',
            ])
            ->assertSessionHas('status');

        $this->assertDatabaseHas('applications', [
            'id' => $applicationId,
            'job_id' => $jobId,
            'candidate_id' => $candidateId,
            'status' => 'pending',
        ]);
    }

    public function test_candidate_cv_builder_is_saved_and_loaded_from_database(): void
    {
        $user = User::factory()->create(['role' => 'candidate']);

        $this->actingAs($user)
            ->post(route('candidate.cv-builder.store'), [
                'name' => $user->name,
                'title' => 'Backend Developer',
                'email' => $user->email,
                'objective' => 'Build reliable web services.',
                'skills' => 'PHP, Laravel, MySQL',
            ])
            ->assertSessionHas('status');

        $this->assertDatabaseHas('cvs', [
            'candidate_id' => DB::table('candidates')->where('user_id', $user->id)->value('id'),
            'file_type' => 'archhire-builder',
        ]);

        $this->actingAs($user)
            ->get('/views/candidate/create-cv.php')
            ->assertOk()
            ->assertSee('Backend Developer')
            ->assertSee('Build reliable web services.');
    }

    public function test_candidate_can_manage_private_cv_uploads(): void
    {
        Storage::fake('local');
        $user = User::factory()->create(['role' => 'candidate']);

        $this->actingAs($user)
            ->post(route('candidate.cvs.store'), [
                'cv' => UploadedFile::fake()->create('resume.pdf', 100, 'application/pdf'),
            ])
            ->assertSessionHas('status');

        $cv = DB::table('cvs')->where('candidate_id', DB::table('candidates')->where('user_id', $user->id)->value('id'))->first();
        $this->assertNotNull($cv);
        $this->assertTrue((bool) $cv->is_default);
        Storage::disk('local')->assertExists($cv->file_path);

        $this->actingAs($user)->get(route('candidate.cvs.download', $cv->id))->assertOk();
        $this->actingAs($user)->put(route('candidate.cvs.default', $cv->id))->assertSessionHas('status');
        $this->actingAs($user)->delete(route('candidate.cvs.destroy', $cv->id))->assertSessionHas('status');

        $this->assertDatabaseMissing('cvs', ['id' => $cv->id]);
        Storage::disk('local')->assertMissing($cv->file_path);
    }

    public function test_candidate_can_change_password_after_verification(): void
    {
        $user = User::factory()->create(['role' => 'candidate', 'password' => 'OldPassword123']);

        $this->actingAs($user)
            ->put(route('candidate.password.update'), [
                'current_password' => 'OldPassword123',
                'new_password' => 'NewPassword123',
                'new_password_confirmation' => 'NewPassword123',
            ])
            ->assertSessionHas('status');

        $this->assertTrue(Hash::check('NewPassword123', $user->fresh()->password));
    }

    public function test_candidate_can_upload_and_remove_profile_avatar(): void
    {
        $user = User::factory()->create(['role' => 'candidate']);

        $this->actingAs($user)
            ->put(route('candidate.profile.update'), [
                'fullname' => $user->name,
                'phone' => '0901234567',
                'avatar' => UploadedFile::fake()->createWithContent(
                    'avatar.gif',
                    base64_decode('R0lGODlhAQABAAD/ACwAAAAAAQABAAACADs='),
                ),
            ])
            ->assertSessionHas('status');

        $candidate = DB::table('candidates')->where('user_id', $user->id)->first();
        $this->assertNotNull($candidate->avatar);
        $avatarPath = public_path(ltrim($candidate->avatar, '/'));
        $this->assertFileExists($avatarPath);

        $this->actingAs($user)
            ->put(route('candidate.profile.update'), [
                'fullname' => $user->name,
                'phone' => '0901234567',
                'remove_avatar' => '1',
            ])
            ->assertSessionHas('status');

        $this->assertDatabaseHas('candidates', ['id' => $candidate->id, 'avatar' => null]);
        $this->assertFileDoesNotExist($avatarPath);
    }

    public function test_candidate_can_update_settings_and_only_read_owned_notifications(): void
    {
        $user = User::factory()->create(['role' => 'candidate']);
        $otherUser = User::factory()->create(['role' => 'candidate']);
        $this->actingAs($user)->put(route('candidate.settings.update'), [
            'weekly_jobs' => '1',
            'application_updates' => '1',
        ])->assertSessionHas('status');

        $candidateId = DB::table('candidates')->where('user_id', $user->id)->value('id');
        $settings = json_decode(DB::table('candidate_preferences')->where('candidate_id', $candidateId)->value('settings'), true);
        $this->assertTrue($settings['weekly_jobs']);
        $this->assertFalse($settings['profile_visible']);

        $notificationId = DB::table('notifications')->insertGetId([
            'user_id' => $user->id,
            'type' => 'application',
            'title' => 'Application update',
            'message' => 'Your application was reviewed.',
            'is_read' => false,
            'created_at' => now(),
        ]);
        $otherNotificationId = DB::table('notifications')->insertGetId([
            'user_id' => $otherUser->id,
            'type' => 'application',
            'title' => 'Private update',
            'message' => 'Private notification.',
            'is_read' => false,
            'created_at' => now(),
        ]);

        $this->actingAs($user)->put(route('candidate.notifications.read', $notificationId))->assertSessionHas('status');
        $this->assertDatabaseHas('notifications', ['id' => $notificationId, 'is_read' => true]);
        $this->assertDatabaseHas('notifications', ['id' => $otherNotificationId, 'is_read' => false]);
    }

    private function createJob(): int
    {
        $companyId = DB::table('companies')->insertGetId([
            'name' => 'Test Company',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return DB::table('jobs')->insertGetId([
            'company_id' => $companyId,
            'title' => 'Test Candidate Job',
            'description' => 'A test job description.',
            'requirements' => 'PHP experience.',
            'benefits' => 'Flexible work.',
            'location' => 'Ha Noi',
            'status' => 'approved',
            'deadline' => today()->addDays(10),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
