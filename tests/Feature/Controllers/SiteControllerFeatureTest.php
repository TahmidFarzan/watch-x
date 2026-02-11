<?php

namespace Tests\Feature\Controllers;

use App\Models\Theme;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\InteractsWithFeatureTestCase;
use Tests\TestCase;

class SiteControllerFeatureTest extends TestCase
{
    use RefreshDatabase, InteractsWithFeatureTestCase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAsAdmin();
    }

    /*
    |--------------------------------------------------------------------------
    | Site
    |--------------------------------------------------------------------------
    */

    public function test_theme()
    {
        $this->factoryCreateThemes();
        $this->getJson(route('site.theme'))
            ->assertOk();
    }

    public function test_nav_menus()
    {
        $this->factoryCreateThemes();
        $this->getJson(route('site.nav-menus'))
            ->assertOk();
    }

    public function test_nav_menu_tree()
    {
        $this->factoryCreateThemes();
        $this->getJson(route('site.nav-menu-tree'))
            ->assertOk();
    }


    private function factoryCreateThemes()
    {
        return Theme::factory()->create(["is_active" => true]);
    }
}
