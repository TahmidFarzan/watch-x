<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ResetPasswordRequestTest extends TestCase
{
    use DatabaseMigrations;

    /* -------------------------------------------------
    | REQUEST DATA BUILDER
    |-------------------------------------------------*/

    protected function requestData(array $override = []): array
    {
        return array_merge([
            'token'                 => 'reset-token-123',
            'email'                 => 'user@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ], $override);
    }

    /* -------------------------------------------------
    | REQUEST RUNNER
    |-------------------------------------------------*/

    protected function validateRequest(array $data): void
    {
        $request = ResetPasswordRequest::create(
            '/reset-password',
            'POST',
            $data
        );

        $request->setContainer(app());
        $request->setRedirector(app('redirect'));

        $request->validateResolved();
    }

    /* -------------------------------------------------
    | TOKEN
    |-------------------------------------------------*/

    public function test_validation_fails_when_token_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['token' => null])
        );
    }

    /* -------------------------------------------------
    | EMAIL
    |-------------------------------------------------*/

    public function test_validation_fails_when_email_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['email' => null])
        );
    }

    public function test_validation_fails_when_email_invalid(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['email' => 'not-an-email'])
        );
    }

    public function test_validation_fails_when_email_not_exists(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['email' => 'missing@example.com'])
        );
    }

    public function test_validation_passes_when_email_exists(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
        ]);

        $this->validateRequest(
            $this->requestData(['email' => 'user@example.com'])
        );

        $this->assertTrue(true);
    }

    /* -------------------------------------------------
    | PASSWORD
    |-------------------------------------------------*/

    public function test_validation_fails_when_password_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['password' => null])
        );
    }

    public function test_validation_fails_when_password_too_short(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData([
                'password'              => 'short',
                'password_confirmation' => 'short',
            ])
        );
    }

    public function test_validation_fails_when_password_confirmation_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['password_confirmation' => null])
        );
    }

    public function test_validation_fails_when_password_confirmation_mismatch(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData([
                'password_confirmation' => 'different-password',
            ])
        );
    }

    /* -------------------------------------------------
    | VALID CASE
    |-------------------------------------------------*/

    public function test_validation_passes_with_valid_data(): void
    {
        User::factory()->create([
            'email' => 'user@example.com',
        ]);

        $this->validateRequest(
            $this->requestData(['email' => 'user@example.com'])
        );

        $this->assertTrue(true);
    }
}
