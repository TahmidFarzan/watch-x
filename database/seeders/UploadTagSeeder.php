<?php

namespace Database\Seeders;

use App\Models\UploadTag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UploadTagSeeder extends Seeder
{
    public function run(): void
    {
        if (config("database.default") === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
            UploadTag::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='upload_tags'");
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        if (config("database.default") === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            UploadTag::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(config("database.default"), ['pgsql', 'sqlsrv'])) {
            UploadTag::truncate();
        }

        $uploadTags = collect([
            (object) ['name' => 'New Release', 'description' => 'Recently released movies and episodes'],
            (object) ['name' => 'Now Trending', 'description' => 'Currently trending across the platform'],
            (object) ['name' => 'Top Rated', 'description' => 'Highest rated movies and series'],
            (object) ['name' => 'Popular This Week', 'description' => 'Most-watched uploads this week'],
            (object) ['name' => 'Editor’s Choice', 'description' => 'Handpicked content recommended by our editors'],
            (object) ['name' => 'Blockbuster', 'description' => 'Big-hit movies loved by audiences worldwide'],
            (object) ['name' => 'New Episode', 'description' => 'Fresh episodes added from ongoing series'],
            (object) ['name' => 'Award Winning', 'description' => 'Movies and shows that won major awards'],
            (object) ['name' => 'Anime Spotlight', 'description' => 'Top anime series and movies to watch now'],
            (object) ['name' => 'Most Watched', 'description' => 'Most viewed content across all categories'],
            (object) ['name' => 'Coming Soon', 'description' => 'Upcoming releases to watch out for'],
            (object) ['name' => 'Fan Favorite', 'description' => 'Highly loved content recommended by fans'],
            (object) ['name' => 'Exclusive', 'description' => 'Content available only on our platform'],
            (object) ['name' => 'Classic Collection', 'description' => 'Iconic movies and series from the past'],
            (object) ['name' => 'Family Friendly', 'description' => 'Safe and entertaining content for families'],
            (object) ['name' => 'Action Packed', 'description' => 'High-energy action movies and shows'],
            (object) ['name' => 'Romantic Picks', 'description' => 'Top romantic movies and dramas'],
            (object) ['name' => 'Comedy Zone', 'description' => 'Best comedy content to make you laugh'],
            (object) ['name' => 'Horror Night', 'description' => 'Scary movies and thrillers for horror fans'],
            (object) ['name' => 'Documentary', 'description' => 'In-depth documentaries on various topics'],
        ]);

        $user = User::where("id", 1)->first() ?? null;

        foreach ($uploadTags as $tagData) {
            UploadTag::create([
                'name'          => $tagData->name,
                'brief'         => $tagData->description,
                'description'   => $tagData->description,
                'seo_title'     => $tagData->name,
                'seo_brief'     => $tagData->description,
                'seo_keywords'  => strtolower($tagData->name),
                'is_active'     => true,
                'created_by_id' => $user?->id ?? "1",
            ]);
        }
    }
}
