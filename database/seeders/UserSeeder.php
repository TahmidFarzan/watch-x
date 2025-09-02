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
        DB::statement('PRAGMA foreign_keys = OFF;');
        User::query()->delete();
        DB::statement('PRAGMA foreign_keys = ON;');

        // DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        // User::truncate();
        // DB::statement('SET FOREIGN_KEY_CHECKS=1;');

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
        $profileImageUrl = MediaHelper::defaultAuthMedia("Image", "1:1", "user");
        if ($profileImageUrl) {
            $users = User::orderBy("id", "desc")->get();
            foreach ($users as $user) {
                $profileImageExtension = pathinfo($profileImageUrl, PATHINFO_EXTENSION);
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
