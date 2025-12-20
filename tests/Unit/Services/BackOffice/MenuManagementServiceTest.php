<?php

namespace Tests\Unit\Services\BackOffice;

use App\Http\Requests\MenuRequest;
use App\Models\Menu;
use App\Models\User;
use App\Services\BackOffice\MenuManagementService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class MenuManagementServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected MenuManagementService $menuManagementService;
    protected User $administrator;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->menuManagementService = app(MenuManagementService::class);

        $this->administrator = User::factory()->create([
            'name'             => 'Testcase Administrator',
            'email'            => 'menu.admin@test.com',
            'is_administrator' => true,
            'is_default'       => false,
        ]);

        $this->actingAs($this->administrator);
    }

    /* -------------------------------------------------
    | TESTS
    |-------------------------------------------------*/

    public function test_creates_new_menu_instance(): void
    {
        $menu = $this->menuManagementService->new();

        $this->assertInstanceOf(Menu::class, $menu);
    }

    public function test_finds_menu_by_slug(): void
    {
        $menu = $this->createMenu();

        $found = $this->menuManagementService->findBySlug($menu->slug);

        $this->assertSame($menu->id, $found->id);
    }

    public function test_loads_menu_relations(): void
    {
        $menu = $this->createMenu();

        $loaded = $this->menuManagementService->loadRelations($menu);

        $this->assertTrue($loaded->relationLoaded('createdBy'));
        $this->assertTrue($loaded->relationLoaded('menuItems'));
        $this->assertTrue($loaded->relationLoaded('activities'));
    }

    public function test_searches_menus(): void
    {
        $this->createMenus(3, [
            'is_active' => true,
        ]);

        $request = new Request([
            'per_page' => 10,
            'status'   => 'active',
        ]);

        $result = $this->menuManagementService->search($request);

        $this->assertGreaterThanOrEqual(3, $result->total());
    }

    public function test_creates_menu_successfully(): void
    {
        $request = MenuRequest::create('/', 'POST', [
            'name'      => 'Main Menu',
            'is_topbar' => true,
            'is_header' => true,
            'is_footer' => false,
            'is_active' => true,
        ]);

        $menu = new Menu();

        $result = $this->menuManagementService->save($request, $menu);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($menu->getTable(), [
            'name' => 'Main Menu',
        ]);
    }

    public function test_updates_menu_successfully(): void
    {
        $menu = $this->createMenu([
            'name' => 'Old Menu',
        ]);

        $request = MenuRequest::create('/', 'POST', [
            'name'      => 'Updated Menu',
            'is_topbar' => false,
            'is_header' => true,
            'is_footer' => true,
            'is_active' => true,
        ]);

        $result = $this->menuManagementService->save($request, $menu);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($menu->getTable(), [
            'id'   => $menu->id,
            'name' => 'Updated Menu',
        ]);
    }

    public function test_activates_menu(): void
    {
        $menu = $this->createMenu([
            'is_active' => false,
        ]);

        $result = $this->menuManagementService->active($menu);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($menu->getTable(), [
            'id'        => $menu->id,
            'is_active' => true,
        ]);
    }

    public function test_deactivates_menu(): void
    {
        $menu = $this->createMenu([
            'is_active' => true,
        ]);

        $result = $this->menuManagementService->inactive($menu);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($menu->getTable(), [
            'id'        => $menu->id,
            'is_active' => false,
        ]);
    }

    public function test_deletes_menu_successfully(): void
    {
        $menu = $this->createMenu();

        $result = $this->menuManagementService->delete($menu);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseMissing($menu->getTable(), [
            'id' => $menu->id,
        ]);
    }

    /* -------------------------------------------------
    | HELPERS
    |-------------------------------------------------*/

    private function createMenu(array $attributes = []): Menu
    {
        return Menu::factory()->create($attributes);
    }

    private function createMenus(int $count = 3, array $attributes = []): void
    {
        Menu::factory()->count($count)->create($attributes);
    }
}
