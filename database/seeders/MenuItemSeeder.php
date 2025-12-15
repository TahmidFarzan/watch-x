<?php
namespace Database\Seeders;

use App\Models\Menu;
use App\Models\MenuItem;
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

        $headerMenu = Menu::where("is_header", true)->first() ?? null;
        $topbarMenu = Menu::where("is_topbar", true)->first() ?? null;
        $footerMenu = Menu::where("is_footer", true)->first() ?? null;
        $user       = User::where("id", 1)->first() ?? null;

        $headerMenuItems = [
            ["name" => "Home", "parent_id" => null, "is_custom" => true, "url" => route("home"), "menu_model_type" => null, "menu_model_id" => null, "position" => null, "is_only_guest" => false, "is_only_auth" => false,],
            ["name" => "Latest", "parent_id" => null, "is_custom" => true, "url" => route("latest"), "menu_model_type" => null, "menu_model_id" => null, "position" => null, "is_only_guest" => false, "is_only_auth" => false,],

        ];
        $topbarMenuItems = [
            ["name" => "Dashboard", "parent_id" => null, "is_custom" => true, "url" => route("auth-user.dashboard.index"), "menu_model_type" => null, "menu_model_id" => null, "position" => null, "is_only_guest" => false, "is_only_auth" => true,],
        ];

        $footerMenuItems = [
            ["name" => "Privacy Policy", "parent_id" => null, "is_custom" => true, "url" => "", "menu_model_type" => null, "menu_model_id" => null, "position" => null, "is_only_guest" => false, "is_only_auth" => false,],
            ["name" => "Term & Condition", "parent_id" => null, "is_custom" => true, "url" => "", "menu_model_type" => null, "menu_model_id" => null, "position" => null, "is_only_guest" => false, "is_only_auth" => false,],
        ];

        // Header menu
        foreach ($headerMenuItems as $headerMenuItem) {
            $this->createCustomMenuItem($headerMenu, $headerMenuItem);
        }

        $uploadCategories = UploadCategory::orderBy("id", "desc")->whereNull("parent_id")->get();
        foreach ($uploadCategories as $uploadCategory) {
            $this->createUploadCategoryMenuItem($uploadCategory, $headerMenu, null,);
        }

        // Topbar menu
        foreach ($topbarMenuItems as $topbarMenuItem) {
            $this->createCustomMenuItem($topbarMenu, $topbarMenuItem);
        }

        foreach ($footerMenuItems as $footerMenuItem) {
            $this->createCustomMenuItem($footerMenu, $footerMenuItem);
        }
    }

    protected function createUploadCategoryMenuItem(UploadCategory $uploadCategory, Menu $menu, ?MenuItem $parentMenuItem): void
    {
        $user     = User::where("id", 1)->first() ?? null;
        $position = MenuItem::where('menu_id', $menu->id)->max('position') + 1;

        $menuItem = MenuItem::create([
            "menu_id"         => $menu?->id ?? "1",
            'name'            => $uploadCategory->name,
            'position'        => $position,
            'is_custom'       => false,
            'url'             => null,
            'parent_id'       => $parentMenuItem?->id ?? null,
            "menu_model_type" => $uploadCategory->getMorphClass(),
            "menu_model_id"   => $uploadCategory->id,

            "created_by_id"   => $user?->id ?? "1",
        ]);

        foreach($uploadCategory->children as $perSubUploadCategory){
            $this->createUploadCategoryMenuItem($perSubUploadCategory, $menu, $menuItem);
        }
    }

    protected function createCustomMenuItem(Menu $menu, $menuItem): void
    {
        $user     = User::where("id", 1)->first() ?? null;
        $position = MenuItem::where('menu_id', $menu->id)->max('position') + 1;

        MenuItem::create([
            "menu_id"         => $menu?->id ?? "1",
            'name'            => $menuItem["name"],
            'position'        => $position,
            'is_custom'       => $menuItem["is_custom"],
            'url'             => $menuItem["url"],
            'parent_id'       => $menuItem["parent_id"],
            "menu_model_type" => $menuItem["menu_model_type"],
            "menu_model_id"   => $menuItem["menu_model_id"],

            "created_by_id"   => $user?->id ?? "1",
            "is_only_guest"   => $menuItem["is_only_guest"],
            "is_only_auth"    => $menuItem["is_only_auth"],
        ]);
    }
}
