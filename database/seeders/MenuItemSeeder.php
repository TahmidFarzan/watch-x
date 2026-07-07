<?php
namespace Database\Seeders;

use app\Helpers\MenuHelper;
use App\Helpers\PageHelper;
use App\Models\Menu;
use App\Models\MenuType;
use App\Models\MenuItem;
use App\Models\Page;
use App\Models\UploadCategory;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuItemSeeder extends Seeder
{
    public function run(): void
    {
        if (config("database.default") === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
            MenuItem::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='menu_items'");
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        if (config("database.default") === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            MenuItem::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        }

        if (in_array(config("database.default"), ['pgsql', 'sqlsrv'])) {
            MenuItem::truncate();
        }



        // Topbar menu
        //
        $topbarMenu  = Menu::whereRelation('menuType', 'name', MenuHelper::MENU_TYPE_TOPBAR)->first() ?? null;
        $topbarPages = Page::whereIn("default_use_as", [PageHelper::DAFAULT_USE_AS_SEARCH])->where("is_default", true)->where("is_published", true)->get();

        foreach ($topbarPages as $page) {
            $this->createPageMenuItem($page, $topbarMenu, null);
        }

        // Header menu
        $headerMenu  = Menu::whereRelation('menuType', 'name', MenuHelper::MENU_TYPE_HEADER)->first() ?? null;
        $uploadCategories = UploadCategory::orderBy("id", "desc")->whereNull("parent_id")->get();
        $headerPages = Page::whereIn("default_use_as", [PageHelper::DAFAULT_USE_AS_LATEST])->where("is_default", true)->where("is_published", true)->get();

        foreach ($headerPages as $page) {
            $this->createPageMenuItem($page, $headerMenu, null);
        }

        foreach ($uploadCategories as $uploadCategory) {
            $this->createUploadCategoryMenuItem($uploadCategory, $headerMenu, null, );
        }

        // Footer menu
        $footerMenu  = Menu::whereRelation('menuType', 'name', MenuHelper::MENU_TYPE_FOOTER)->first() ?? null;
        $footerPages = Page::where("is_default", false)->where("is_published", true)->get();

        foreach ($footerPages as $page) {
            $this->createPageMenuItem($page, $footerMenu, null);
        }
    }

    protected function createUploadCategoryMenuItem(UploadCategory $uploadCategory, Menu $menu, ?MenuItem $parentMenuItem): void
    {
        $user     = User::where("id", 1)->first() ?? null;
        $position = MenuItem::where('menu_id', $menu->id)->max('position') + 1;

        $menuItem = MenuItem::factory()->state([
            "menu_id"         => $menu?->id ?? "1",
            'name'            => $uploadCategory->name,
            'position'        => $position,
            'is_custom'       => false,
            'url'             => null,
            'parent_id'       => $parentMenuItem?->id ?? null,
            "model_type" => $uploadCategory->getMorphClass(),
            "model_id"   => $uploadCategory->id,

            "created_by_id"   => $user?->id ?? "1",
        ])->create();

        foreach ($uploadCategory->children as $perSubUploadCategory) {
            $this->createUploadCategoryMenuItem($perSubUploadCategory, $menu, $menuItem);
        }
    }

    protected function createPageMenuItem(Page $page, Menu $menu, ?MenuItem $parentMenuItem): void
    {
        $user     = User::where("id", 1)->first() ?? null;
        $position = MenuItem::where('menu_id', $menu->id)->max('position') + 1;

        $menuItem = MenuItem::factory()->state([
            "menu_id"         => $menu?->id ?? "1",
            'name'            => $page->title,
            'position'        => $position,
            'is_custom'       => false,
            'url'             => null,
            'parent_id'       => $parentMenuItem?->id ?? null,
            "model_type" => $page->getMorphClass(),
            "model_id"   => $page->id,

            "created_by_id"   => $user?->id ?? "1",
        ])->create();

        foreach ($page->children as $perSubPage) {
            $this->createPageMenuItem($perSubPage, $menu, $menuItem);
        }
    }

    protected function createCustomMenuItem(Menu $menu, $menuItem): void
    {
        $user     = User::where("id", 1)->first() ?? null;
        $position = MenuItem::where('menu_id', $menu->id)->max('position') + 1;

        MenuItem::factory()->state([
            "menu_id"         => $menu?->id ?? "1",
            'name'            => $menuItem["name"],
            'position'        => $position,
            'is_custom'       => $menuItem["is_custom"],
            'url'             => $menuItem["url"],
            'parent_id'       => $menuItem["parent_id"],
            "model_type" => $menuItem["model_type"],
            "model_id"   => $menuItem["model_id"],

            "created_by_id"   => $user?->id ?? "1",

        ])->create();
    }
}
