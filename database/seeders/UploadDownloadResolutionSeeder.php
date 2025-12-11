<?php

namespace Database\Seeders;

use App\Models\UploadDownloadResolution;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UploadDownloadResolutionSeeder extends Seeder
{
    public function run(): void
    {
        if (config("database.default") === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
            UploadDownloadResolution::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='upload_download_resolutions'");
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        if (config("database.default") === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            UploadDownloadResolution::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(config("database.default"), ['pgsql', 'sqlsrv'])) {
            UploadDownloadResolution::truncate();
        }

        $uploadDownloadResolutions = collect([
            (object) ['name' => '360p', 'brief' => 'Low quality, faster upload and download, suitable for small screens.'],
            (object) ['name' => '480p', 'brief' => 'Standard quality, balanced clarity and file size, good for most devices.'],
            (object) ['name' => '720p', 'brief' => 'HD quality, sharper and clearer, recommended for larger screens.'],
        ]);

        $user = User::where("id", 1)->first() ?? null;

        foreach ($uploadDownloadResolutions as $uploadDownloadResolutionData) {
            UploadDownloadResolution::create([
                'name'          => $uploadDownloadResolutionData->name,
                'brief'         => $uploadDownloadResolutionData->brief,
                'created_by_id' => $user?->id ?? "1",
            ]);
        }
    }
}
