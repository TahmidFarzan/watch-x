<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UserSeeder::class);
        $this->call(UploadTypeSeeder::class);
        $this->call(UploadTagSeeder::class);
        $this->call(UploadCategorySeeder::class);

        $this->call(MenuSeeder::class);
        $this->call(MenuItemSeeder::class);

        $this->call(ThemeSeeder::class);

        $this->call(UploadSeeder::class);
        $this->call(UploadServerSeeder::class);
    }
}
