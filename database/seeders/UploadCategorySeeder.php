<?php
namespace Database\Seeders;

use App\Models\UploadCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UploadCategorySeeder extends Seeder
{
    public function run(): void
    {
        if (config('database.default') === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
            UploadCategory::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='upload_categories'");
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        if (config('database.default') === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            UploadCategory::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(config('database.default'), ['pgsql', 'sqlsrv'])) {
            UploadCategory::truncate();
        }

        $uploadCategoryCollect = collect([
            (object) [
                "name"              => "Movies",
                "description"       => "Collection of movies in different languages",
                "seo_title"         => "Movies",
                "seo_brief"         => "Latest and classic movies categorized by language",
                "seo_keywords"      => "movies, films, english movies, hindi movies, bangla movies",
                "thumbnail_url"     => "https://i.ibb.co.com/FbdZBktJ/movie.png",
                "upload_categories" => [],
            ],
            (object) [
                "name"              => "TV Series",
                "description"       => "Popular TV series from different regions",
                "seo_title"         => "TV Series",
                "seo_brief"         => "English, Hindi and Bangla series organized by year",
                "seo_keywords"      => "tv series, english series, hindi series, bangla series",
                "thumbnail_url"     => "https://i.ibb.co.com/MQPBWFR/tv-series.png",
                "upload_categories" => [],
            ],
            (object) [
                "name"              => "Animes",
                "description"       => "Animes shows collections",
                "seo_title"         => "Anime",
                "seo_brief"         => "Anime shows organized by year",
                "seo_keywords"      => "anime, cartoons, kids shows",
                "thumbnail_url"     => "https://i.ibb.co.com/wN3VfKGv/anime.png",
                "upload_categories" => [],
            ],
            (object) [
                "name"              => "Cartoons",
                "description"       => "Cartoon for kids and adults",
                "seo_title"         => "Cartoon",
                "seo_brief"         => "Cartoon shows organized by year",
                "seo_keywords"      => "cartoon, animated series, kids shows",
                "thumbnail_url"     => "https://i.ibb.co.com/DHx73sH7/cartoon.png",
                "upload_categories" => [],
            ],
        ]);

        foreach ($uploadCategoryCollect as $uploadCategory) {
            $this->saveRecursive(null, $uploadCategory);
        }
    }

    private function saveRecursive($parent, $uploadCategory): void
    {
        $dbUploadCategory = UploadCategory::create([
            'name'          => $uploadCategory->name,
            'description'   => $uploadCategory->description,
            'seo_title'     => $uploadCategory->seo_title,
            'seo_brief'     => $uploadCategory->seo_brief,
            'seo_keywords'  => $uploadCategory->seo_keywords,
            'is_active'     => true,
            'thumbnail_url' => $uploadCategory->thumbnail_url,
            'parent_id'     => $parent?->id ?? null,
            'created_by_id' => 1,
        ]);
        if (! empty($uploadCategory->upload_categories)) {
            foreach ($uploadCategory->upload_categories as $child) {
                $this->saveRecursive($dbUploadCategory, $child);
            }
        }
    }
}
