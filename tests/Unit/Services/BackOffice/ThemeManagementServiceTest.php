<?php

namespace Tests\Unit\Services\BackOffice;

use App\Http\Requests\ThemeRequest;
use App\Models\Menu;
use App\Models\Theme;
use App\Models\User;
use App\Services\BackOffice\ThemeManagementService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class ThemeManagementServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected ThemeManagementService $themeManagementService;
    protected User $administrator;
    protected Menu $menu;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->themeManagementService = app(ThemeManagementService::class);

        $this->administrator = User::factory()->create([
            'name'             => 'Testcase Administrator',
            'email'            => 'menu.admin@test.com',
            'is_administrator' => true,
            'is_default'       => false,
        ]);

        $this->menu = $this->createMenu();

        $this->actingAs($this->administrator);
    }

    /* -------------------------------------------------
    | TESTS
    |-------------------------------------------------*/

    public function test_creates_new_theme_instance(): void
    {
        $theme = $this->themeManagementService->new();

        $this->assertInstanceOf(Theme::class, $theme);
    }

    public function test_finds_theme_by_slug(): void
    {
        $theme = $this->createTheme();

        $found = $this->themeManagementService->findBySlug($theme->slug);

        $this->assertSame($theme->id, $found->id);
    }

    public function test_loads_theme_relations(): void
    {
        $theme = $this->createTheme();

        $loaded = $this->themeManagementService->loadRelations($theme);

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

        $result = $this->themeManagementService->search($request);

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

        $result = $this->themeManagementService->save($request, $theme);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($theme->getTable(), [
            'name'          => 'Test Theme',
            'created_by_id' => $this->administrator->id,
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

        $result = $this->themeManagementService->save($request, $theme);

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

        $result = $this->themeManagementService->active($theme2);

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

        $result = $this->themeManagementService->inactive($theme);

        $this->assertSame('error', $result['status']);
    }

    public function test_inactivates_theme_successfully(): void
    {
        $this->createTheme(['is_active' => true]);

        $theme = $this->createTheme(['is_active' => true]);

        $result = $this->themeManagementService->inactive($theme);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($theme->getTable(), [
            'id'        => $theme->id,
            'is_active' => false,
        ]);
    }

    public function test_cannot_delete_active_theme(): void
    {
        $theme = $this->createTheme(['is_active' => true]);

        $result = $this->themeManagementService->delete($theme);

        $this->assertSame('error', $result['status']);
    }

    public function test_deletes_inactive_theme_successfully(): void
    {
        $theme = $this->createTheme(['is_active' => false]);

        $result = $this->themeManagementService->delete($theme);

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
