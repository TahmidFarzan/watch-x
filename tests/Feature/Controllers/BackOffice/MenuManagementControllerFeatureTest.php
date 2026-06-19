<?php
namespace Tests\Feature\Controllers\BackOffice;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\UploadCategory;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\Concerns\InteractsWithFeatureTestCase;
use Tests\TestCase;

class MenuManagementControllerFeatureTest extends TestCase
{
    use RefreshDatabase, InteractsWithFeatureTestCase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->actingAsAdmin();
    }

    /*
    |--------------------------------------------------------------------------
    | Menus
    |--------------------------------------------------------------------------
    */

    public function test_menu_management_actions()
    {
        $menu = $this->factoryCreateMenus(1)->first();

        $this->get(route('back-office.menus.index'))->assertOk();
        $this->get(route('back-office.menus.create'))->assertOk();
        $this->get(route('back-office.menus.details', ['slug' => $menu->slug]))->assertOk();
        $this->get(route('back-office.menus.edit', ['slug' => $menu->slug]))->assertOk();

        $this->post(
            route('back-office.menus.save'),
            $this->menuPayload()
        )->assertRedirect(route('back-office.menus.index'));

        $menu = Menu::where('name', 'Feature Menu')->first();

        $this->patch(
            route('back-office.menus.update', ['slug' => $menu->slug]),
            $this->menuPayload(['name' => 'Updated Menu'])
        )->assertRedirect(route('back-office.menus.index'));

        $this->patch(route('back-office.menus.active', ['slug' => $menu->slug]))
            ->assertRedirect(route('back-office.menus.index'));

        $this->patch(route('back-office.menus.inactive', ['slug' => $menu->slug]))
            ->assertRedirect(route('back-office.menus.index'));

        $this->delete(route('back-office.menus.delete', ['slug' => $menu->slug]))
            ->assertRedirect(route('back-office.menus.index'));
    }

    /*
    |--------------------------------------------------------------------------
    | Menu Items (Nested)
    |--------------------------------------------------------------------------
    */

    public function test_menu_item_management_actions()
    {
        $menu     = $this->factoryCreateMenus(1)->first();
        $menuItem = $this->factoryCreateMenuItems($menu, 1)->first();

        $this->get(route(
            'back-office.menus.menu-items.index',
            ['menuSlug' => $menu->slug]
        ))->assertOk();

        $this->get(route(
            'back-office.menus.menu-items.create',
            ['menuSlug' => $menu->slug]
        ))->assertOk();

        $this->get(route(
            'back-office.menus.menu-items.details',
            ['menuSlug' => $menu->slug, 'slug' => $menuItem->slug]
        ))->assertOk();

        $this->get(route(
            'back-office.menus.menu-items.edit',
            ['menuSlug' => $menu->slug, 'slug' => $menuItem->slug]
        ))->assertOk();

        $this->post(
            route('back-office.menus.menu-items.save', ['menuSlug' => $menu->slug]),
            $this->menuItemPayload()
        )->assertRedirect(route('back-office.menus.menu-items.index', ['menuSlug' => $menu->slug]));

        $this->patch(
            route('back-office.menus.menu-items.update', [
                'menuSlug' => $menu->slug,
                'slug'     => $menuItem->slug,
            ]),
            $this->menuItemPayload(['name' => 'Updated Menu Item'])
        )->assertRedirect(route('back-office.menus.menu-items.index', ['menuSlug' => $menu->slug]));

        $this->delete(route(
            'back-office.menus.menu-items.delete',
            ['menuSlug' => $menu->slug, 'slug' => $menuItem->slug]
        ))->assertRedirect(route('back-office.menus.menu-items.index', ['menuSlug' => $menu->slug]));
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

    private function factoryCreateMenuItems(Menu $menu, int $count = 5)
    {
        return MenuItem::factory()
            ->count($count)
            ->for($menu)
            ->create();
    }

    private function factoryCreateUploadCategories(int $count = 5)
    {
        return UploadCategory::factory(['is_active' => true])->count($count)->create();
    }

    /*
    |--------------------------------------------------------------------------
    | Payload Builders (Request-Correct)
    |--------------------------------------------------------------------------
    */

    private function menuPayload(array $override = []): array
    {
        return array_merge([
            'name' => 'Feature Menu',
        ], $override);
    }

    private function menuItemPayload(array $override = []): array
    {
        if (UploadCategory::where('is_active', true)->count() === 0) {
            $this->factoryCreateUploadCategories();
        }

        $updateCategory = UploadCategory::where('is_active', true)->first();

        return array_merge([
            'name'               => 'Feature Menu Item',
            'position'           => null,

            'is_custom'          => false,
            'menu_model'         => 'UploadCategory',
            'upload_category_id' => $updateCategory->id,

            'has_parent'         => false,
            'parent_id'          => null,

            'url'                => null,
        ], $override);
    }
}
