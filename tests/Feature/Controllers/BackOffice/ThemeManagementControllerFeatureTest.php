<?php

namespace Tests\Feature\Controllers\BackOffice;

use App\Models\Theme;
use App\Models\Menu;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\InteractsWithFeatureTestCase;
use Tests\TestCase;

class ThemeManagementControllerFeatureTest extends TestCase
{
    use RefreshDatabase, InteractsWithFeatureTestCase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAsAdmin();
    }

    /*
    |--------------------------------------------------------------------------
    | Themes
    |--------------------------------------------------------------------------
    */

    public function test_theme_management_actions()
    {
        $theme = $this->factoryCreateThemes(1)->first();

        // index
        $this->get(route('back-office.themes.index'))
            ->assertOk()
            ->assertInertia(fn ($page) =>
                $page->component('back-office/themes/Index')
            );

        // create
        $this->get(route('back-office.themes.create'))
            ->assertOk()
            ->assertInertia(fn ($page) =>
                $page->component('back-office/themes/Create')
            );

        // details
        $this->get(route('back-office.themes.details', ['slug' => $theme->slug]))
            ->assertOk()
            ->assertInertia(fn ($page) =>
                $page->component('back-office/themes/Details')
            );

        // edit
        $this->get(route('back-office.themes.edit', ['slug' => $theme->slug]))
            ->assertOk()
            ->assertInertia(fn ($page) =>
                $page->component('back-office/themes/Create')
            );

        // save
        $this->post(
            route('back-office.themes.save'),
            $this->themePayload()
        )->assertRedirect(route('back-office.themes.index'));

        $createdTheme = Theme::where('name', 'Feature Theme')->first();

        // update
        $this->patch(
            route('back-office.themes.update', ['slug' => $createdTheme->slug]),
            $this->themePayload(['name' => 'Updated Theme'])
        )->assertRedirect(route('back-office.themes.index'));

        // active
        $this->patch(route('back-office.themes.active', ['slug' => $createdTheme->slug]))
            ->assertRedirect(route('back-office.themes.index'));

        // inactive
        $this->patch(route('back-office.themes.inactive', ['slug' => $createdTheme->slug]))
            ->assertRedirect(route('back-office.themes.index'));
    }

    /*
    |--------------------------------------------------------------------------
    | Factory Helpers
    |--------------------------------------------------------------------------
    */

    private function factoryCreateMenus(int $count = 5)
    {
        return Menu::factory(['is_active' => true])->count($count)->create();
    }

    private function factoryCreateThemes(int $count = 5)
    {
        if (Menu::where('is_active', true)->count() < 3) {
            $this->factoryCreateMenus(5);
        }

        $menus = Menu::where('is_active', true)->take(3)->get();

        return Theme::factory()
            ->count($count)
            ->create([
                'topbar_menu_id' => $menus[0]->id,
                'header_menu_id' => $menus[1]->id,
                'footer_menu_id' => $menus[2]->id,
            ]);
    }

    /*
    |--------------------------------------------------------------------------
    | Payload Builder (ThemeRequest-Correct)
    |--------------------------------------------------------------------------
    */

    private function themePayload(array $override = []): array
    {
        if (Menu::where('is_active', true)->count() < 3) {
            $this->factoryCreateMenus(5);
        }

        $menus = Menu::where('is_active', true)->take(3)->get();

        return array_merge([
            'name'           => 'Feature Theme',
            'topbar_menu_id' => $menus[0]->id,
            'header_menu_id' => $menus[1]->id,
            'footer_menu_id' => $menus[2]->id,
        ], $override);
    }
}
