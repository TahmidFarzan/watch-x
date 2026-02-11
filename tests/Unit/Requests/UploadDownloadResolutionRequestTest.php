<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\UploadDownloadResolutionRequest;
use App\Models\UploadDownloadResolution;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Routing\Route as IlluminateRoute;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class UploadDownloadResolutionRequestTest extends TestCase
{
    use DatabaseMigrations;

    protected User $administrator;
    protected UploadDownloadResolution $uploadDownloadResolution;

    protected function setUp(): void
    {
        parent::setUp();

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);

        $this->uploadDownloadResolution = UploadDownloadResolution::factory()->create();
    }

    /* -------------------------------------------------
    | REQUEST DATA BUILDER
    |-------------------------------------------------*/

    protected function requestData(array $override = []): array
    {
        return array_merge([
            'name'  => '1080p',
            'brief' => null,
        ], $override);
    }

    /* -------------------------------------------------
    | REQUEST RUNNERS
    |-------------------------------------------------*/

    protected function validateCreate(array $data): void
    {
        $routeName = 'back-office.upload-manager.download-resolutions.save';
        $params = [];

        $request = UploadDownloadResolutionRequest::create(
            route($routeName),
            'POST',
            $data
        );

        $this->runRequest($request, $routeName, $params);
    }

    protected function validateUpdate(array $data): void
    {
        $routeName = 'back-office.upload-manager.download-resolutions.update';
        $params = [
            'slug' => $this->uploadDownloadResolution->slug,
        ];

        $request = UploadDownloadResolutionRequest::create(
            route($routeName, $params),
            'PATCH',
            $data
        );

        $this->runRequest($request, $routeName, $params);
    }

    protected function runRequest(
        UploadDownloadResolutionRequest $request,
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

    public function test_validation_fails_when_name_not_string(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['name' => 123])
        );
    }

    public function test_validation_fails_when_name_too_long(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['name' => str_repeat('a', 201)])
        );
    }

    /* -------------------------------------------------
    | UNIQUE NAME (withValidator)
    |-------------------------------------------------*/

    public function test_validation_fails_when_name_duplicate_on_create(): void
    {
        UploadDownloadResolution::factory()->create([
            'name' => '4K',
        ]);

        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['name' => '4K'])
        );
    }

    public function test_validation_fails_when_name_duplicate_on_update(): void
    {
        UploadDownloadResolution::factory()->create([
            'name' => '720p',
        ]);

        $this->expectException(ValidationException::class);

        $this->validateUpdate(
            $this->requestData(['name' => '720p'])
        );
    }

    public function test_validation_passes_when_updating_same_resolution_with_same_name(): void
    {
        $this->validateUpdate(
            $this->requestData(['name' => $this->uploadDownloadResolution->name])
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
