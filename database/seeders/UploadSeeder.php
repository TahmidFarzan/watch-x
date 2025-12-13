<?php
namespace Database\Seeders;

use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\UploadTag;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class UploadSeeder extends Seeder
{
    public function run(): void
    {
        if (env('DB_CONNECTION') === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
            Upload::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='uploads'");
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        if (env('DB_CONNECTION') === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            Upload::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(env('DB_CONNECTION'), ['pgsql', 'sqlsrv'])) {
            Upload::truncate();
        }

        $uploadCategories = UploadCategory::orderBy('id')->get();

        foreach ($uploadCategories as $uploadCategory) {

            $records = [];

            if ($this->checkMainUploadCategory($uploadCategory, 'Animes')) {
                $records = $this->getAnimeList();
            } elseif ($this->checkMainUploadCategory($uploadCategory, 'Cartoons')) {
                $records = $this->getCartoonList();
            } elseif ($this->checkMainUploadCategory($uploadCategory, 'TV Series')) {
                $records = $this->getTvSeriesList();
            } elseif ($this->checkMainUploadCategory($uploadCategory, 'Movies')) {
                $records = $this->getMovieList();
            }

            if (! empty($records)) {
                $this->storeFromRemote($records, $uploadCategory);
            }
        }
    }

    private function storeFromRemote(array $records, UploadCategory $category): void
    {
        foreach (array_slice($records, 0, 35) as $index => $item) {

            $record = Upload::factory()->create([
                'name'                 => $item['name'],
                'brief'                => Str::limit($item['brief'] ?? '', 150),
                'description'          => $item['description'] ?? null,
                'released_date'        => $item['released_date'] ?? null,
                'is_active'            => true,
                'is_trending'          => $index >= 28,
                'upload_category_id'   => $category->id,
                'feature_image_url'    => $item['image'] ?? null,
                'social_thumbnail_url' => $item['image'] ?? null,
            ]);
            $this->synTagsJob($record);
            usleep(300000);
        }
    }

    private function synTagsJob($record): void
    {
        $tagIds = UploadTag::inRandomOrder()->take(5)->pluck('id')->toArray();
        $record->uploadTags()->sync($tagIds);
    }

    /* ===================== SOURCES ===================== */

    private function getAnimeList(): array
    {
        $response = Http::get('https://api.jikan.moe/v4/seasons/now')->json('data', []);

        return collect($response)->map(fn($a) => [
            'name'          => $a['title'],
            'brief'         => $a['synopsis'],
            'description'   => $a['synopsis'],
            'released_date' => $a['aired']['from'] ?? null,
            'image'         => $a['images']['jpg']['large_image_url'] ?? null,
        ])->toArray();
    }

    private function getCartoonList(): array
    {
        $response = Http::get('https://api.tvmaze.com/shows')->json();

        return collect($response)
            ->filter(fn($s) => in_array('Animation', $s['genres'] ?? []))
            ->map(fn($s) => [
                'name'          => $s['name'],
                'brief'         => strip_tags($s['summary'] ?? ''),
                'description'   => strip_tags($s['summary'] ?? ''),
                'released_date' => $s['premiered'] ?? null,
                'image'         => $s['image']['original'] ?? null,
            ])
            ->values()
            ->toArray();
    }

    private function getTvSeriesList(): array
    {
        $response = Http::get('https://api.tvmaze.com/shows')->json();

        return collect($response)->map(fn($s) => [
            'name'          => $s['name'],
            'brief'         => strip_tags($s['summary'] ?? ''),
            'description'   => strip_tags($s['summary'] ?? ''),
            'released_date' => $s['premiered'] ?? null,
            'image'         => $s['image']['original'] ?? null,
        ])->toArray();
    }

    private function getMovieList(): array
    {
        $titles = [
            'Inception',
            'Interstellar',
            'The Dark Knight',
            'The Dark Knight Rises',
            'Batman Begins',
            'Avatar',
            'Avatar: The Way of Water',
            'Titanic',
            'The Matrix',
            'The Matrix Reloaded',
            'The Matrix Revolutions',
            'Gladiator',
            'The Lord of the Rings: The Fellowship of the Ring',
            'The Lord of the Rings: The Two Towers',
            'The Lord of the Rings: The Return of the King',
            "Harry Potter and the Philosopher's Stone",
            'Harry Potter and the Chamber of Secrets',
            'Harry Potter and the Prisoner of Azkaban',
            'The Shawshank Redemption',
            'Forrest Gump',
            'Fight Club',
            'Pulp Fiction',
            'The Godfather',
            'The Godfather Part II',
            'The Avengers',
            'Avengers: Age of Ultron',
            'Avengers: Infinity War',
            'Avengers: Endgame',
            'Jurassic Park',
            'The Lion King',
            'Toy Story',
            'Toy Story 2',
            'Toy Story 3',
            'Pirates of the Caribbean: The Curse of the Black Pearl',
            'Star Wars: Episode IV - A New Hope',
        ];

        return collect($titles)->map(function ($title) {
            $page = Http::get(
                'https://en.wikipedia.org/api/rest_v1/page/summary/' . urlencode($title)
            )->json();

            return [
                'name'          => $page['title'] ?? $title,
                'brief'         => $page['extract'] ?? null,
                'description'   => $page['extract'] ?? null,
                'released_date' => null,
                'image'         => $page['originalimage']['source'] ?? null,
            ];
        })->toArray();
    }

    private function checkMainUploadCategory($uploadCategory, $matchFor): bool
    {
        if (! $uploadCategory) {
            return false;
        }

        if ($uploadCategory->name == $matchFor) {
            return true;
        }

        return $uploadCategory->parent_id
            ? $this->checkMainUploadCategory($uploadCategory->parent, $matchFor)
            : false;
    }
}
