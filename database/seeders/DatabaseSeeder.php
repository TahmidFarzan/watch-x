<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UserPermissionSeeder::class);

        $this->call(UserSeeder::class);

        $this->call(PageSeeder::class);
        $this->call(SettingSeeder::class);

        $this->call(GoogleAdsenceSeeder::class);
        $this->call(MenuTypeSeeder::class);

        if (! (config("app.env") == "production") || (config("app.debug") == true)) {

            $this->call(UploadTagSeeder::class);
            $this->call(UploadCategorySeeder::class);
            $this->call(UploadDownloadResolutionSeeder::class);

            $this->call(MenuSeeder::class);
            $this->call(MenuUpdateSeeder::class);
            $this->call(MenuItemSeeder::class);

            $this->call(UploadSeeder::class);
        }


    }
}
