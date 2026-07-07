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
        $this->getJson(route('site.themes'))
            ->assertOk();
    }


    public function test_topbar_tree()
    {
        $this->factoryCreateThemes();
        $this->getJson(route('site.topbar-menu-items'))
            ->assertOk();
    }


    private function factoryCreateThemes()
    {
        return Theme::factory()->create(["is_active" => true]);
    }
}
