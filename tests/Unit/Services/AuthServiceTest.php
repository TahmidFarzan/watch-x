<?php

namespace Tests\Unit\Services;

use App\Http\Requests\AuthUserAccountRequest;
use App\Http\Requests\AuthUserProfileRequest;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Models\User;
use App\Services\AuthService;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class AuthServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected AuthService $authService;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->authService = app(AuthService::class);

        $this->user = User::factory()->create([
            'password' => Hash::make('password123'),
        ]);
    }

    /* -------------------------------------------------
    | BASIC
    |-------------------------------------------------*/

    public function test_returns_authenticated_user(): void
    {
        $this->actingAs($this->user);

        $authUser = $this->authService->authUser();

        $this->assertSame($this->user->id, $authUser->id);
    }

    public function test_finds_user_by_slug_or_id(): void
    {
        $foundById = $this->authService->findBySlug($this->user->id);
        $foundBySlug = $this->authService->findBySlug($this->user->slug);

        $this->assertSame($this->user->id, $foundById->id);
        $this->assertSame($this->user->id, $foundBySlug->id);
    }

    public function test_loads_user_relations(): void
    {
        $loaded = $this->authService->loadRelations($this->user);

        $this->assertTrue($loaded->relationLoaded('createdBy'));
        $this->assertTrue($loaded->relationLoaded('activities'));
    }

    /* -------------------------------------------------
    | LOGIN / LOGOUT
    |-------------------------------------------------*/

    public function test_login_successfully(): void
    {
        $request = LoginRequest::create('/', 'POST', [
            'email' => $this->user->email,
            'password' => 'password123',
        ]);

        $result = $this->authService->login($request);

        $this->assertSame('success', $result['status']);
        $this->assertTrue(Auth::check());
    }

    public function test_login_fails_with_invalid_credentials(): void
    {
        $request = LoginRequest::create('/', 'POST', [
            'email' => $this->user->email,
            'password' => 'wrong-password',
        ]);

        $result = $this->authService->login($request);

        $this->assertSame('error', $result['status']);
        $this->assertFalse(Auth::check());
    }

    public function test_logout_successfully(): void
    {
        $this->actingAs($this->user);

        $result = $this->authService->logout();

        $this->assertSame('success', $result['status']);
        $this->assertFalse(Auth::check());
    }

    /* -------------------------------------------------
    | REGISTER
    |-------------------------------------------------*/

    public function test_registers_user_successfully(): void
    {
        Event::fake([Registered::class]);

        $request = RegisterRequest::create('/', 'POST', [
            'name' => 'New User',
            'email' => 'newuser@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $result = $this->authService->register($request);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas((new User())->getTable(), [
            'email' => 'newuser@example.com',
        ]);

        Event::assertDispatched(Registered::class);
    }

    /* -------------------------------------------------
    | PASSWORD
    |-------------------------------------------------*/

    public function test_forgot_password_sends_reset_link(): void
    {
        Password::shouldReceive('sendResetLink')
            ->once()
            ->andReturn(Password::RESET_LINK_SENT);

        $request = ForgotPasswordRequest::create('/', 'POST', [
            'email' => $this->user->email,
        ]);

        $result = $this->authService->forgotPassword($request);

        $this->assertSame('success', $result['status']);
    }

    public function test_reset_password_successfully(): void
    {
        Password::shouldReceive('reset')
            ->once()
            ->andReturn(Password::PASSWORD_RESET);

        $request = ResetPasswordRequest::create('/', 'POST', [
            'email' => $this->user->email,
            'password' => 'newpassword',
            'password_confirmation' => 'newpassword',
            'token' => 'token',
        ]);

        $result = $this->authService->resetPassword($request, 'token', $this->user->email);

        $this->assertSame('success', $result['status']);
    }

    /* -------------------------------------------------
    | EMAIL VERIFICATION
    |-------------------------------------------------*/

    public function test_email_verification_success(): void
    {
        Event::fake([Verified::class]);

        $this->actingAs($this->user);

        $request = Request::create('/');
        $request->setUserResolver(fn () => $this->user);

        $hash = sha1($this->user->getEmailForVerification());

        $result = $this->authService->emailVerification($request, $this->user->id, $hash);

        $this->assertSame('success', $result['status']);
    }

    public function test_resends_email_verification(): void
    {
        $this->actingAs($this->user);

        $request = Request::create('/');
        $request->setUserResolver(fn () => $this->user);

        $result = $this->authService->emailVerificationResend($request);

        $this->assertSame('success', $result['status']);
    }

    /* -------------------------------------------------
    | PROFILE / ACCOUNT
    |-------------------------------------------------*/

    public function test_updates_user_profile_successfully(): void
    {
        $request = AuthUserProfileRequest::create('/', 'POST', [
            'name' => 'Updated Name',
            'gender' => 'Male',
            'mobile' => '01700000000',
        ]);

        $result = $this->authService->profileUpdate($request, $this->user);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($this->user->getTable(), [
            'id' => $this->user->id,
            'name' => 'Updated Name',
        ]);
    }

    public function test_updates_user_account_successfully(): void
    {
        $this->actingAs($this->user);

        $request = AuthUserAccountRequest::create('/', 'POST', [
            'name' => 'Account Name',
            'email' => 'updated@example.com',
            'change_password' => 1,
            'password' => 'newpassword',
        ]);

        $result = $this->authService->accountUpdate($request, $this->user);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($this->user->getTable(), [
            'id' => $this->user->id,
            'email' => 'updated@example.com',
        ]);
    }
}
