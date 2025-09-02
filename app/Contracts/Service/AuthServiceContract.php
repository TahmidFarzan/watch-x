<?php

namespace App\Contracts\Service;

use Illuminate\Http\Request;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\ResetPasswordRequest;

use App\Models\User;
use App\Http\Requests\AuthUserAccountRequest;
use App\Http\Requests\AuthUserProfileRequest;

interface AuthServiceContract
{
    public function record(): User;
    public function login(LoginRequest $request): array;
    public function register(RegisterRequest $request): array;
    public function logout(Request $request): array;
    public function forgotPassword(ForgotPasswordRequest $request): array;
    public function resetPassword(ResetPasswordRequest $request, string $token, string $email): array;
    public function emailVerification(Request $request, $id, $hash): array;
    public function emailVerificationResend(Request $request): array;

    public function lazyLoad(Request $request, User $record): User;

    public function profileUpdate(AuthUserProfileRequest $request,  User $record): array;
    public function accountUpdate(AuthUserAccountRequest $request,  User $record): array;
}
