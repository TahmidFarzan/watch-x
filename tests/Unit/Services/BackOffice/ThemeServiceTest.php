<?php

namespace Tests\Unit\Services\BackOffice;

use App\Http\Requests\ThemeRequest;
use App\Models\Menu;
use App\Models\Theme;
use App\Services\BackOffice\ThemeService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;
use Tests\Unit\Concerns\InteractsWithUnitTestCase;

class ThemeServiceTest extends TestCase
{
    use DatabaseMigrations, InteractsWithUnitTestCase;

    protected ThemeService $themeService;
    protected Menu $menu;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();
        $this->actingAsAdmin();

        $this->themeService = app(ThemeService::class);

        $this->menu = $this->createMenu();
    }

    /* -------------------------------------------------
    | TESTS
    |-------------------------------------------------*/

    public function test_creates_new_theme_instance(): void
    {
        $theme = $this->themeService->new();

        $this->assertInstanceOf(Theme::class, $theme);
    }

    public function test_finds_theme_by_slug(): void
    {
        $theme = $this->createTheme();

        $found = $this->themeService->findBySlug($theme->slug);

        $this->assertSame($theme->id, $found->id);
    }

    public function test_loads_theme_relations(): void
    {
        $theme = $this->createTheme();

        $loaded = $this->themeService->loadRelations($theme);

        $this->assertTrue($loaded->relationLoaded('createdBy'));
        $this->assertTrue($loaded->relationLoaded('topbarMenu'));
        $this->assertTrue($loaded->relationLoaded('headerMenu'));
        $this->assertTrue($loaded->relationLoaded('footerMenu'));
        $this->assertTrue($loaded->relationLoaded('activities'));
    }

    public function test_search_themes(): void
    {
        $this->createThemes(3);

        $request = new Request(['per_page' => 10]);

        $result = $this->themeService->search($request);

        $this->assertGreaterThanOrEqual(3, $result->total());
    }

    public function test_creates_theme_successfully(): void
    {
        $request = ThemeRequest::create('/', 'POST', [
            'topbar_menu_id' => $this->menu->id,
            'header_menu_id' => $this->menu->id,
            'footer_menu_id' => $this->menu->id,
            'name'           => 'Test Theme',
            'is_active'      => true,
        ]);

        $theme = new Theme();

        $result = $this->themeService->save($request, $theme);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($theme->getTable(), [
            'name'          => 'Test Theme',
        ]);
    }

    public function test_updates_theme_successfully(): void
    {
        $theme = $this->createTheme([
            'name' => 'Old Theme',
        ]);

        $request = ThemeRequest::create('/', 'POST', [
            'name'           => 'Updated Theme',
            'topbar_menu_id' => $this->menu->id,
            'header_menu_id' => $this->menu->id,
            'footer_menu_id' => $this->menu->id,
            'is_active'      => false,
        ]);

        $result = $this->themeService->save($request, $theme);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($theme->getTable(), [
            'id'   => $theme->id,
            'name' => 'Updated Theme',
        ]);
    }

    public function test_activates_theme_and_deactivates_others(): void
    {
        $theme1 = $this->createTheme(['is_active' => true]);
        $theme2 = $this->createTheme(['is_active' => false]);

        $result = $this->themeService->active($theme2);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($theme2->getTable(), [
            'id'        => $theme2->id,
            'is_active' => true,
        ]);

        $this->assertDatabaseHas($theme1->getTable(), [
            'id'        => $theme1->id,
            'is_active' => false,
        ]);
    }

    public function test_cannot_inactivate_last_active_theme(): void
    {
        $theme = $this->createTheme(['is_active' => true]);

        $result = $this->themeService->inactive($theme);

        $this->assertSame('error', $result['status']);
    }

    public function test_inactivates_theme_successfully(): void
    {
        $this->createTheme(['is_active' => true]);

        $theme = $this->createTheme(['is_active' => true]);

        $result = $this->themeService->inactive($theme);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($theme->getTable(), [
            'id'        => $theme->id,
            'is_active' => false,
        ]);
    }

    public function test_cannot_delete_active_theme(): void
    {
        $theme = $this->createTheme(['is_active' => true]);

        $result = $this->themeService->delete($theme);

        $this->assertSame('error', $result['status']);
    }

    public function test_deletes_inactive_theme_successfully(): void
    {
        $theme = $this->createTheme(['is_active' => false]);

        $result = $this->themeService->delete($theme);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseMissing($theme->getTable(), [
            'id' => $theme->id,
        ]);
    }

    /* -------------------------------------------------
    | HELPERS
    |-------------------------------------------------*/

    private function createMenu(array $attributes = []): Menu
    {
        return Menu::factory()->create(
            array_merge(['is_active' => true], $attributes)
        );
    }

    private function createTheme(array $attributes = []): Theme
    {
        return Theme::factory()->create(
            array_merge([
                'topbar_menu_id' => $this->menu->id,
                'header_menu_id' => $this->menu->id,
                'footer_menu_id' => $this->menu->id,
            ], $attributes)
        );
    }

    private function createThemes(int $count = 3, array $attributes = []): void
    {
        Theme::factory()
            ->count($count)
            ->create(
                array_merge([
                    'topbar_menu_id' => $this->menu->id,
                    'header_menu_id' => $this->menu->id,
                    'footer_menu_id' => $this->menu->id,
                ], $attributes)
            );
    }
}
