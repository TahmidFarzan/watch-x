<?php

namespace Tests\Unit\Services;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\Theme;
use App\Models\User;
use App\Services\SiteService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class SiteServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected SiteService $siteService;
    protected User $administrator;
    protected Menu $menu;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->siteService = app(SiteService::class);

        $this->administrator = User::factory()->create([
            'name'             => 'Testcase Administrator',
            'email'            => 'site.admin@test.com',
            'is_administrator' => true,
            'is_default'       => false,
        ]);

        $this->actingAs($this->administrator);

        $this->menu = Menu::factory()->create([
            'is_active' => true,
        ]);
    }

    /* -------------------------------------------------
    | TESTS
    |-------------------------------------------------*/

    public function test_gets_active_theme(): void
    {
        $theme = Theme::factory()->create([
            'is_active' => true,
        ]);

        $found = $this->siteService->getActiveTheme();

        $this->assertSame($theme->id, $found->id);
    }

    public function test_loads_theme_relations(): void
    {
        $theme = Theme::factory()->create([
            'is_active' => true,
        ]);

        $loaded = $this->siteService->loadThemeRelations($theme);

        $this->assertTrue($loaded->relationLoaded('createdBy'));
        $this->assertTrue($loaded->relationLoaded('topbarMenu'));
        $this->assertTrue($loaded->relationLoaded('headerMenu'));
        $this->assertTrue($loaded->relationLoaded('footerMenu'));
        $this->assertTrue($loaded->relationLoaded('activities'));
    }

    public function test_gets_nav_menu_items(): void
    {
        MenuItem::factory()->count(3)->create([
            'menu_id' => $this->menu->id,
        ]);

        $request = new Request([
            'menu_id' => $this->menu->id,
        ]);

        $result = $this->siteService->getNavMenuItems($request);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('items', $result);
        $this->assertGreaterThanOrEqual(1, $result['total']);
    }

    public function test_gets_nav_menu_tree(): void
    {
        $parent = MenuItem::factory()->create([
            'menu_id' => $this->menu->id,
            'parent_id' => null,
        ]);

        MenuItem::factory()->create([
            'menu_id' => $this->menu->id,
            'parent_id' => $parent->id,
        ]);

        $request = new Request([
            'menu_id' => $this->menu->id,
        ]);

        $result = $this->siteService->getNavMenuTree($request);

        $this->assertIsArray($result);
        $this->assertArrayHasKey('items', $result);
        $this->assertGreaterThanOrEqual(1, $result['total']);
    }
}
