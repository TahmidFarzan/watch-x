<?php
namespace Database\Seeders;

use App\Helpers\MediaHelper;
use App\Models\UploadCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UploadCategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::statement('PRAGMA foreign_keys = OFF;');
        UploadCategory::query()->delete();
        DB::statement('PRAGMA foreign_keys = ON;');

        // DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        // UploadCategory::truncate();
        // DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $mediaCategories = [
            [
                "name"         => "Movie",
                "description"  => "Collection of movies in different languages",
                "seo_title"    => "Movies",
                "seo_brief"    => "Latest and classic movies categorized by language",
                "seo_keywords" => "movies, films, english movies, hindi movies, bangla movies",
                "_categories"  => [
                    [
                        "name"         => "English",
                        "description"  => "English language movies",
                        "seo_title"    => "English Movie",
                        "seo_brief"    => "Hollywood and English films by year",
                        "seo_keywords" => "english movies, hollywood, films",
                        "_categories"  => $this->years("English"),
                    ],
                    [
                        "name"         => "Hindi",
                        "description"  => "Hindi language movies",
                        "seo_title"    => "Hindi Movie",
                        "seo_brief"    => "Bollywood and Hindi films by year",
                        "seo_keywords" => "hindi movies, bollywood, indian films",
                        "_categories"  => $this->years("Hindi"),
                    ],

                    [
                        "name"         => "Indian Bengali",
                        "description"  => "Indian Bengali language movies from West Bengal",
                        "seo_title"    => "Indian Bengali Movie",
                        "seo_brief"    => "Indian Bengali films by year",
                        "seo_keywords" => "bengali movies, tollywood, indian bengali films, kolkata films",
                        "_categories"  => $this->years("Indian Bengali"),
                    ],
                    [
                        "name"         => "Bangladeshi Bengali",
                        "description"  => "Bangladeshi Bengali language movies",
                        "seo_title"    => "Bangladeshi Movies",
                        "seo_brief"    => "Bangladeshi and Bengali films by year",
                        "seo_keywords" => "bangla movies, dhallywood, bengali films",
                        "_categories"  => $this->years("Bangladeshi Bengali"),
                    ],
                ],
            ],
            [
                "name"         => "TV Series",
                "description"  => "Popular TV series from different regions",
                "seo_title"    => "TV Series",
                "seo_brief"    => "English, Hindi and Bangla series organized by year",
                "seo_keywords" => "tv series, english series, hindi series, bangla series",
                "_categories"  => [
                    [
                        "name"         => "English",
                        "description"  => "English language TV series",
                        "seo_title"    => "English TV Series",
                        "seo_brief"    => "Popular English TV shows by year",
                        "seo_keywords" => "english series, tv shows, web series",
                        "_categories"  => $this->years("English"),
                    ],
                    [
                        "name"         => "Hindi",
                        "description"  => "Hindi language TV series",
                        "seo_title"    => "Hindi TV Series",
                        "seo_brief"    => "Bollywood and Indian web series by year",
                        "seo_keywords" => "hindi series, indian series, bollywood series",
                        "_categories"  => $this->years("Hindi"),
                    ],
                    [
                        "name"         => "Indian Bengali",
                        "description"  => "Indian Bengali language TV series",
                        "seo_title"    => "Indian Bengali TV Series",
                        "seo_brief"    => "Indian Bengali dramas and web series by year",
                        "seo_keywords" => "indian bengali series, dhallywood series, bangladeshi drama",
                        "_categories"  => $this->years("Indian Bengali"),
                    ],
                ],
            ],
            [
                "name"         => "Anime & Cartoon",
                "description"  => "Animes & cartoon shows collections",
                "seo_title"    => "Anime & Cartoon",
                "seo_brief"    => "Anime and cartoon shows organized by year",
                "seo_keywords" => "anime, cartoons, kids shows",
                "_categories"  => [
                    [
                        "name"         => "Anime",
                        "description"  => "Japanese and global animes",
                        "seo_title"    => "Anime",
                        "seo_brief"    => "Top anime shows by year",
                        "seo_keywords" => "anime, manga, japanese anime",
                        "_categories"  => $this->years("Anime"),
                    ],
                    [
                        "name"         => "Cartoon",
                        "description"  => "Cartoon for kids and adults",
                        "seo_title"    => "Cartoon",
                        "seo_brief"    => "Cartoon shows organized by year",
                        "seo_keywords" => "cartoon, animated series, kids shows",
                        "_categories"  => $this->years("Cartoon"),
                    ],
                ],
            ],
            [
                "name"         => "Software & Application & Game",
                "description"  => "Software, Application, and game",
                "seo_title"    => "Software",
                "seo_brief"    => "Aoftware, application and game categorized by year",
                "seo_keywords" => "software, apps, games",
                "_categories"  => [
                    [
                        "name"         => "Software",
                        "description"  => "Software for devices",
                        "seo_title"    => "Software",
                        "seo_brief"    => "System and device softwares organized by year",
                        "seo_keywords" => "softwares, tools, system software",
                        "_categories"  => $this->years("software"),
                    ],
                    [
                        "name"         => "Application",
                        "description"  => "General applications",
                        "seo_title"    => "Application",
                        "seo_brief"    => "Useful applications organized by year",
                        "seo_keywords" => "applications, productivity",
                        "_categories"  => $this->years("Application"),
                    ],
                    [
                        "name"         => "Game",
                        "description"  => "PC and console games",
                        "seo_title"    => "Game",
                        "seo_brief"    => "Latest and classic games organized by year",
                        "seo_keywords" => "games, pc games, console games",
                        "_categories"  => $this->years("Game"),
                    ],
                ],
            ],
        ];

        $createCategory = function ($data, $parentId = null) use (&$createCategory) {
            $category = UploadCategory::create([
                'name'          => $data['name'],
                'description'   => $data['description'] ?? null,
                'seo_title'     => $data['seo_title'] ?? null,
                'seo_brief'     => $data['seo_brief'] ?? null,
                'seo_keywords'  => $data['seo_keywords'] ?? null,
                'is_active'     => true,
                'parent_id'     => $parentId,
                'created_by_id' => 1,
            ]);

            if (! empty($data['_categories'])) {
                foreach ($data['_categories'] as $sub) {
                    $createCategory($sub, $category->id);
                }
            }
        };

        foreach ($mediaCategories as $mainCategory) {
            $createCategory($mainCategory);
        }

        // Icon
        foreach (UploadCategory::orderBy('id', 'asc')->get() as $category) {
            $subFolder = null;
            $mediaName = $category->name;

            if ($category->has_parent && ($category->has_parent == true)) {
                $subFolder = $category->parent->name;
            }

            if (in_array($category->name, ["2023", "2024", "2025"])) {
                $parent     = $category->parent;

                $subFolder = $category->parent->name;
                $mediaName  = "{$parent->name}-{$category->name}";
            }

            $imageUrl = MediaHelper::defaultUploadCategoryMedia("Image", "1:1", $subFolder, $mediaName);
            if ($imageUrl) {
                $imageExtension = pathinfo($imageUrl, PATHINFO_EXTENSION);
                $imageFileName  = MediaHelper::generateMediaName($category->name, $imageExtension, 200);

                $category->addMediaFromUrl($imageUrl)
                    ->usingName($category->name)
                    ->usingFileName($imageFileName)
                    ->withCustomProperties(
                        [
                            "caption" => $category->name,
                            "alt"     => $category->name,
                            "role"    => MediaHelper::MEDIA_ROLE_THUMBNAIL_IMAGE,
                        ]
                    )
                    ->toMediaCollection($category->media_collection_name);
            }
        }
    }

    private function years(string $prefix): array
    {
        $years = [];
        foreach (range(2025, 2025) as $year) {
            $years[] = [
                "name"         => (string) $year,
                "description"  => "$prefix content for year $year",
                "seo_title"    => "$prefix $year",
                "seo_brief"    => "$prefix releases of $year",
                "seo_keywords" => strtolower("$prefix $year, $prefix movies $year, $prefix series $year"),
            ];
        }
        return $years;
    }
}
