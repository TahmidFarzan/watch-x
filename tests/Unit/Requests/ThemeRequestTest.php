<?php

namespace Tests\Unit\Requests;

use App\Http\Requests\ThemeRequest;
use App\Models\Menu;
use App\Models\Theme;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Routing\Route as IlluminateRoute;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class ThemeRequestTest extends TestCase
{
    use DatabaseMigrations;

    protected User $administrator;
    protected Theme $theme;
    protected Menu $topbarMenu;
    protected Menu $headerMenu;
    protected Menu $footerMenu;

    protected function setUp(): void
    {
        parent::setUp();

        $this->administrator = User::factory()->create([
            'is_administrator' => true,
        ]);

        $this->actingAs($this->administrator);

        $this->topbarMenu = Menu::factory()->create();
        $this->headerMenu = Menu::factory()->create();
        $this->footerMenu = Menu::factory()->create();

        $this->theme = Theme::factory()->create([
            'topbar_menu_id' => $this->topbarMenu->id,
            'header_menu_id' => $this->headerMenu->id,
            'footer_menu_id' => $this->footerMenu->id,
        ]);
    }

    /* -------------------------------------------------
    | REQUEST DATA BUILDER
    |-------------------------------------------------*/

    protected function requestData(array $override = []): array
    {
        return array_merge([
            'name'            => 'Main Theme',
            'topbar_menu_id'  => $this->topbarMenu->id,
            'header_menu_id'  => $this->headerMenu->id,
            'footer_menu_id'  => $this->footerMenu->id,
        ], $override);
    }

    /* -------------------------------------------------
    | REQUEST RUNNERS
    |-------------------------------------------------*/

    protected function validateCreate(array $data): void
    {
        $routeName = 'back-office.themes.save';
        $params = [];

        $request = ThemeRequest::create(
            route($routeName),
            'POST',
            $data
        );

        $this->runRequest($request, $routeName, $params);
    }

    protected function validateUpdate(array $data): void
    {
        $routeName = 'back-office.themes.update';
        $params = [
            'slug' => $this->theme->slug,
        ];

        $request = ThemeRequest::create(
            route($routeName, $params),
            'PATCH',
            $data
        );

        $this->runRequest($request, $routeName, $params);
    }

    protected function runRequest(ThemeRequest $request, string $routeName, array $params): void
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
    | MENU REQUIRED
    |-------------------------------------------------*/

    public function test_validation_fails_when_topbar_menu_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['topbar_menu_id' => null])
        );
    }

    public function test_validation_fails_when_header_menu_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['header_menu_id' => null])
        );
    }

    public function test_validation_fails_when_footer_menu_missing(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['footer_menu_id' => null])
        );
    }

    /* -------------------------------------------------
    | MENU EXISTS (withValidator)
    |-------------------------------------------------*/

    public function test_validation_fails_when_topbar_menu_not_found(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['topbar_menu_id' => 999999])
        );
    }

    public function test_validation_fails_when_header_menu_not_found(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['header_menu_id' => 999999])
        );
    }

    public function test_validation_fails_when_footer_menu_not_found(): void
    {
        $this->expectException(ValidationException::class);

        $this->validateCreate(
            $this->requestData(['footer_menu_id' => 999999])
        );
    }

    /* -------------------------------------------------
    | UPDATE
    |-------------------------------------------------*/

    public function test_validation_passes_when_updating_theme(): void
    {
        $this->validateUpdate(
            $this->requestData([
                'name' => 'Updated Theme Name',
            ])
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
