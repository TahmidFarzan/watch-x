<?php
namespace Tests\Unit\Requests;

use App\Http\Requests\UploadCategoryRequest;
use App\Models\UploadCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Routing\Route as IlluminateRoute;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class UploadCategoryRequestTest extends TestCase
{
    use DatabaseMigrations;

    protected User $administrator;
    protected UploadCategory $uploadCategory;

    protected function setUp(): void
    {
        parent::setUp();

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);

        $this->uploadCategory = UploadCategory::factory()->create();
    }

    /* -------------------------------------------------
    | REQUEST DATA BUILDERS
    |-------------------------------------------------*/

    protected function requestData(array $override = []): array
    {
        return array_merge([
            'name'          => 'Main Category',
            'brief'         => null,
            'description'   => null,
            'has_parent'    => false,
            'parent_id'     => null,
            'thumbnail_url' => null,
            'seo_title'     => null,
            'seo_brief'     => null,
            'seo_keywords'  => null,
        ], $override);
    }

    protected function parentData(UploadCategory $parent, array $override = []): array
    {
        return $this->requestData(array_merge([
            'has_parent' => true,
            'parent_id'  => $parent->id,
        ], $override));
    }

    /* -------------------------------------------------
    | REQUEST RUNNERS
    |-------------------------------------------------*/

    protected function validateCreate(array $data): void
    {
        $routeName = 'back-office.upload-manager.categories.save';
        $params    = [];

        $request = UploadCategoryRequest::create(
            route($routeName),
            'POST',
            $data
        );

        $this->runRequest($request, $routeName, $params);
    }

    protected function validateUpdate(array $data): void
    {
        $routeName = 'back-office.upload-manager.categories.update';
        $params    = [
            'slug' => $this->uploadCategory->slug,
        ];

        $request = UploadCategoryRequest::create(
            route($routeName, $params),
            'PATCH',
            $data
        );

        $this->runRequest($request, $routeName, $params);
    }

    protected function runRequest(
        UploadCategoryRequest $request,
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

        $request->setRouteResolver(fn(): IlluminateRoute => $boundRoute);
        $request->setContainer(app());
        $request->setRedirector(app('redirect'));
        $request->setUserResolver(fn() => $this->administrator);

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
    | THUMBNAIL URL
    |-------------------------------------------------*/

    public function test_validation_fails_when_thumbnail_url_invalid(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['thumbnail_url' => 'not-a-url'])
        );
    }

    /* -------------------------------------------------
    | PARENT LOGIC
    |-------------------------------------------------*/

    public function test_validation_fails_when_parent_required_but_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData([
                'has_parent' => true,
                'parent_id'  => null,
            ])
        );
    }

    public function test_validation_fails_when_parent_not_found(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData([
                'has_parent' => true,
                'parent_id'  => 999999,
            ])
        );
    }

    public function test_validation_fails_when_parent_is_self_on_update(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateUpdate(
            $this->parentData($this->uploadCategory)
        );
    }

    public function test_validation_passes_with_valid_parent(): void
    {
        $parent = UploadCategory::factory()->create();

        $this->validateCreate(
            $this->parentData($parent)
        );

        $this->assertTrue(true);
    }

    /* -------------------------------------------------
    | UNIQUE NAME
    |-------------------------------------------------*/

    public function test_validation_fails_when_name_duplicate_on_create(): void
    {
        UploadCategory::factory()->create([
            'name'       => 'Duplicate Category',
            'parent_id'  => null,
            "is_active"  => true,
        ]);

        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['name' => 'Duplicate Category'])
        );
    }

    public function test_validation_fails_when_name_duplicate_with_same_parent(): void
    {
        $parent = UploadCategory::factory()->create();

        UploadCategory::factory()->create([
            'name'      => 'Child',
            'parent_id' => $parent->id,
        ]);

        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->parentData($parent, ['name' => 'Child'])
        );
    }

    public function test_validation_passes_when_updating_same_category_with_same_name(): void
    {
        $this->validateUpdate(
            $this->requestData(['name' => $this->uploadCategory->name])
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
