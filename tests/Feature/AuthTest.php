<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_auth_pages_render_csrf_protected_post_forms(): void
    {
        $this->get('/views/auth/login.php')
            ->assertOk()
            ->assertSee('action="'.route('login.store').'"', false)
            ->assertSee('name="_token"', false);

        $this->get('/views/auth/register.php')
            ->assertOk()
            ->assertSee('action="'.route('register.store').'"', false)
            ->assertSee('name="_token"', false);
    }

    public function test_private_pages_redirect_guests_and_reject_other_roles(): void
    {
        $this->get('/views/candidate/dashboard.php')
            ->assertRedirect('/views/auth/login.php');

        $candidate = User::create([
            'name' => 'Candidate User',
            'email' => 'candidate@example.com',
            'password' => 'StrongPass123',
            'role' => 'candidate',
            'status' => 'active',
        ]);

        $this->actingAs($candidate)
            ->get('/views/employer/dashboard.php')
            ->assertForbidden();
    }

    public function test_logout_form_uses_named_route_and_includes_csrf_token(): void
    {
        $candidate = User::create([
            'name' => 'Candidate User',
            'email' => 'candidate@example.com',
            'password' => 'StrongPass123',
            'role' => 'candidate',
            'status' => 'active',
        ]);

        $this->actingAs($candidate)
            ->get('/views/candidate/dashboard.php')
            ->assertOk()
            ->assertSee('action="'.route('logout').'"', false)
            ->assertSee('name="_token"', false);
    }

    public function test_candidate_can_register_and_is_signed_in(): void
    {
        $response = $this->post(route('register.store'), [
            'role' => 'candidate',
            'fullName' => 'Nguyen Van A',
            'email' => 'candidate@example.com',
            'password' => 'StrongPass123',
            'password_confirmation' => 'StrongPass123',
            'terms' => '1',
        ]);

        $response->assertRedirect('/views/candidate/dashboard.php');
        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'name' => 'Nguyen Van A',
            'email' => 'candidate@example.com',
            'role' => 'candidate',
            'status' => 'active',
        ]);

        $this->assertTrue(Hash::check('StrongPass123', User::where('email', 'candidate@example.com')->firstOrFail()->password));
    }

    public function test_employer_can_log_in_and_log_out(): void
    {
        User::create([
            'name' => 'Employer User',
            'email' => 'employer@example.com',
            'password' => 'StrongPass123',
            'role' => 'employer',
            'status' => 'active',
        ]);

        $this->post(route('login.store'), [
            'email' => 'employer@example.com',
            'password' => 'StrongPass123',
        ])->assertRedirect('/views/employer/dashboard.php');

        $this->assertAuthenticated();

        $this->post(route('logout'))->assertRedirect('/views/auth/login.php');
        $this->assertGuest();
    }

    public function test_blocked_account_cannot_log_in(): void
    {
        User::create([
            'name' => 'Blocked User',
            'email' => 'blocked@example.com',
            'password' => 'StrongPass123',
            'role' => 'candidate',
            'status' => 'blocked',
        ]);

        $this->from('/views/auth/login.php')->post(route('login.store'), [
            'email' => 'blocked@example.com',
            'password' => 'StrongPass123',
        ])->assertRedirect('/views/auth/login.php')->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_login_rejects_a_malformed_password_hash_without_throwing(): void
    {
        $user = User::create([
            'name' => 'Employer User',
            'email' => 'employer@example.com',
            'password' => 'StrongPass123',
            'role' => 'employer',
            'status' => 'active',
        ]);
        DB::table('users')->where('id', $user->id)->update([
            'password' => substr(Hash::make('StrongPass123'), 1),
        ]);

        $this->from('/views/auth/login.php')->post(route('login.store'), [
            'email' => $user->email,
            'password' => 'StrongPass123',
        ])->assertRedirect('/views/auth/login.php')->assertSessionHasErrors('email');

        $this->assertGuest();
    }
}
