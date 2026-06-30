<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (config('database.default') === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
            User::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='users'");
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        if (config('database.default') === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            User::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(config('database.default'), ['pgsql', 'sqlsrv'])) {
            User::truncate();
        }

        // Seeder
        User::factory()->state([
            'name'              => "Main Admin",
            'email'             => "admin@gmail.com",
            'email_verified_at' => now(),
            'is_super_admin'    => true,
            "is_default"        => true,
            "created_by_id"     => null,
            "marital_status"    => "Single",
            "religion"          => "Islam",
            "gender"            => "Male",
            "profile_image_url" => "https://i.ibb.co.com/whpjWPcp/user.png",
        ])->create();

        User::factory()->state([
            'name'              => "Asharia Anna",
            'email'             => "asharia.anna@gmail.com",
            'email_verified_at' => now(),
            "mobile"            => "+8801576575422",
            'is_super_admin'    => true,
            "is_default"        => false,
            "created_by_id"     => null,
            "marital_status"    => "Single",
            "religion"          => "Islam",
            "gender"            => "Male",
            "profile_image_url" => "https://i.ibb.co.com/whpjWPcp/user.png",
            'password'          => "password",
        ])->create();

        User::factory()->state([
            'name'              => "Tahmid Farzan",
            'email'             => "tfarzan007@gmail.com",
            'email_verified_at' => now(),
            "mobile"            => "+8801671786285",
            'is_super_admin'    => true,
            "is_default"        => false,
            "created_by_id"     => null,
            "marital_status"    => "Single",
            "religion"          => "Islam",
            "gender"            => "Male",
            "profile_image_url" => "https://i.ibb.co.com/whpjWPcp/user.png",
            'password'          => "password",
        ])->create();

    }
}
