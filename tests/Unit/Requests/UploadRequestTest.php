<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\UploadRequest;
use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\UploadTag;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Routing\Route as IlluminateRoute;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class UploadRequestTest extends TestCase
{
    use DatabaseMigrations;

    protected User $administrator;
    protected UploadCategory $category;
    protected Upload $upload;

    protected function setUp(): void
    {
        parent::setUp();

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);

        $this->category = UploadCategory::factory()->create();

        $this->upload = Upload::factory()->create([
            'upload_category_id' => $this->category->id,
        ]);
    }

    /* -------------------------------------------------
    | REQUEST DATA BUILDER
    |-------------------------------------------------*/

    protected function requestData(array $override = []): array
    {
        return array_merge([
            'name'                 => 'Test Upload',
            'brief'                => null,
            'description'          => null,
            'released_date'        => null,
            'upload_category_id'   => $this->category->id,
            'feature_image_url'    => null,
            'social_thumbnail_url' => null,
            'seo_title'            => null,
            'seo_brief'            => null,
            'seo_keywords'         => null,
            'upload_tag_ids'       => [],
        ], $override);
    }

    /* -------------------------------------------------
    | REQUEST RUNNERS
    |-------------------------------------------------*/

    protected function validateCreate(array $data): void
    {
        $routeName = 'back-office.upload-manager.uploads.save';
        $params = [];

        $request = UploadRequest::create(
            route($routeName),
            'POST',
            $data
        );

        $this->runRequest($request, $routeName, $params);
    }

    protected function validateUpdate(array $data): void
    {
        $routeName = 'back-office.upload-manager.uploads.update';
        $params = [
            'slug' => $this->upload->slug,
        ];

        $request = UploadRequest::create(
            route($routeName, $params),
            'PATCH',
            $data
        );

        $this->runRequest($request, $routeName, $params);
    }

    protected function runRequest(
        UploadRequest $request,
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
    | RELEASE DATE
    |-------------------------------------------------*/

    public function test_validation_fails_when_released_date_invalid(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['released_date' => 'not-a-date'])
        );
    }

    /* -------------------------------------------------
    | CATEGORY
    |-------------------------------------------------*/

    public function test_validation_fails_when_category_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['upload_category_id' => null])
        );
    }

    public function test_validation_fails_when_category_not_found(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['upload_category_id' => 999999])
        );
    }

    /* -------------------------------------------------
    | URL FIELDS
    |-------------------------------------------------*/

    public function test_validation_fails_when_feature_image_url_invalid(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['feature_image_url' => 'invalid-url'])
        );
    }

    public function test_validation_fails_when_social_thumbnail_url_invalid(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['social_thumbnail_url' => 'invalid-url'])
        );
    }

    /* -------------------------------------------------
    | TAG VALIDATION (withValidator)
    |-------------------------------------------------*/

    public function test_validation_fails_when_tag_not_found(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['upload_tag_ids' => [999999]])
        );
    }

    public function test_validation_fails_when_tag_inactive(): void
    {
        $tag = UploadTag::factory()->create([
            'is_active' => false,
        ]);

        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['upload_tag_ids' => [$tag->id]])
        );
    }

    public function test_validation_passes_with_active_tags(): void
    {
        $tag1 = UploadTag::factory()->create(['is_active' => true]);
        $tag2 = UploadTag::factory()->create(['is_active' => true]);

        $this->validateCreate(
            $this->requestData(['upload_tag_ids' => [$tag1->id, $tag2->id]])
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

    public function test_validation_passes_when_updating_upload(): void
    {
        $this->validateUpdate(
            $this->requestData(['name' => 'Updated Upload'])
        );

        $this->assertTrue(true);
    }
}
