<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\MenuItemRequest;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\UploadCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Routing\Route as IlluminateRoute;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class MenuItemRequestTest extends TestCase
{
    use DatabaseMigrations;

    protected Menu $menu;
    protected MenuItem $menuItem;
    protected User $administrator;

    protected function setUp(): void
    {
        parent::setUp();

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);

        $this->menu = Menu::factory()->create();

        $this->menuItem = MenuItem::factory()->create([
            'menu_id' => $this->menu->id,
        ]);
    }

    /* -------------------------------------------------
    | REQUEST DATA BUILDERS
    |-------------------------------------------------*/

    protected function requestData(array $override = []): array
    {
        return array_merge([
            'name'               => 'Menu Item',
            'has_parent'         => false,
            'parent_id'          => null,
            'is_custom'          => true,
            'url'                => 'https://www.google.com/',
            'menu_model'         => null,
            'upload_category_id' => null,
            'position'           => null,
        ], $override);
    }

    protected function uploadCategoryData(UploadCategory $category, array $override = []): array
    {
        return $this->requestData(array_merge([
            'is_custom'          => false,
            'menu_model'         => 'UploadCategory',
            'upload_category_id' => $category->id,
        ], $override));
    }

    protected function parentData(MenuItem $parent, array $override = []): array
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
        $routeName = 'back-office.menus.menu-items.save';
        $params = [
            'menuSlug' => $this->menu->slug,
        ];

        $request = MenuItemRequest::create(
            route($routeName, $params),
            'POST',
            $data
        );

        $this->runRequest($request, $routeName, $params);
    }

    protected function validateUpdate(array $data): void
    {
        $routeName = 'back-office.menus.menu-items.update';
        $params = [
            'menuSlug' => $this->menu->slug,
            'slug'     => $this->menuItem->slug,
        ];

        $request = MenuItemRequest::create(
            route($routeName, $params),
            'PATCH',
            $data
        );

        $this->runRequest($request, $routeName, $params);
    }

    protected function runRequest(MenuItemRequest $request, string $routeName, array $params): void
    {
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

    public function test_validation_fails_when_position_is_not_numeric(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['position' => 'abc'])
        );
    }

    /* -------------------------------------------------
    | CUSTOM URL
    |-------------------------------------------------*/

    public function test_validation_fails_when_custom_url_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData([
                'is_custom' => true,
                'url'       => null,
            ])
        );
    }

    public function test_validation_passes_with_valid_custom_url(): void
    {
        $this->validateCreate($this->requestData());

        $this->assertTrue(true);
    }

    /* -------------------------------------------------
    | MENU MODEL
    |-------------------------------------------------*/

    public function test_validation_fails_when_upload_category_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData([
                'is_custom'  => false,
                'menu_model' => 'UploadCategory',
            ])
        );
    }

    public function test_validation_passes_with_valid_upload_category(): void
    {
        $category = UploadCategory::factory()->create();

        $this->validateCreate(
            $this->uploadCategoryData($category)
        );

        $this->assertTrue(true);
    }

    /* -------------------------------------------------
    | PARENT
    |-------------------------------------------------*/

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

    public function test_validation_passes_with_existing_parent(): void
    {
        $parent = MenuItem::factory()->create([
            'menu_id' => $this->menu->id,
        ]);

        $this->validateCreate(
            $this->parentData($parent)
        );

        $this->assertTrue(true);
    }

    /* -------------------------------------------------
    | UNIQUE CONSTRAINTS
    |-------------------------------------------------*/

    public function test_validation_fails_when_name_duplicate_on_create(): void
    {
        MenuItem::factory()->create([
            'menu_id' => $this->menu->id,
            'name'    => 'Duplicate',
        ]);

        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['name' => 'Duplicate'])
        );
    }

    public function test_validation_fails_when_position_duplicate_on_create(): void
    {
        MenuItem::factory()->create([
            'menu_id'  => $this->menu->id,
            'position' => 1,
        ]);

        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['position' => 1])
        );
    }

    public function test_validation_passes_when_updating_same_item_with_same_name(): void
    {
        $this->validateUpdate(
            $this->requestData([
                'name' => $this->menuItem->name,
            ])
        );

        $this->assertTrue(true);
    }
}
