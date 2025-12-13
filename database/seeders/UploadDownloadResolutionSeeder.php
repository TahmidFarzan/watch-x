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
            (object) ['name' => '360p', 'brief' => 'Low quality, minimal data usage, fast upload and download, ideal for small screens and slow networks.'],
            (object) ['name' => '480p', 'brief' => 'Standard Definition (SD), balanced clarity and file size, suitable for most mobile devices.'],
            (object) ['name' => '720p', 'brief' => 'High Definition (HD), clear and sharp video, good for tablets and medium-sized displays.'],
            (object) ['name' => '1080p', 'brief' => 'Full HD (FHD), crisp and detailed video, recommended for laptops and large screens.'],
            (object) ['name' => '1440p', 'brief' => 'Quad HD (QHD), higher detail and clarity, ideal for high-resolution monitors.'],
            (object) ['name' => '4K', 'brief' => 'Ultra HD (UHD), extremely sharp video quality, best for large displays and premium viewing.'],
            (object) ['name' => '8K', 'brief' => 'Ultra HD (UHD-2), exceptional clarity and detail, suitable for professional and future-ready displays.'],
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
