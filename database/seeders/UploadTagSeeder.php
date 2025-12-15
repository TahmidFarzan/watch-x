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
            (object) ['name' => 'Action', 'description' => 'High-energy content with intense physical activity'],
            (object) ['name' => 'Adventure', 'description' => 'Exciting journeys and exploration stories'],
            (object) ['name' => 'Fantasy', 'description' => 'Magical worlds and supernatural elements'],
            (object) ['name' => 'Comedy', 'description' => 'Humorous and light-hearted entertainment'],
            (object) ['name' => 'Science-Fiction', 'description' => 'Speculative fiction based on scientific concepts'],
            (object) ['name' => 'Crime', 'description' => 'Content centered around criminal activities, investigations, and justice'],
            (object) ['name' => 'Drama', 'description' => 'Emotional and character-driven stories'],
            (object) ['name' => 'Thriller', 'description' => 'Suspenseful and tense narratives that create excitement'],
            (object) ['name' => 'Romance', 'description' => 'Content focused on love, relationships, and emotional connections'],
            (object) ['name' => 'Animation', 'description' => 'Content created using animated techniques and artwork'],
            (object) ['name' => 'Horror', 'description' => 'Frightening and suspenseful content'],
            (object) ['name' => 'Musical', 'description' => 'Content featuring songs and dance as integral elements'],
            (object) ['name' => 'Family', 'description' => 'Content suitable and enjoyable for all ages'],
            (object) ['name' => 'Mockumentary', 'description' => 'Fictional content presented in documentary format for comedic effect'],
            (object) ['name' => 'Philosophy', 'description' => 'Content exploring existential questions, ethics, and human condition'],
            (object) ['name' => 'Superhero', 'description' => 'Characters with extraordinary abilities saving the world'],
            (object) ['name' => 'Mystery', 'description' => 'Content centered around solving puzzles and uncovering secrets'],
            (object) ['name' => 'Satire', 'description' => 'Content that uses humor, irony, or exaggeration to criticize'],
            (object) ['name' => 'Surreal', 'description' => 'Dream-like content with bizarre and illogical elements'],
            (object) ['name' => 'Spy', 'description' => 'Espionage, secret agents, and undercover missions'],
            (object) ['name' => 'School', 'description' => 'Stories set in educational institutions'],
            (object) ['name' => 'Supernatural', 'description' => 'Paranormal phenomena and mystical powers'],
            (object) ['name' => 'Historical', 'description' => 'Stories based on or inspired by historical events'],
            (object) ['name' => 'Psychological', 'description' => 'Mind-bending stories exploring mental states'],
            (object) ['name' => 'Cyberpunk', 'description' => 'High-tech dystopian futures with advanced technology'],
            (object) ['name' => 'Slice of Life', 'description' => 'Everyday life experiences and ordinary situations'],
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
