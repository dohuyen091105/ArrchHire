<?php

namespace Tests\Feature;

use App\Models\Candidate;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CandidateProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_candidate_profile_displays_account_data_and_requires_login(): void
    {
        $this->get('/views/candidate/profile.php')
            ->assertRedirect('/views/auth/login.php');

        $candidate = User::create([
            'name' => 'Nguyen Thi B',
            'email' => 'candidate@example.com',
            'password' => 'StrongPass123',
            'role' => 'candidate',
            'status' => 'active',
        ]);

        Candidate::create([
            'user_id' => $candidate->id,
            'full_name' => 'Nguyen Thi B',
            'phone' => '0901234567',
            'city' => 'hn',
        ]);

        $this->actingAs($candidate)
            ->get('/views/candidate/profile.php')
            ->assertOk()
            ->assertSee('value="Nguyen Thi B"', false)
            ->assertSee('value="0901234567"', false)
            ->assertSee('action="'.route('candidate.profile.update').'"', false)
            ->assertSee('name="_token"', false);
    }

    public function test_candidate_can_update_profile_and_account_name(): void
    {
        $candidate = User::create([
            'name' => 'Old Name',
            'email' => 'candidate@example.com',
            'password' => 'StrongPass123',
            'role' => 'candidate',
            'status' => 'active',
        ]);

        $this->actingAs($candidate)
            ->put(route('candidate.profile.update'), [
                'fullname' => 'New Candidate Name',
                'job_title' => 'Backend Developer',
                'phone' => '+84 901 234 567',
                'dob' => '2000-05-15',
                'gender' => 'female',
                'city' => 'hn',
                'address' => 'Cau Giay, Ha Noi',
                'bio' => 'Experienced Laravel developer.',
            ])
            ->assertRedirect(route('candidate.profile'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('users', [
            'id' => $candidate->id,
            'name' => 'New Candidate Name',
        ]);
        $this->assertDatabaseHas('candidates', [
            'user_id' => $candidate->id,
            'full_name' => 'New Candidate Name',
            'job_title' => 'Backend Developer',
            'phone' => '+84 901 234 567',
            'gender' => 'female',
            'city' => 'hn',
            'address' => 'Cau Giay, Ha Noi',
            'bio' => 'Experienced Laravel developer.',
        ]);
        $this->assertSame(
            '2000-05-15',
            Candidate::where('user_id', $candidate->id)->firstOrFail()->date_of_birth->toDateString(),
        );
    }

    public function test_profile_update_rejects_invalid_fields_and_other_roles(): void
    {
        $candidate = User::create([
            'name' => 'Candidate',
            'email' => 'candidate@example.com',
            'password' => 'StrongPass123',
            'role' => 'candidate',
            'status' => 'active',
        ]);

        $this->actingAs($candidate)
            ->put(route('candidate.profile.update'), [
                'fullname' => 'Candidate',
                'phone' => 'invalid-phone',
                'gender' => 'unknown',
                'city' => 'unknown',
            ])
            ->assertSessionHasErrors(['phone', 'gender', 'city']);

        $employer = User::create([
            'name' => 'Employer',
            'email' => 'employer@example.com',
            'password' => 'StrongPass123',
            'role' => 'employer',
            'status' => 'active',
        ]);

        $this->actingAs($employer)
            ->get(route('candidate.profile'))
            ->assertForbidden();

        $this->actingAs($employer)
            ->put(route('candidate.profile.update'), [
                'fullname' => 'Employer',
                'phone' => '0901234567',
            ])
            ->assertForbidden();
    }
}
