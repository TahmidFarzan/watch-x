<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\AuthUserProfileRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class AuthUserProfileRequestTest extends TestCase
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
            'name'              => 'John Doe',
            'birth_date'        => '1995-01-01',
            'gender'            => 'Male',
            'religion'          => 'Islam',
            'marital_status'    => 'Single',
            'mobile'            => '+880 1700000000',
            'profession'        => 'Developer',
            'profile_image_url' => 'https://i.ibb.co/whpjWPcp/user.png',
        ], $override);
    }

    /* -------------------------------------------------
    | REQUEST RUNNER
    |-------------------------------------------------*/

    protected function validateRequest(array $data): void
    {
        $request = AuthUserProfileRequest::create(
            route("auth-user.profile.update"),
            'POST',
            $data
        );

        $request->setContainer(app());
        $request->setRedirector(app('redirect'));
        $request->setUserResolver(fn () => $this->user);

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
    | ENUM FIELDS
    |-------------------------------------------------*/

    public function test_validation_fails_when_gender_invalid(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['gender' => 'Unknown'])
        );
    }

    public function test_validation_fails_when_religion_invalid(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['religion' => 'Buddhist'])
        );
    }

    public function test_validation_fails_when_marital_status_invalid(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['marital_status' => 'Complicated'])
        );
    }

    /* -------------------------------------------------
    | DATE
    |-------------------------------------------------*/

    public function test_validation_fails_when_birth_date_invalid(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['birth_date' => 'not-a-date'])
        );
    }

    /* -------------------------------------------------
    | MOBILE
    |-------------------------------------------------*/

    public function test_validation_fails_when_mobile_invalid(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['mobile' => 'invalid-phone@@@'])
        );
    }

    /* -------------------------------------------------
    | PROFILE IMAGE URL
    |-------------------------------------------------*/

    public function test_validation_fails_when_profile_image_url_invalid(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateRequest(
            $this->requestData(['profile_image_url' => 'not-a-valid-url'])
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
