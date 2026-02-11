<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\RegisterRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class RegisterRequestTest extends TestCase
{
    use DatabaseMigrations;

    /* -------------------------------------------------
    | REQUEST DATA BUILDER
    |-------------------------------------------------*/

    protected function requestData(array $override = []): array
    {
        return array_merge([
            'name'                  => 'John Doe',
            'email'                 => 'john@example.com',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ], $override);
    }

    /* -------------------------------------------------
    | REQUEST RUNNER
    |-------------------------------------------------*/

    protected function validateRequest(array $data): void
    {
        $request = RegisterRequest::create(
            '/register',
            'POST',
            $data
        );

        $request->setContainer(app());
        $request->setRedirector(app('redirect'));

        $request->validateResolved();
    }

    /* -------------------------------------------------
    | NAME
    |-------------------------------------------------*/

    public function test_validation_fails_when_name_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['name' => null])
        );
    }

    public function test_validation_fails_when_name_not_string(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['name' => 123])
        );
    }

    public function test_validation_fails_when_name_too_long(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['name' => str_repeat('a', 256)])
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

    public function test_validation_fails_when_email_duplicate(): void
    {
        User::factory()->create([
            'email' => 'john@example.com',
        ]);

        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['email' => 'john@example.com'])
        );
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
        $this->validateRequest(
            $this->requestData()
        );

        $this->assertTrue(true);
    }
}
