<?php

namespace Database\Seeders;

use App\Models\Upload;
use App\Models\UploadTag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UploadSeeder extends Seeder
{
    public function run(): void
    {
        if (env("DB_CONNECTION") === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
            Upload::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='uploads'");
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        if (env("DB_CONNECTION") === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            Upload::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(env("DB_CONNECTION"), ['pgsql', 'sqlsrv'])) {
            Upload::truncate();
        }
        Upload::factory(115)->create();

        $records = Upload::orderBy("id", "desc")->get();

        foreach ($records as $record) {
            $this->synTagsJob($record);
        }
    }

    private function synTagsJob($record,)
    {
        $tagIds = UploadTag::query();
        $tagIds = $tagIds->inRandomOrder()->take(5)->get()->pluck('id')->toArray();
        $record->uploadTags()->sync($tagIds);
    }
}
