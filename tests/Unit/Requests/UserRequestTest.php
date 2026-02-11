<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\UserRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Routing\Route as IlluminateRoute;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class UserRequestTest extends TestCase
{
    use DatabaseMigrations;

    protected User $administrator;
    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);

        $this->user = User::factory()->create();
    }

    /* -------------------------------------------------
    | REQUEST DATA BUILDER
    |-------------------------------------------------*/

    protected function requestData(array $override = []): array
    {
        return array_merge([
            'name'                  => 'John Doe',
            'email'                 => 'john@example.com',

            'birth_date'            => null,
            'gender'                => 'Male',
            'religion'              => 'Islam',
            'marital_status'        => 'Single',
            'mobile'                => '+8801712345678',

            'profession'            => 'Engineer',
            'profile_image_url'         => null,

            'set_as_verify_email'   => false,
            'change_password'       => false,

            'password'              => null,
            'password_confirmation' => null,
        ], $override);
    }

    /* -------------------------------------------------
    | REQUEST RUNNERS
    |-------------------------------------------------*/

    protected function validateCreate(array $data): void
    {
        $routeName = 'back-office.user-manager.users.save';
        $params = [];

        $request = UserRequest::create(
            route($routeName),
            'POST',
            $data,
        );

        $this->runRequest($request, $routeName, $params);
    }

    protected function validateUpdate(array $data): void
    {
        $routeName = 'back-office.user-manager.users.update';
        $params = [
            'slug' => $this->user->slug,
        ];

        $request = UserRequest::create(
            route($routeName, $params),
            'PATCH',
            $data
        );

        $this->runRequest($request, $routeName, $params);
    }

    protected function runRequest(
        UserRequest $request,
        string $routeName,
        array $params
    ): void {
        $router = app('router');

        $route = $router->getRoutes()->getByName($routeName);

        if (! $route) {
            $this->fail("Route [{$routeName}] not found.");
        }

        $boundRoute = clone $route;
        $boundRoute->bind($request);

        foreach ($params as $key => $value) {
            $boundRoute->setParameter($key, $value);
        }

        $request->setRouteResolver(fn (): IlluminateRoute => $boundRoute);
        $request->setContainer(app());
        $request->setRedirector(app('redirect'));
        $request->setUserResolver(fn () => $this->administrator);

        $request->validateResolved();
    }

    /* -------------------------------------------------
    | BASIC VALIDATION
    |-------------------------------------------------*/

    public function test_validation_fails_when_name_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['name' => null])
        );
    }

    public function test_validation_fails_when_email_invalid(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['email' => 'invalid-email'])
        );
    }

    /* -------------------------------------------------
    | ENUM FIELDS
    |-------------------------------------------------*/

    public function test_validation_fails_when_gender_invalid(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['gender' => 'Unknown'])
        );
    }

    public function test_validation_fails_when_religion_invalid(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['religion' => 'Unknown'])
        );
    }

    public function test_validation_fails_when_marital_status_invalid(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['marital_status' => 'Unknown'])
        );
    }

    /* -------------------------------------------------
    | MOBILE
    |-------------------------------------------------*/

    public function test_validation_fails_when_mobile_invalid(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['mobile' => 'abc123'])
        );
    }

    /* -------------------------------------------------
    | PROFILE IMAGE
    |-------------------------------------------------*/

    public function test_validation_passes_with_valid_profile_image_url(): void
    {
        $this->validateCreate(
            $this->requestData([
                'profile_image_url' => "https://i.ibb.co.com/whpjWPcp/user.png",
            ])
        );

        $this->assertTrue(true);
    }

    /* -------------------------------------------------
    | PASSWORD LOGIC
    |-------------------------------------------------*/

    public function test_validation_fails_when_change_password_true_and_password_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData([
                'change_password' => true,
                'password'        => null,
            ])
        );
    }

    public function test_validation_passes_when_change_password_true_with_valid_password(): void
    {
        $this->validateCreate(
            $this->requestData([
                'change_password'       => true,
                'password'              => 'password123',
                'password_confirmation' => 'password123',
            ])
        );

        $this->assertTrue(true);
    }

    /* -------------------------------------------------
    | EMAIL UNIQUE (withValidator)
    |-------------------------------------------------*/

    public function test_validation_fails_when_email_duplicate_on_create(): void
    {
        User::factory()->create([
            'email' => 'duplicate@example.com',
        ]);

        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['email' => 'duplicate@example.com'])
        );
    }

    public function test_validation_passes_when_updating_same_user_with_same_email(): void
    {
        $this->validateUpdate(
            $this->requestData(['email' => $this->user->email])
        );

        $this->assertTrue(true);
    }

    /* -------------------------------------------------
    | VALID CASE
    |-------------------------------------------------*/

    public function test_validation_passes_with_valid_data(): void
    {
        $this->validateCreate(
            $this->requestData()
        );

        $this->assertTrue(true);
    }
}
