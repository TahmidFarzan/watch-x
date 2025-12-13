<?php
namespace Database\Seeders;

use App\Models\UploadCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UploadCategorySeeder extends Seeder
{
    public function run(): void
    {
        if (env("DB_CONNECTION") === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
            UploadCategory::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='upload_categories'");
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        if (env("DB_CONNECTION") === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            UploadCategory::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(env("DB_CONNECTION"), ['pgsql', 'sqlsrv'])) {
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
                "upload_categories" => collect([
                    (object) [
                        "name"              => "English",
                        "description"       => "English language movies",
                        "seo_title"         => "English Movie",
                        "seo_brief"         => "Hollywood and English films by year",
                        "seo_keywords"      => "english movies, hollywood, films",
                        "thumbnail_url"     => "https://i.ibb.co.com/3Yc3Y1j8/english.png",
                        "upload_categories" => [],
                    ],
                    (object) [
                        "name"              => "Hindi",
                        "description"       => "Hindi language movies",
                        "seo_title"         => "Hindi Movie",
                        "seo_brief"         => "Bollywood and Hindi films by year",
                        "seo_keywords"      => "hindi movies, bollywood, indian films",
                        "thumbnail_url"     => "https://i.ibb.co.com/0ygW4fSg/hindi.png",
                        "upload_categories" => [],
                    ],
                    (object) [
                        "name"              => "Indian Bengali",
                        "description"       => "Indian Bengali language movies from West Bengal",
                        "seo_title"         => "Indian Bengali Movie",
                        "seo_brief"         => "Indian Bengali films by year",
                        "seo_keywords"      => "bengali movies, tollywood, indian bengali films, kolkata films",
                        "thumbnail_url"     => "https://i.ibb.co.com/gLmT9KF1/indian-bengali.png",
                        "upload_categories" => [],
                    ],
                    (object) [
                        "name"              => "Bangladeshi Bengali",
                        "description"       => "Bangladeshi Bengali language movies",
                        "seo_title"         => "Bangladeshi Movies",
                        "seo_brief"         => "Bangladeshi and Bengali films by year",
                        "seo_keywords"      => "bangla movies, dhallywood, bengali films",
                        "thumbnail_url"     => "https://i.ibb.co.com/chtK9xhv/bangladeshi-bengali.png",
                        "upload_categories" => [],
                    ],
                ]),
            ],
            (object) [
                "name"              => "TV Series",
                "description"       => "Popular TV series from different regions",
                "seo_title"         => "TV Series",
                "seo_brief"         => "English, Hindi and Bangla series organized by year",
                "seo_keywords"      => "tv series, english series, hindi series, bangla series",
                "thumbnail_url"     => "https://i.ibb.co.com/MQPBWFR/tv-series.png",
                "upload_categories" => collect([
                    (object) [
                        "name"              => "English",
                        "description"       => "English language TV series",
                        "seo_title"         => "English TV Series",
                        "seo_brief"         => "Popular English TV shows by year",
                        "seo_keywords"      => "english series, tv shows, web series",
                        "thumbnail_url"     => "https://i.ibb.co.com/bpypnYJ/english.png",
                        "upload_categories" => [],
                    ],
                    (object) [
                        "name"              => "Hindi",
                        "description"       => "Hindi language TV series",
                        "seo_title"         => "Hindi TV Series",
                        "seo_brief"         => "Bollywood and Indian web series by year",
                        "seo_keywords"      => "hindi series, indian series, bollywood series",
                        "thumbnail_url"     => "https://i.ibb.co.com/fdGMGPTL/hindi.png",
                        "upload_categories" => [],
                    ],
                    (object) [
                        "name"              => "Indian Bengali",
                        "description"       => "Indian Bengali language TV series",
                        "seo_title"         => "Indian Bengali TV Series",
                        "seo_brief"         => "Indian Bengali dramas and web series by year",
                        "seo_keywords"      => "indian bengali series, dhallywood series, bangladeshi drama",
                        "thumbnail_url"     => "https://i.ibb.co.com/W4q6NZY7/indian-bengali.png",
                        "upload_categories" => [],
                    ],
                ]),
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
