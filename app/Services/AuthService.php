<?php
namespace App\Services;

use App\Contracts\Service\AuthServiceContract;
use App\Helpers\MediaHelper;
use App\Http\Requests\AuthUserAccountRequest;
use App\Http\Requests\AuthUserProfileRequest;
use App\Http\Requests\ForgotPasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified as VerifiedEvent;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Password;
use Spatie\Activitylog\Facades\LogBatch;
use Exception;

class AuthService implements AuthServiceContract
{
    public function record(): User
    {
        return Auth::user();
    }

    public function lazyLoad(Request $request, User $record): User
    {
        $record->load([
            'createdBy',
            'activities' => fn($query) => $query->latest(),
            'activities.causer',
        ]);
        $record->updated_by         = $record->updatedBy() ?? null;
        $record->profile_image_url = $record->profileImage()->getUrl() ?? null;
        return $record;
    }

    public function login(LoginRequest $request): array
    {
        try {
            if (! Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
                return [
                    "status"  => "error",
                    "message" => __("status-messages.auth.login.credential_fail"),
                ];
            }

            $request->session()->regenerate();

            return [
                "status"  => "success",
                "message" => __("status-messages.auth.login.success"),
            ];
        } catch (Exception $ex) {
            Log::error("Login error.", [
                'exception'    => $ex,
                'request_data' => $request->input(),
            ]);
            return [
                "status"  => "error",
                "message" => __("status-messages.auth.login.fail"),
            ];
        }
    }

    public function register(RegisterRequest $request): array
    {
        try {
            $user = User::create([
                'name'             => $request->name,
                'email'            => $request->email,
                'password'         => Hash::make($request->password),
                'updated_at'       => null,
                'created_by_id'    => null,
                'is_administrator' => false,
                'is_default'       => false,

                'created_at'       => now(),
            ]);

            event(new Registered($user));
            Auth::login($user);

            return [
                "status"  => "success",
                "message" => __("status-messages.auth.register.success"),
            ];
        } catch (Exception $ex) {
            Log::error("Register error.", [
                'exception'    => $ex,
                'request_data' => $request->input(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.auth.register.fail"),
            ];
        }
    }

    public function logout(Request $request): array
    {
        try {
            if (Auth::check()) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            }

            return [
                "status"  => "success",
                "message" => __("status-messages.auth.logout.success"),
            ];
        } catch (Exception $ex) {
            Log::error("Logout error.", [
                'exception'    => $ex,
                'request_data' => Auth::user() ?? null,
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.auth.logout.fail"),
            ];
        }
    }

    public function forgotPassword(ForgotPasswordRequest $request): array
    {
        try {
            $status = Password::sendResetLink($request->only('email'));

            return $status === Password::RESET_LINK_SENT
            ? ['status' => "success", 'message' => __("status-messages.auth.forget_password.success")]
            : ['status' => "error", 'message' => __("status-messages.auth.forget_password.fail")];
        } catch (Exception $ex) {
            Log::error("Forget password error.", [
                'exception'    => $ex,
                'request_data' => $request->input(),
            ]);

            return [
                "status"  => "error",
                "message" => __("status-messages.auth.forget_password.fail"),
            ];
        }
    }

    public function resetPassword(ResetPasswordRequest $request, string $token, string $email): array
    {
        try {
            $status = Password::reset(
                [
                    'email'                 => $request->email,
                    'password'              => $request->password,
                    'password_confirmation' => $request->password_confirmation,
                    'token'                 => $request->token,
                ],
                function ($user) use ($request) {
                    $user->forceFill([
                        'password' => bcrypt($request->password),
                    ])->save();

                    event(new PasswordReset($user));
                }
            );

            return $status === Password::PASSWORD_RESET
            ? ['status' => "success", "message" => __("status-messages.auth.reset_password.success")]
            : ['status' => "error", "message" => __("status-messages.auth.reset_password.fail")];
        } catch (Exception $ex) {
            Log::error("Reset password error.", [
                'exception'    => $ex,
                'request_data' => $request->input(),
            ]);
            return [
                "status"  => "error",
                "message" => __("status-messages.auth.reset_password.fail"),
            ];
        }
    }

    public function emailVerification(Request $request, $id, $hash): array
    {
        try {
            $user = $request->user();

            if ($user->markEmailAsVerified()) {
                return ['status' => "success", 'message' => __("status-messages.auth.email_verification.success")];
            }

            if (! hash_equals((string) $hash, sha1($user->getEmailForVerification()))) {
                return ['status' => "error", 'message' => __('status-messages.auth.email_verification.expired')];
            }

            if (! $user->markEmailAsVerified()) {
                event(new VerifiedEvent($user));
            }

            return ['status' => "error", 'message' => __('status-messages.auth.email_verification.fail')];
        } catch (Exception $ex) {
            Log::error("Email verify error.", [
                'exception'    => $ex,
                'request_data' => $request->input(),
            ]);
            return ['status' => "error", 'message' => __('status-messages.auth.email_verification.fail')];
        }
    }

    public function emailVerificationResend(Request $request): array
    {
        try {
            $user = $request->user();

            $user->sendEmailVerificationNotification();

            return ['status' => "success", 'message' => __('status-messages.auth.email_verification.request_success')];
        } catch (Exception $ex) {
            Log::error("Email verify request send error.", [
                'exception'    => $ex,
                'request_data' => $request->input(),
            ]);
            return ['status' => "error", 'message' => __('status-messages.auth.email_verification.request_fail')];
        }
    }

    public function profileUpdate(AuthUserProfileRequest $request, User $user): array
    {
        DB::beginTransaction();
        try {
            LogBatch::startBatch();

            $user->name           = $request->input('name');
            $user->birth_date     = $request->input('birth_date');
            $user->gender         = $request->input('gender');
            $user->religion       = $request->input('religion');
            $user->marital_status = $request->input('marital_status');
            $user->mobile         = $request->input('mobile');
            $user->profession    = $request->input('profession');
            $user->save();

            self::saveUserProfileImage($request, $user);

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.auth.profile.save.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();

            Log::error("Auth profile update fail.", [
                'exception'    => $ex,
                'request_data' => $request->input(),
            ]);

            return [
                "status"  => "error",
                "message" => __('status-messages.auth.profile.save.fail'),
            ];
        }
    }

    public function accountUpdate(AuthUserAccountRequest $request, User $user): array
    {

        DB::beginTransaction();
        try {
            $emailNeedToVerified = false;
            if (! ($request->input('email') == Auth::user()->email)) {
                $emailNeedToVerified = true;
            }

            LogBatch::startBatch();

            $user->name              = $request->input('name');
            $user->email             = $request->input('email');
            $user->email_verified_at = $emailNeedToVerified ? null : $user->email_verified_at;
            if ($request->change_password == 1) {
                $user->password = Hash::make($request->input('password'));
            }
            $user->save();

            if ($emailNeedToVerified == 1) {
                $user->sendEmailVerificationNotification();
            }

            LogBatch::endBatch();
            DB::commit();

            return [
                "status"  => "success",
                "message" => __("status-messages.auth.account.save.success"),
            ];
        } catch (Exception $ex) {
            DB::rollback();
            Log::error("Auth account update fail.", [
                'exception'    => $ex,
                'request_data' => $request->input(),
            ]);

            return [
                "status"  => "error",
                "message" => __('status-messages.auth.account.save.fail'),
            ];
        }
    }

    private static function saveUserProfileImage(AuthUserProfileRequest $request, User $user)
    {
        if ($request->hasFile('profile_image')) {
            $existingProfileImage = $user->profileImage();
            if ($existingProfileImage) {
                $existingProfileImage->delete();
            }

            $uploadProfileImage = $request->file('profile_image');

            if ($uploadProfileImage) {
                $extension = $uploadProfileImage->getClientOriginalExtension();
                $fileName  = MediaHelper::generateMediaName($user->name, $extension, 200);

                $user->addMedia($uploadProfileImage)
                    ->usingFileName($fileName)
                    ->withCustomProperties([
                        "alt"     => $user->name ?? null,
                        "caption" => $user->name ?? null,
                        "role"    => MediaHelper::MEDIA_ROLE_PROFILE_IMAGE,
                    ])
                    ->toMediaCollection($user->media_collection_name);
            }
        }
    }
}
