<?php
namespace App\Http\Controllers;

use App\Contracts\Service\AuthServiceContract;
use App\Http\Requests\AuthUserAccountRequest;
use App\Http\Requests\AuthUserProfileRequest;
use App\Http\Requests\ForgotPasswordRequest;
use App\Contracts\Service\DashboardServiceContract;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\ResetPasswordRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AuthController extends Controller
{
    protected AuthServiceContract $authService;
    protected DashboardServiceContract $dashboardService;

    public function __construct(AuthServiceContract $authService, DashboardServiceContract $dashboardService)
    {
        $this->middleware('guest')->only(['login', 'register', 'forgotPassword', 'resetPassword']);
        $this->middleware('guest')->only(['loginForm', 'registerForm', 'forgetPasswordForm', 'resetPasswordIndex']);
        $this->middleware('auth')->only(['logout', 'emailVerificationResend']);
        $this->middleware(['auth', 'signed'])->only(['emailVerification']);

        $this->middleware('auth')->only(['dashboard']);
        $this->middleware('throttle:3,1')->only(['login']);

        $this->authService = $authService;
        $this->dashboardService = $dashboardService;
    }

    public function loginForm()
    {
        return Inertia::render('auth/Login');
    }

    public function registerForm()
    {
        abort(401, __("form-requests.auth.register.is_not_allow"));
        return Inertia::render('auth/Register');
    }

    public function forgetPasswordForm()
    {
        return Inertia::render('auth/ForgotPassword');
    }

    public function resetPasswordForm($token, $email)
    {
        return Inertia::render('auth/ResetPassword', [
            'token' => $token,
            'email' => $email,
        ]);
    }

    public function emailVerificationNotice()
    {
        return Inertia::render('auth/EmailVerification');
    }

    public function login(LoginRequest $request)
    {
        $result = $this->authService->login($request);

        if ($result['status'] == "success") {
            return to_route('auth-user.dashboard.index')->with('flash_message', [
                'message' => $result['message'],
                'status'  => $result['status'],
            ]);
        }

        return back()->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function register(RegisterRequest $request)
    {
        abort(401, __("form-requests.auth.register.is_not_allow"));
        $result = $this->authService->register($request);

        if ($result['status'] == "success") {
            return to_route('auth-user.dashboard.index')->with('flash_message', [
                'message' => $result['message'],
                'status'  => $result['status'],
            ]);
        }

        return back()->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function logout(Request $request)
    {
        $result = $this->authService->logout($request);

        return to_route('login')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function forgotPassword(ForgotPasswordRequest $request)
    {
        $result = $this->authService->forgotPassword($request);

        return back()->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function resetPassword(ResetPasswordRequest $request, string $token, string $email)
    {
        $result = $this->authService->resetPassword($request, $token, $email);

        return to_route('login')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function emailVerification(Request $request, $id, $hash)
    {
        $result = $this->authService->emailVerification($request, $id, $hash);

        if ($result['status'] == "success") {
            return to_route('auth-user.dashboard.index')->with('flash_message', [
                'message' => $result['message'],
                'status'  => $result['status'],
            ]);
        }

        return to_route('login')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function emailVerificationResend(Request $request)
    {
        $result = $this->authService->emailVerificationResend($request);

        return back()->with('status', $result['message']);
    }

    public function profileIndex(Request $request)
    {
        $record = $this->authService->record();

        $record = $this->authService->lazyLoad($request, $record);

        return Inertia::render('auth-user/Profile', [
            'record' => $record,
        ]);
    }

    public function accountIndex(Request $request)
    {
        $record = $this->authService->record();

        $record = $this->authService->lazyLoad($request, $record);
        return Inertia::render('auth-user/Account', [
            'record' => $record,
        ]);
    }

    public function dashboard(Request $request)
    {
        return Inertia::render('auth-user/Dashboard');
    }

    public function profileUpdate(AuthUserProfileRequest $request)
    {
        $record   = $this->authService->record();
        $result = $this->authService->profileUpdate($request, $record);
        return to_route('auth-user.profile.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }

    public function accountUpdate(AuthUserAccountRequest $request)
    {
        $record   = $this->authService->record();
        $result = $this->authService->accountUpdate($request, $record);

        return to_route('auth-user.account.index')->with('flash_message', [
            'message' => $result['message'],
            'status'  => $result['status'],
        ]);
    }
}
