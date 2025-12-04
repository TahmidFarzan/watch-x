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
                "name"          => "Movie",
                "description"   => "Collection of movies in different languages",
                "seo_title"     => "Movies",
                "seo_brief"     => "Latest and classic movies categorized by language",
                "seo_keywords"  => "movies, films, english movies, hindi movies, bangla movies",
                "thumbnail_url" => "https://i.ibb.co.com/FbdZBktJ/movie.png",
                "upload_categories"   => collect([
                    (object) [
                        "name"          => "English",
                        "description"   => "English language movies",
                        "seo_title"     => "English Movie",
                        "seo_brief"     => "Hollywood and English films by year",
                        "seo_keywords"  => "english movies, hollywood, films",
                        "thumbnail_url" => "https://i.ibb.co.com/3Yc3Y1j8/english.png",
                        "upload_categories"   => collect([
                            (object) [
                                "name"          => "2025",
                                "description"   => "English Movie for year 2025",
                                "seo_title"     => "English Movie 2025",
                                "seo_brief"     => "English Movie releases of 2025",
                                "seo_keywords"  => strtolower("English Movie 2025"),
                                "thumbnail_url" => "https://i.ibb.co.com/B2jYgxSQ/english-2025.png",
                            ],
                        ]),
                    ],
                    (object) [
                        "name"          => "Hindi",
                        "description"   => "Hindi language movies",
                        "seo_title"     => "Hindi Movie",
                        "seo_brief"     => "Bollywood and Hindi films by year",
                        "seo_keywords"  => "hindi movies, bollywood, indian films",
                        "thumbnail_url" => "https://i.ibb.co.com/0ygW4fSg/hindi.png",
                        "upload_categories"   => collect([
                            (object) [
                                "name"          => "2025",
                                "description"   => "Hindi Movie for year 2025",
                                "seo_title"     => "Hindi Movie 2025",
                                "seo_brief"     => "Hindi Movie releases of 2025",
                                "seo_keywords"  => strtolower("Hindi Movie 2025"),
                                "thumbnail_url" => "https://i.ibb.co.com/NdtnzdNf/hindi-2025.png",
                            ],
                        ]),
                    ],
                    (object) [
                        "name"          => "Indian Bengali",
                        "description"   => "Indian Bengali language movies from West Bengal",
                        "seo_title"     => "Indian Bengali Movie",
                        "seo_brief"     => "Indian Bengali films by year",
                        "seo_keywords"  => "bengali movies, tollywood, indian bengali films, kolkata films",
                        "thumbnail_url" => "https://i.ibb.co.com/gLmT9KF1/indian-bengali.png",
                        "upload_categories"   => collect([
                            (object) [
                                "name"          => "2025",
                                "description"   => "Indian Bengali Movie for year 2025",
                                "seo_title"     => "Indian Bengali Movie 2025",
                                "seo_brief"     => "Indian Bengali Movie releases of 2025",
                                "seo_keywords"  => strtolower("Indian Bengali Movie 2025"),
                                "thumbnail_url" => "https://i.ibb.co.com/YBgxQ3yS/indian-bengali-2025.png",
                            ],
                        ]),
                    ],
                    (object) [
                        "name"          => "Bangladeshi Bengali",
                        "description"   => "Bangladeshi Bengali language movies",
                        "seo_title"     => "Bangladeshi Movies",
                        "seo_brief"     => "Bangladeshi and Bengali films by year",
                        "seo_keywords"  => "bangla movies, dhallywood, bengali films",
                        "thumbnail_url" => "https://i.ibb.co.com/chtK9xhv/bangladeshi-bengali.png",
                        "upload_categories"   => collect([
                            (object) [
                                "name"          => "2025",
                                "description"   => "Bangladeshi Bengali Movie for year 2025",
                                "seo_title"     => "Bangladeshi Bengali Movie 2025",
                                "seo_brief"     => "Bangladeshi Bengali Movie releases of 2025",
                                "seo_keywords"  => strtolower("Indian Bengali Movie 2025"),
                                "thumbnail_url" => "https://i.ibb.co.com/20rCS6vt/bangladeshi-bengali-2025.png",
                            ],
                        ]),
                    ],
                ]),
            ],
            (object) [
                "name"          => "TV Series",
                "description"   => "Popular TV series from different regions",
                "seo_title"     => "TV Series",
                "seo_brief"     => "English, Hindi and Bangla series organized by year",
                "seo_keywords"  => "tv series, english series, hindi series, bangla series",
                "thumbnail_url" => "https://i.ibb.co.com/MQPBWFR/tv-series.png",
                "upload_categories"   => collect([
                    (object) [
                        "name"          => "English",
                        "description"   => "English language TV series",
                        "seo_title"     => "English TV Series",
                        "seo_brief"     => "Popular English TV shows by year",
                        "seo_keywords"  => "english series, tv shows, web series",
                        "thumbnail_url" => "https://i.ibb.co.com/bpypnYJ/english.png",
                        "upload_categories"   => collect([
                            (object) [
                                "name"          => "2025",
                                "description"   => "English TV Series for year 2025",
                                "seo_title"     => "English TV Series 2025",
                                "seo_brief"     => "English TV Series releases of 2025",
                                "seo_keywords"  => strtolower("English TV Series 2025"),
                                "thumbnail_url" => "https://i.ibb.co.com/m5WqLQCv/english-2025.png",
                            ],
                        ]),
                    ],
                    (object) [
                        "name"          => "Hindi",
                        "description"   => "Hindi language TV series",
                        "seo_title"     => "Hindi TV Series",
                        "seo_brief"     => "Bollywood and Indian web series by year",
                        "seo_keywords"  => "hindi series, indian series, bollywood series",
                        "thumbnail_url" => "https://i.ibb.co.com/fdGMGPTL/hindi.png",
                        "upload_categories"   => collect([
                            (object) [
                                "name"          => "2025",
                                "description"   => "Hindi TV Series for year 2025",
                                "seo_title"     => "Hindi TV Series 2025",
                                "seo_brief"     => "Hindi TV Series releases of 2025",
                                "seo_keywords"  => strtolower("Hindi TV Series 2025"),
                                "thumbnail_url" => "https://i.ibb.co.com/2YtwXrsD/hindi-2025.png",
                            ],
                        ]),
                    ],
                    (object) [
                        "name"          => "Indian Bengali",
                        "description"   => "Indian Bengali language TV series",
                        "seo_title"     => "Indian Bengali TV Series",
                        "seo_brief"     => "Indian Bengali dramas and web series by year",
                        "seo_keywords"  => "indian bengali series, dhallywood series, bangladeshi drama",
                        "thumbnail_url" => "https://i.ibb.co.com/W4q6NZY7/indian-bengali.png",
                        "upload_categories"   => collect([
                            (object) [
                                "name"          => "2025",
                                "description"   => "Indian Bengali TV Series for year 2025",
                                "seo_title"     => "Indian Bengali TV Series 2025",
                                "seo_brief"     => "Indian Bengali TV Series releases of 2025",
                                "seo_keywords"  => strtolower("Indian Bengali TV Series 2025"),
                                "thumbnail_url" => "https://i.ibb.co.com/cBXgKfY/indian-bengali-2025.png",
                            ],
                        ]),
                    ],
                ]),
            ],
            (object) [
                "name"          => "Anime & Cartoon",
                "description"   => "Animes & cartoon shows collections",
                "seo_title"     => "Anime & Cartoon",
                "seo_brief"     => "Anime and cartoon shows organized by year",
                "seo_keywords"  => "anime, cartoons, kids shows",
                "thumbnail_url" => "https://i.ibb.co.com/7dHxy37d/anime-cartoon.png",
                "upload_categories"   => collect([
                    (object) [
                        "name"          => "Anime",
                        "description"   => "Japanese and global animes",
                        "seo_title"     => "Anime",
                        "seo_brief"     => "Top anime shows by year",
                        "seo_keywords"  => "anime, manga, japanese anime",
                        "thumbnail_url" => "https://i.ibb.co.com/wN3VfKGv/anime.png",
                        "upload_categories"   => collect([
                            (object) [
                                "name"          => "2025",
                                "description"   => "Anime TV Series for year 2025",
                                "seo_title"     => "Anime TV Series 2025",
                                "seo_brief"     => "Anime TV Series releases of 2025",
                                "seo_keywords"  => strtolower("Anime TV Series 2025"),
                                "thumbnail_url" => "https://i.ibb.co.com/MydztSp9/anime-2025.png",
                            ],
                        ]),
                    ],
                    (object) [
                        "name"          => "Cartoon",
                        "description"   => "Cartoon for kids and adults",
                        "seo_title"     => "Cartoon",
                        "seo_brief"     => "Cartoon shows organized by year",
                        "seo_keywords"  => "cartoon, animated series, kids shows",
                        "thumbnail_url" => "https://i.ibb.co.com/DHx73sH7/cartoon.png",
                        "upload_categories"   => collect([
                            (object) [
                                "name"          => "2025",
                                "description"   => "Cartoon TV Series for year 2025",
                                "seo_title"     => "Cartoon TV Series 2025",
                                "seo_brief"     => "Cartoon TV Series releases of 2025",
                                "seo_keywords"  => strtolower("Cartoon TV Series 2025"),
                                "thumbnail_url" => "https://i.ibb.co.com/Gftxrbs3/cartoon-2025.png",
                            ],
                        ]),
                    ],
                ]),
            ],
            (object) [
                "name"          => "Software & Application & Game",
                "description"   => "Software, Application, and game",
                "seo_title"     => "Software",
                "seo_brief"     => "Aoftware, application and game categorized by year",
                "seo_keywords"  => "software, apps, games",
                "thumbnail_url" => "https://i.ibb.co.com/R8Q2Lt4/software-application-game.png",
                "upload_categories"   => collect([
                    (object) [
                        "name"          => "Software",
                        "description"   => "Software for devices",
                        "seo_title"     => "Software",
                        "seo_brief"     => "System and device softwares organized by year",
                        "seo_keywords"  => "softwares, tools, system software",
                        "thumbnail_url" => "https://i.ibb.co.com/tMhNqkyx/software.png",
                        "upload_categories"   => collect([
                            (object) [
                                "name"          => "2025",
                                "description"   => "Software for year 2025",
                                "seo_title"     => "Software 2025",
                                "seo_brief"     => "Software releases of 2025",
                                "seo_keywords"  => strtolower("Software 2025"),
                                "thumbnail_url" => "https://i.ibb.co.com/bMQqpRGq/software-2025.png",
                            ],
                        ]),
                    ],
                    (object) [
                        "name"          => "Application",
                        "description"   => "General applications",
                        "seo_title"     => "Application",
                        "seo_brief"     => "Useful applications organized by year",
                        "seo_keywords"  => "applications, productivity",
                        "thumbnail_url" => "https://i.ibb.co.com/HLwF8bhn/application.png",
                        "upload_categories"   => collect([
                            (object) [
                                "name"          => "2025",
                                "description"   => "Application for year 2025",
                                "seo_title"     => "Application 2025",
                                "seo_brief"     => "Application releases of 2025",
                                "seo_keywords"  => strtolower("Application 2025"),
                                "thumbnail_url" => "https://i.ibb.co.com/1tBGzjcB/application-2025.png",
                            ],
                        ]),
                    ],
                    (object) [
                        "name"          => "Game",
                        "description"   => "PC and console games",
                        "seo_title"     => "Game",
                        "seo_brief"     => "Latest and classic games organized by year",
                        "seo_keywords"  => "games, pc games, console games",
                        "thumbnail_url" => "https://i.ibb.co.com/jkt3bQRC/game.png",
                        "upload_categories"   => collect([
                            (object) [
                                "name"          => "2025",
                                "description"   => "Game for year 2025",
                                "seo_title"     => "Game 2025",
                                "seo_brief"     => "Game releases of 2025",
                                "seo_keywords"  => strtolower("Game 2025"),
                                "thumbnail_url" => "https://i.ibb.co.com/Z12gMHLZ/game-2025.png",
                            ],
                        ]),
                    ],
                ]),
            ],
            (object) [
                "name"          => "Book",
                "description"   => "A wide range of books including literature, academic resources, and entertainment",
                "seo_title"     => "Books",
                "seo_brief"     => "Books organized by genre, type, and year",
                "seo_keywords"  => "books, literature, novels, textbooks, education",
                "thumbnail_url" => "https://i.ibb.co.com/8LSL1kpp/book.png",
                "upload_categories"   => collect([
                    (object) [
                        "name"          => "Fiction",
                        "description"   => "Fictional works including novels and short stories",
                        "seo_title"     => "Fiction Books",
                        "seo_brief"     => "Explore novels and stories across different genres and years",
                        "seo_keywords"  => "fiction, novels, short stories, literature",
                        "thumbnail_url" => "https://i.ibb.co.com/ccpD4k2j/fiction.png",
                    ],
                    (object) [
                        "name"          => "Non-Fiction",
                        "description"   => "Informative and real-world books across different subjects",
                        "seo_title"     => "Non-Fiction Books",
                        "seo_brief"     => "Reference, history, science, and more organized by year",
                        "seo_keywords"  => "non-fiction, history, science, biography, self-help",
                        "thumbnail_url" => "https://i.ibb.co.com/Q7BnxZ11/non-fiction.png",
                    ],
                    (object) [
                        "name"          => "Academic & Educational",
                        "description"   => "Textbooks, study guides, and research material for learning",
                        "seo_title"     => "Academic & Educational Books",
                        "seo_brief"     => "Educational books, research guides, and study resources organized by year",
                        "seo_keywords"  => "academic books, educational, textbooks, research",
                        "thumbnail_url" => "https://i.ibb.co.com/6Rb8T9QV/academic-educational.png",
                    ],
                ]),
            ],
        ]);

        foreach ($uploadCategoryCollect as $uploadCategory) {
            $this->saveRecursive(null, $uploadCategory);
        }
    }

    private function saveRecursive($parent, $uploadCategory): void
    {
        $dbUploadCategory = UploadCategory::create([
            'name'           => $uploadCategory->name,
            'description'    => $uploadCategory->description,
            'seo_title'      => $uploadCategory->seo_title,
            'seo_brief'      => $uploadCategory->seo_brief,
            'seo_keywords'   => $uploadCategory->seo_keywords,
            'is_active'      => true,
            'thumbnail_url' => $uploadCategory->thumbnail_url,
            'parent_id'      => $parent?->id ?? null,
            'created_by_id'  => 1,
        ]);
        if (!empty($uploadCategory->upload_categories)) {
            foreach ($uploadCategory->upload_categories as $child) {
                $this->saveRecursive($dbUploadCategory, $child);
            }
        }
    }
}
