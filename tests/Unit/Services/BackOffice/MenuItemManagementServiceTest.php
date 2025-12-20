<?php
namespace Tests\Unit\Services\BackOffice;

use App\Http\Requests\MenuItemRequest;
use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\User;
use App\Services\BackOffice\MenuItemManagementService;
use Illuminate\Foundation\Testing\DatabaseMigrations;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Tests\TestCase;

class MenuItemManagementServiceTest extends TestCase
{
    use DatabaseMigrations;

    protected MenuItemManagementService $menuItemManagementService;
    protected Menu $menu;
    protected User $administrator;

    protected function setUp(): void
    {
        parent::setUp();

        Log::spy();

        $this->menuItemManagementService = app(MenuItemManagementService::class);

        $this->administrator = User::factory()->create([
            'name'             => 'Testcase Test Administrator',
            'email'            => 'testcase.admin@gmail.com',
            'is_administrator' => true,
            'is_default'       => false,
        ]);

        $this->actingAs($this->administrator);

        $this->menu = $this->createMenu();
    }

    /* -------------------------------------------------
    | TESTS
    |-------------------------------------------------*/

    public function test_creates_new_menu_item_instance(): void
    {
        $menuItem = $this->menuItemManagementService->new();

        $this->assertInstanceOf(MenuItem::class, $menuItem);
    }

    public function test_finds_menu_item_by_slug(): void
    {
        $menuItem = $this->createMenuItem([
            'menu_id' => $this->menu->id,
        ]);

        $found = $this->menuItemManagementService->findBySlug($this->menu, $menuItem->slug);

        $this->assertSame($menuItem->id, $found->id);
    }

    public function test_loads_menu_item_relations(): void
    {
        $menuItem = $this->createMenuItem([
            'menu_id' => $this->menu->id,
        ]);

        $loaded = $this->menuItemManagementService->loadRelations($menuItem);

        $this->assertTrue($loaded->relationLoaded('menu'));
        $this->assertTrue($loaded->relationLoaded('parent'));
        $this->assertTrue($loaded->relationLoaded('menuModel'));
        $this->assertTrue($loaded->relationLoaded('createdBy'));
        $this->assertTrue($loaded->relationLoaded('activities'));
    }

    public function test_searches_menu_items(): void
    {
        $this->createMenuItems(3, [
            'menu_id' => $this->menu->id,
        ]);

        $request = new Request(['per_page' => 10]);

        $result = $this->menuItemManagementService->search($this->menu, $request);

        $this->assertGreaterThanOrEqual(3, $result->total());
    }

    public function test_creates_menu_item_successfully(): void
    {
        $parent = $this->createParent();
        $request = MenuItemRequest::create('/', 'POST', [
            'name'       => 'Home',
            'is_custom'  => true,
            'url'        => '/',
            'has_parent' => true,
            "parent_id" => $parent?->id
        ]);

        $menuItem = new MenuItem();

        $result = $this->menuItemManagementService->save($request, $this->menu, $menuItem);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($menuItem->getTable(), [
            'name'    => 'Home',
            'menu_id' => $this->menu->id,
        ]);
    }

    public function test_updates_menu_item_successfully(): void
    {
        $parent = $this->createParent();
        $menuItem = $this->createMenuItem([
            'menu_id' => $this->menu->id,
            'name'    => 'Old Name',
        ]);

        $request = MenuItemRequest::create('/', 'POST', [
            'name'       => 'New Name',
            'is_custom'  => true,
            'url'        => '/new',
            'has_parent' => true,
            "parent_id" => $parent?->id
        ]);

        $result = $this->menuItemManagementService->save($request, $this->menu, $menuItem);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseHas($menuItem->getTable(), [
            'id'   => $menuItem->id,
            'name' => 'New Name',
        ]);
    }

    public function test_deletes_menu_item_successfully(): void
    {
        $menuItem = $this->createMenuItem([
            'menu_id' => $this->menu->id,
        ]);

        $result = $this->menuItemManagementService->delete($this->menu, $menuItem);

        $this->assertSame('success', $result['status']);

        $this->assertDatabaseMissing($menuItem->getTable(), [
            'id' => $menuItem->id,
        ]);
    }

    /* -------------------------------------------------
    | HELPERS
    |-------------------------------------------------*/

    private function createMenu(array $attributes = []): Menu
    {
        return Menu::factory()->create(
            array_merge($attributes, ['is_active' => true])
        );
    }

    private function createMenuItem(array $attributes = []): MenuItem
    {
        return MenuItem::factory()->create($attributes);
    }

    private function createParent(array $attributes = []): MenuItem
    {
        return $this->createMenuItem($attributes);
    }

    private function createMenuItems(int $count = 3, array $attributes = []): void
    {
        MenuItem::factory()->count($count)->create($attributes);
    }
}
