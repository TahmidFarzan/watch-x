<?php
namespace Database\Seeders;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        if (config("database.default") === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
            Menu::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='menus'");
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        if (config("database.default") === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            Menu::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        }

        if (in_array(config("database.default"), ['pgsql', 'sqlsrv'])) {
            Menu::truncate();
        }
        $user = User::where("id", 1)->first() ?? null;

        $menus = [
            ["name" => "Top Nav", "is_topbar" => true, "is_header" => false, "is_footer" => false, "is_active" => true],
            ["name" => "Main Nav", "is_topbar" => false, "is_header" => true, "is_footer" => false, "is_active" => true],
            ["name" => "Footer Nav", "is_topbar" => false, "is_header" => false, "is_footer" => true, "is_active" => true],
        ];

        foreach ($menus as $menu) {
            Menu::factory()->state([
                'name'          => $menu['name'],
                'is_topbar'     => $menu['is_topbar'],
                'is_header'     => $menu['is_header'],
                'is_footer'     => $menu['is_footer'],
                "created_by_id" => $user?->id ?? "1",
                'is_active'     => $menu["is_active"],
            ])->create();
        }
    }
}
