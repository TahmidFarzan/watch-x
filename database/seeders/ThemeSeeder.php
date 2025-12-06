<?php

namespace Database\Seeders;

use App\Models\Menu;
use App\Models\User;
use App\Models\Theme;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ThemeSeeder extends Seeder
{
    public function run(): void
    {
        if (config("database.default") === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
            Theme::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='themes'");
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        if (config("database.default") === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            Theme::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(config("database.default"), ['pgsql', 'sqlsrv'])) {
            Theme::truncate();
        }
        $user = User::where("id", 1)->first() ?? null;

        $topbarMenu = Menu::where("is_topbar", true)->first() ?? null;
        $headerMenu = Menu::where("is_header", true)->first() ?? null;
        $footerMenu = Menu::where("is_footer", true)->first() ?? null;

        $themes = [
            ["name" => "Default", "topbar_menu_id" => $topbarMenu?->id ?? "1", "header_menu_id" => $headerMenu?->id ?? "2", "footer_menu_id" => $footerMenu?->id ?? "3" ,"is_active" => true],
        ];

        foreach ($themes as $theme) {
            Theme::create([
                'name'          => $theme['name'],
                'topbar_menu_id'     => $theme['topbar_menu_id'],
                'header_menu_id'     => $theme['header_menu_id'],
                'footer_menu_id'     => $theme['footer_menu_id'],
                "created_by_id" => $user?->id ?? "1",
                'is_active'     => $theme["is_active"],
            ]);
        }
    }
}
