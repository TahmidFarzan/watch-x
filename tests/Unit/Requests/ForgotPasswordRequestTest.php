<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\ForgotPasswordRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ForgotPasswordRequestTest extends TestCase
{
    use DatabaseMigrations;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create([
            'email' => 'user@example.com',
        ]);
    }

    /* -------------------------------------------------
    | REQUEST DATA BUILDER
    |-------------------------------------------------*/

    protected function requestData(array $override = []): array
    {
        return array_merge([
            'email' => $this->user->email,
        ], $override);
    }

    /* -------------------------------------------------
    | REQUEST RUNNER
    |-------------------------------------------------*/

    protected function validateRequest(array $data): void
    {
        $request = ForgotPasswordRequest::create(
            '/forgot-password',
            'POST',
            $data
        );

        $request->setContainer(app());
        $request->setRedirector(app('redirect'));

        $request->validateResolved();
    }

    /* -------------------------------------------------
    | EMAIL
    |-------------------------------------------------*/

    public function test_validation_fails_when_email_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest([]);
    }

    public function test_validation_fails_when_email_invalid(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['email' => 'not-an-email'])
        );
    }

    public function test_validation_fails_when_email_does_not_exist(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['email' => 'unknown@example.com'])
        );
    }

    /* -------------------------------------------------
    | VALID CASE
    |-------------------------------------------------*/

    public function test_validation_passes_with_existing_email(): void
    {
        $this->validateRequest(
            $this->requestData()
        );

        $this->assertTrue(true);
    }
}
