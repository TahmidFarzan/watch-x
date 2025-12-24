<?php

namespace Tests\Feature\Controllers;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;
use Illuminate\Support\Facades\Auth;

class AuthControllerFeatureTest extends TestCase
{
    use RefreshDatabase;

    /*
    |--------------------------------------------------------------------------
    | Login / Logout
    |--------------------------------------------------------------------------
    */

    public function test_login_form_loads()
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertInertia(fn ($page) =>
                $page->component('auth/Login')
            );
    }

    public function test_user_can_login()
    {
        $user = User::factory()->create([
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        $this->post(route('login'), [
            'email'    => $user->email,
            'password' => 'password123',
        ])
            ->assertRedirect(route('auth-user.dashboard.index'));
    }

    public function test_user_can_logout()
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));
    }

    /*
    |--------------------------------------------------------------------------
    | Email Verification
    |--------------------------------------------------------------------------
    */

    public function test_email_verification_notice_loads()
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->get(route('verification.notice'))
            ->assertOk()
            ->assertInertia(fn ($page) =>
                $page->component('auth/EmailVerification')
            );
    }

    public function test_email_can_be_verified()
    {
        $user = User::factory()->unverified()->create();

        $url = URL::temporarySignedRoute(
            'verification.verify',
            now()->addMinutes(30),
            [
                'id'   => $user->id,
                'hash' => sha1($user->email),
            ]
        );

        $this->actingAs($user)
            ->get($url)
            ->assertRedirect(route('auth-user.dashboard.index'));
    }

    public function test_email_verification_resend()
    {
        $user = User::factory()->unverified()->create();

        $this->actingAs($user)
            ->post(route('verification.resend'))
            ->assertSessionHas('status');
    }

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    public function test_dashboard_loads_for_authenticated_user()
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->get(route('auth-user.dashboard.index'))
            ->assertOk()
            ->assertInertia(fn ($page) =>
                $page->component('auth-user/Dashboard')
            );
    }

    /*
    |--------------------------------------------------------------------------
    | Profile
    |--------------------------------------------------------------------------
    */

    public function test_profile_index_and_update()
    {
        $user = User::factory()->create(['email_verified_at' => now()]);

        $this->actingAs($user)
            ->get(route('auth-user.profile.index'))
            ->assertOk()
            ->assertInertia(fn ($page) =>
                $page->component('auth-user/Profile')
            );

        $this->patch(route('auth-user.profile.update'), [
            'name'           => 'Updated Name',
            'gender'         => 'Male',
            'religion'       => 'Islam',
            'marital_status' => 'Single',
        ])
            ->assertRedirect(route('auth-user.profile.index'));
    }

    /*
    |--------------------------------------------------------------------------
    | Account
    |--------------------------------------------------------------------------
    */

    public function test_account_index_and_update()
    {
        $user = User::factory()->create([
            'email_verified_at' => now(),
            'password' => Hash::make('password123'),
        ]);

        $this->actingAs($user)
            ->get(route('auth-user.account.index'))
            ->assertOk()
            ->assertInertia(fn ($page) =>
                $page->component('auth-user/Account')
            );

        $this->patch(route('auth-user.account.update'), [
            'name'             => 'Updated User',
            'email'            => $user->email,
            'change_password'  => false,
        ])
            ->assertRedirect(route('auth-user.account.index'));
    }

    /*
    |--------------------------------------------------------------------------
    | Forgot & Reset Password
    |--------------------------------------------------------------------------
    */

    public function test_forgot_password_form_loads()
    {
        $this->get(route('forgot-password'))
            ->assertOk()
            ->assertInertia(fn ($page) =>
                $page->component('auth/ForgotPassword')
            );
    }

    public function test_forgot_password_request()
    {
        $user = User::factory()->create();

        $this->post(route('forgot-password.submit'), [
            'email' => $user->email,
        ])
            ->assertSessionHas('flash_message');
    }
}
