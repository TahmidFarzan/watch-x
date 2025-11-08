<?php
namespace Database\Seeders;

use App\Helpers\MediaHelper;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        if (env("DB_CONNECTION") === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
            User::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='users'");
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        if (env("DB_CONNECTION") === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            User::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(env("DB_CONNECTION"), ['pgsql', 'sqlsrv'])) {
            User::truncate();
        }

        // Seeder
        User::factory()->state([
            'name'               => "Main Admin",
            'email'              => "admin@gmail.com",
            'email_verified_at'  => now(),
            'is_administrator'   => true,
            "is_default"         => true,
            "created_by_id"      => null,
        ])->create();

        // Assign profile image
        $profileImageUrl = MediaHelper::defaultAuthImage("1:1", "user");
        if ($profileImageUrl) {
            $users = User::orderBy("id", "desc")->get();
            foreach ($users as $user) {
                $profileImageExtension = pathinfo($profileImageUrl, PATHINFO_EXTENSION);
                $profileImageExtension = in_array($profileImageExtension, ["png", "jpg", "jpeg"]) ? $profileImageExtension : "png";
                $profileImageFileName  = MediaHelper::generateMediaName($user->name, $profileImageExtension, 200);
                $user->addMediaFromUrl($profileImageUrl)
                    ->usingName($user->name)
                    ->usingFileName($profileImageFileName)
                    ->withCustomProperties([
                        'caption' => $user->name,
                        'alt' => $user->name,
                        "role" => MediaHelper::MEDIA_ROLE_PROFILE_IMAGE
                    ])
                    ->toMediaCollection($user->media_collection_name);
            }
        }
    }
}
