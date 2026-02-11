<?php
namespace Tests\Unit\Requests;

use App\Http\Requests\AuthUserAccountRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AuthUserAccountRequestTest extends TestCase
{
    use DatabaseMigrations;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();
        $this->actingAs($this->user);
    }

    /* -------------------------------------------------
    | REQUEST DATA BUILDER
    |-------------------------------------------------*/

    protected function requestData(array $override = []): array
    {
        return array_merge([
            'name'                  => 'Updated Name',
            'email'                 => $this->user->email,
            'change_password'       => false,

            'current_password'      => null,
            'password'              => null,
            'password_confirmation' => null,
        ], $override);
    }

    /* -------------------------------------------------
    | REQUEST RUNNER
    |-------------------------------------------------*/

    protected function validateRequest(array $data): void
    {
        $request = AuthUserAccountRequest::create(
            route("auth-user.account.update"),
            'POST',
            $data
        );

        $request->setContainer(app());
        $request->setRedirector(app('redirect'));
        $request->setUserResolver(fn() => $this->user);

        $request->validateResolved();
    }

    /* -------------------------------------------------
    | BASIC VALIDATION
    |-------------------------------------------------*/

    public function test_validation_fails_when_name_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['name' => null])
        );
    }

    /* -------------------------------------------------
    | EMAIL
    |-------------------------------------------------*/

    public function test_validation_fails_when_email_not_unique(): void
    {
        User::factory()->create([
            'email' => 'taken@example.com',
        ]);

        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['email' => 'taken@example.com'])
        );
    }

    /* -------------------------------------------------
    | PASSWORD LOGIC
    |-------------------------------------------------*/

    public function test_validation_passes_without_password_change(): void
    {
        $this->validateRequest(
            $this->requestData(['change_password' => false])
        );

        $this->assertTrue(true);
    }

    public function test_validation_passes_when_password_change_enabled(): void
    {
        $this->validateRequest(
            $this->requestData([
                'change_password'       => true,
                'current_password'      => 'oldpassword',
                'password'              => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ])
        );

        $this->assertTrue(true);
    }

    public function test_validation_fails_when_password_confirmation_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData([
                'change_password'  => true,
                'password'         => 'newpassword123',
                'current_password' => 'oldpassword',
            ])
        );
    }

    public function test_validation_fails_when_current_password_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData([
                'change_password'       => true,
                'password'              => 'newpassword123',
                'password_confirmation' => 'newpassword123',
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
