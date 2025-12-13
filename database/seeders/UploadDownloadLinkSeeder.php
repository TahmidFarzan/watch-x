<?php
namespace Database\Seeders;

use App\Models\Upload;
use App\Models\UploadDownloadLink;
use App\Models\UploadDownloadResolution;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UploadDownloadLinkSeeder extends Seeder
{
    public function run(): void
    {
        if (env("DB_CONNECTION") === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
            UploadDownloadLink::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='upload_download_links'");
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        if (env("DB_CONNECTION") === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            UploadDownloadLink::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(env("DB_CONNECTION"), ['pgsql', 'sqlsrv'])) {
            UploadDownloadLink::truncate();
        }

        $uploads           = Upload::orderBy("id", "desc")->get();
        $uploadDownloadResolutions = UploadDownloadResolution::orderBy("id", "desc")->get();

        foreach ($uploads as $upload) {
            foreach ($uploadDownloadResolutions as $uploadDownloadResolution) {
                UploadDownloadLink::factory()->create([
                    "upload_id"            => $upload?->id,
                    "upload_download_resolution_id" => $uploadDownloadResolution?->id,
                ]);
            }
        }
    }
}
