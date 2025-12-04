<?php

namespace Database\Seeders;

use App\Models\UploadType;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UploadTypeSeeder extends Seeder
{
    public function run(): void
    {
        if (env('DB_CONNECTION') === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
            UploadType::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='upload_types'");
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        if (env('DB_CONNECTION') === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            UploadType::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(env('DB_CONNECTION'), ['pgsql', 'sqlsrv'])) {
            UploadType::truncate();
        }

        $uploadTypes = collect([
            (object)[
                'name'        => 'Video',
                'description' => 'Uploaded video files including movies, clips, and recordings',
            ],
            (object)[
                'name'        => 'Audio',
                'description' => 'Uploaded audio files such as music, podcasts, and recordings',
            ],
            (object)[
                'name'        => 'Image',
                'description' => 'Uploaded images including photos, graphics, and illustrations',
            ],
            (object)[
                'name'        => 'Document',
                'description' => 'Uploaded documents including PDFs, text files, and office files',
            ],
            (object)[
                'name'        => 'Application',
                'description' => 'Uploaded executable files, installers, and software packages',
            ],
            (object)[
                'name'        => 'Other',
                'description' => 'Miscellaneous uploads that do not fit into predefined categories',
            ],
        ]);

        foreach ($uploadTypes as $uploadType) {
            UploadType::create([
                'name'        => $uploadType->name,
                'description' => $uploadType->description,
            ]);
        }
    }
}
