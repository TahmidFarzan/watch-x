<?php
namespace Database\Seeders;

use App\Models\Upload;
use App\Models\UploadCategory;
use App\Models\UploadDownloadLink;
use App\Models\UploadDownloadResolution;
use App\Models\UploadTag;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class UploadSeeder extends Seeder
{
    public function run(): void
    {
        if (env('DB_CONNECTION') === 'sqlite') {
            DB::statement('PRAGMA foreign_keys = OFF;');
            Upload::query()->delete();
            UploadDownloadLink::query()->delete();
            DB::statement("DELETE FROM sqlite_sequence WHERE name='uploads'");
            DB::statement("DELETE FROM sqlite_sequence WHERE name='upload_download_links'");
            DB::statement('PRAGMA foreign_keys = ON;');
        }

        if (env('DB_CONNECTION') === 'mysql') {
            DB::statement('SET FOREIGN_KEY_CHECKS=0;');
            Upload::truncate();
            UploadDownloadLink::truncate();
            DB::statement('SET FOREIGN_KEY_CHECKS=1;');
        }

        if (in_array(env('DB_CONNECTION'), ['pgsql', 'sqlsrv'])) {
            Upload::truncate();
            UploadDownloadLink::truncate();
        }

        $uploadCategories = UploadCategory::orderBy('id')->get();

        foreach ($uploadCategories as $uploadCategory) {

            $uploadData = collect();

            if ($this->checkMainUploadCategory($uploadCategory, 'Animes')) {
                $uploadData = $this->getAnimeList();
            } elseif ($this->checkMainUploadCategory($uploadCategory, 'Cartoons')) {
                $uploadData = $this->getCartoonList();
            } elseif ($this->checkMainUploadCategory($uploadCategory, 'TV Series')) {
                $uploadData = $this->getTvSeriesList();
            } elseif ($this->checkMainUploadCategory($uploadCategory, 'Movies')) {
                $uploadData = $this->getMovieList();
            }

            if ($uploadData->isNotEmpty()) {
                $this->storeFromRemote($uploadCategory, $uploadData);
            }
        }
    }

    private function storeFromRemote(UploadCategory $uploadCategory, $uploadData): void
    {
        $endDate   = now();
        $startDate = now()->subMonths(3);
        foreach ($uploadData as $perUploadData) {
            $releaseDate     = Carbon::parse($perUploadData->released_date);
            $isWithin3Months = $releaseDate->between($startDate, $endDate) ?? false;

            $upload = Upload::factory()->create([
                'name'                 => $perUploadData->name,
                'brief'                => Str::limit($perUploadData->brief, 150),
                'description'          => $perUploadData->description,
                'released_date'        => $perUploadData->released_date,
                'is_active'            => true,
                'is_trending'          => $isWithin3Months,
                'upload_category_id'   => $uploadCategory->id,
                'feature_image_url'    => $perUploadData->image_url,
                'social_thumbnail_url' => $perUploadData->image_url,
            ]);

            $this->generateDownloadLink($upload, $perUploadData->video_url);
            $this->synTagsJob($upload);
        }
    }

    private function synTagsJob($record, $geners=null): void
    {
        $tagIds = UploadTag::inRandomOrder()->take(5)->pluck('id')->toArray();
        $record->uploadTags()->sync($tagIds);
    }

    private function generateDownloadLink(Upload $upload, $url): void
    {
        $uploadDownloadResolutions = UploadDownloadResolution::orderBy("id", "desc")->get();
        foreach ($uploadDownloadResolutions as $uploadDownloadResolution) {
            UploadDownloadLink::factory()->create([
                "upload_id"                     => $upload?->id,
                "upload_download_resolution_id" => $uploadDownloadResolution?->id,
                "url"                           => $url,
            ]);
        }
    }

    private function checkMainUploadCategory($uploadCategory, $matchFor): bool
    {
        if (! $uploadCategory) {
            return false;
        }

        if (Str::studly($uploadCategory->name) === Str::studly($matchFor)) {
            return true;
        }

        return $uploadCategory->parent_id
            ? $this->checkMainUploadCategory($uploadCategory->parent, $matchFor)
            : false;
    }

    public static function getAnimeList()
    {
        return collect([
            // Oldest first
            (object) [
                'name'          => 'Cowboy Bebop',
                'brief'         => 'Bounty hunters travel through space chasing criminals.',
                'released_date' => '1998-04-03',
                'image_url'     => 'https://static.wikia.nocookie.net/toonami/images/5/5c/Bebop_DVD.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=OhNwckCLzis',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 26</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.8/10</li>
                    <li><strong>Year:</strong> 1998</li>
                    <li><strong>Season:</strong> Spring</li>
                    <li><strong>Genres:</strong> Action, Adventure, Science-Fiction</li>
                </ul>
                <hr>
                <p>Spike Spiegel and his crew hunt bounties across the solar system.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/OhNwckCLzis"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Hunter x Hunter (2011)',
                'brief'         => 'A young boy searches for his missing father.',
                'released_date' => '2011-10-02',
                'image_url'     => 'https://www.bluedogposters.com.au/cdn/shop/files/hunter_1400x.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=d6kBeJjTGnY',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 148</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 9.0/10</li>
                    <li><strong>Year:</strong> 2011</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Action, Adventure, Fantasy</li>
                </ul>
                <hr>
                <p>Gon Freecss becomes a Hunter to find his father and experience adventure.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/d6kBeJjTGnY"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Attack on Titan',
                'brief'         => 'Humanity fights for survival against giant Titans.',
                'released_date' => '2013-04-07',
                'image_url'     => 'https://images.pcgamingwiki.com/6/6e/Attack_on_Titan_-_cover.png',
                'video_url'     => 'https://www.youtube.com/watch?v=LV-nazLVmgo',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 87</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 9.1/10</li>
                    <li><strong>Year:</strong> 2013</li>
                    <li><strong>Season:</strong> Spring</li>
                    <li><strong>Genres:</strong> Action, Drama, Fantasy</li>
                </ul>
                <hr>
                <p>After his hometown is destroyed, Eren Yeager vows to eliminate the Titans.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/LV-nazLVmgo"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Haikyuu!!',
                'brief'         => 'A short high school student dreams of becoming a volleyball ace.',
                'released_date' => '2014-04-06',
                'image_url'     => 'https://static.wikia.nocookie.net/haikyuu/images/f/f8/Decisive_Battle_at_the_Garbage_Dump_2.jpeg',
                'video_url'     => 'https://www.youtube.com/watch?v=JOGp2c7-cKc',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 85</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.4/10</li>
                    <li><strong>Year:</strong> 2014</li>
                    <li><strong>Season:</strong> Spring</li>
                    <li><strong>Genres:</strong> Sports, Comedy, Drama</li>
                </ul>
                <hr>
                <p>Shoyo Hinata joins his school\'s volleyball team to become like his idol.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/JOGp2c7-cKc"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Parasyte: The Maxim',
                'brief'         => "A high school student's hand is taken over by an alien parasite.",
                'released_date' => '2014-10-09',
                'image_url'     => 'https://static.wikia.nocookie.net/kiseijuu/images/8/89/Kiseijuu_Anime_Poster.png',
                'video_url'     => 'https://www.youtube.com/watch?v=rj63TDpaBWk',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 24</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.3/10</li>
                    <li><strong>Year:</strong> 2014</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Action, Horror, Science-Fiction</li>
                </ul>
                <hr>
                <p>Shinichi Izumi and his parasitic partner fight other parasites invading Earth.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/rj63TDpaBWk"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'One Punch Man',
                'brief'         => 'A hero who can defeat any opponent with a single punch.',
                'released_date' => '2015-10-05',
                'image_url'     => 'https://i.namu.wiki/i/1wt7jd9Hyyu37WNsgklY4xGXsUYmk_t1ARRAzoYBxMReFb3PRzHMNahGuOBiAUiBFukB8fCOLPDvTizeGDfrPZ6fjnraJ9VsDHjAUYIHM6Wig9pkHtBSoixvUS_UAEJu71krm8rJDFdsj-jrb4mxDw.webp',
                'video_url'     => 'https://www.youtube.com/watch?v=YUH1mfV3IEU',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 24</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.7/10</li>
                    <li><strong>Year:</strong> 2015</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Action, Comedy, Superhero</li>
                </ul>
                <hr>
                <p>Saitama, a hero who can defeat any enemy with one punch, seeks worthy opponents.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/YUH1mfV3IEU"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'My Hero Academia',
                'brief'         => 'A quirkless boy inherits powers to become the greatest hero.',
                'released_date' => '2016-04-03',
                'image_url'     => 'https://static.wikia.nocookie.net/bokunoheroacademia/images/6/68/Season_1_Poster_2.png',
                'video_url'     => 'https://www.youtube.com/watch?v=FwE87GX3dEc',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 138+</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.4/10</li>
                    <li><strong>Year:</strong> 2016</li>
                    <li><strong>Season:</strong> Spring</li>
                    <li><strong>Genres:</strong> Action, Superhero, School</li>
                </ul>
                <hr>
                <p>Izuku Midoriya enrolls in U.A. High School to become the next Symbol of Peace.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/FwE87GX3dEc"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Mob Psycho 100',
                'brief'         => 'A powerful psychic tries to live a normal life.',
                'released_date' => '2016-07-12',
                'image_url'     => 'https://static0.srcdn.com/wordpress/wp-content/uploads/2025/06/03172277_poster_w780.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=nTze7vAdRpM',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 37</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.5/10</li>
                    <li><strong>Year:</strong> 2016</li>
                    <li><strong>Season:</strong> Summer</li>
                    <li><strong>Genres:</strong> Action, Comedy, Supernatural</li>
                </ul>
                <hr>
                <p>Shigeo Kageyama suppresses his overwhelming psychic powers to avoid trouble.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/nTze7vAdRpM"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Made in Abyss',
                'brief'         => 'Children explore a mysterious, dangerous abyss.',
                'released_date' => '2017-07-07',
                'image_url'     => 'https://static.wikia.nocookie.net/madeinabyss/images/c/c8/Season_1_Key_Visual_1_JP.jpeg',
                'video_url'     => 'https://www.youtube.com/watch?v=kqBNQEUI8dM',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 25</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.7/10</li>
                    <li><strong>Year:</strong> 2017</li>
                    <li><strong>Season:</strong> Summer</li>
                    <li><strong>Genres:</strong> Adventure, Drama, Fantasy</li>
                </ul>
                <hr>
                <p>Riko and Reg descend into the Abyss to find Riko\'s mother.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/kqBNQEUI8dM"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Vinland Saga',
                'brief'         => "A Viking seeks revenge for his father's death.",
                'released_date' => '2019-07-08',
                'image_url'     => 'https://static.tvtropes.org/pmwiki/pub/images/vinland_saga_anime.png',
                'video_url'     => 'https://www.youtube.com/watch?v=Ph50sNkApVM',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 48</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.8/10</li>
                    <li><strong>Year:</strong> 2019</li>
                    <li><strong>Season:</strong> Summer</li>
                    <li><strong>Genres:</strong> Action, Adventure, Historical</li>
                </ul>
                <hr>
                <p>Thorfinn follows the man who killed his father to seek revenge in the Viking world.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/Ph50sNkApVM"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Demon Slayer: Kimetsu no Yaiba',
                'brief'         => 'A kind-hearted boy becomes a demon slayer to save his sister.',
                'released_date' => '2019-04-06',
                'image_url'     => 'http://demonslayer-anime.com/portal/assets/img/img_kv_2.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=x7uLutVRBfI',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 55+</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.7/10</li>
                    <li><strong>Year:</strong> 2019</li>
                    <li><strong>Season:</strong> Spring</li>
                    <li><strong>Genres:</strong> Action, Adventure, Fantasy</li>
                </ul>
                <hr>
                <p>Tanjiro Kamado becomes a demon slayer to find a cure for his sister who has been turned into a demon.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/x7uLutVRBfI"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Jujutsu Kaisen',
                'brief'         => 'A high school student fights curses after swallowing a powerful cursed object.',
                'released_date' => '2020-10-03',
                'image_url'     => 'https://static.wikia.nocookie.net/jujutsu-kaisen/images/8/88/Anime_Key_Visual_2.png',
                'video_url'     => 'https://www.youtube.com/watch?v=pkKu9hLT-t8',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 47+</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.6/10</li>
                    <li><strong>Year:</strong> 2020</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Action, Supernatural, Fantasy</li>
                </ul>
                <hr>
                <p>Yuji Itadori joins a secret organization of Jujutsu Sorcerers to exorcise curses.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/pkKu9hLT-t8"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Tokyo Revengers',
                'brief'         => 'A loser time-leaps to save his ex-girlfriend from death.',
                'released_date' => '2021-04-11',
                'image_url'     => 'https://static.wikia.nocookie.net/tokyo-revengers/images/e/e1/Tokyo_Revengers_Anime_Key_Visual_2.1.png',
                'video_url'     => 'https://www.youtube.com/watch?v=Fwyc8XhXVSA',
                'description'   => "
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 37</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 7.9/10</li>
                    <li><strong>Year:</strong> 2021</li>
                    <li><strong>Season:</strong> Spring</li>
                    <li><strong>Genres:</strong> Action, Drama, Supernatural</li>
                </ul>
                <hr>
                <p>Takemichi Hanagaki travels back in time to prevent his girlfriend's death.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width='100%' height='400'
                    src='https://www.youtube.com/embed/Fwyc8XhXVSA'
                    frameborder='0' allow='accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture' allowfullscreen>
                </iframe>
            ",
            ],

            (object) [
                'name'          => 'Mushoku Tensei: Jobless Reincarnation',
                'brief'         => 'A man reincarnates in a fantasy world with his memories intact.',
                'released_date' => '2021-01-11',
                'image_url'     => 'https://static.wikia.nocookie.net/mushokutensei/images/6/68/LN_Vol_1_JP.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=M-3YqJA6UlM',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 37+</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.4/10</li>
                    <li><strong>Year:</strong> 2021</li>
                    <li><strong>Season:</strong> Winter</li>
                    <li><strong>Genres:</strong> Adventure, Drama, Fantasy</li>
                </ul>
                <hr>
                <p>Rudeus Greyrat makes the most of his new life in a magical world.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/M-3YqJA6UlM"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Chainsaw Man',
                'brief'         => 'A poor young man becomes a devil hunter with chainsaw powers.',
                'released_date' => '2022-10-12',
                'image_url'     => 'https://schedule.arena.ch/__images/artwork/1022341.ch_de.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=GJ1jrCnm-t8',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 12</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.5/10</li>
                    <li><strong>Year:</strong> 2022</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Action, Horror, Supernatural</li>
                </ul>
                <hr>
                <p>Denji merges with his pet devil Pochita and becomes Chainsaw Man to pay off his debts.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/GJ1jrCnm-t8"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Cyberpunk: Edgerunners',
                'brief'         => 'A street kid becomes an edgerunner in Night City.',
                'released_date' => '2022-09-13',
                'image_url'     => 'https://assetsio.gnwcdn.com/Cyberpunk-Edgerunners_VathHsL.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=JtqIas3bYhg',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 10</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.5/10</li>
                    <li><strong>Year:</strong> 2022</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Action, Science-Fiction, Cyberpunk</li>
                </ul>
                <hr>
                <p>David Martinez becomes a mercenary outlaw in Night City to survive.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/JtqIas3bYhg"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Blue Lock',
                'brief'         => "Striker candidates compete to become Japan's next star forward.",
                'released_date' => '2022-10-09',
                'image_url'     => 'https://image.tmdb.org/t/p/original/sTDTy73OYmKY51EK94Mc6AxogzR.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=IVsII3dLbWc',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 24</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.3/10</li>
                    <li><strong>Year:</strong> 2022</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Sports, Psychological, Thriller</li>
                </ul>
                <hr>
                <p>Yoichi Isagi joins a project to create the world\'s greatest egotist striker.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/IVsII3dLbWc"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => "Frieren: Beyond Journey's End",
                'brief'         => 'An elf mage reflects on life after her adventuring party.',
                'released_date' => '2023-09-29',
                'image_url'     => 'https://mediaproxy.tvtropes.org/width/1200/https://static.tvtropes.org/pmwiki/pub/images/frieren7.png',
                'video_url'     => 'https://www.youtube.com/watch?v=Iwr1aLEDpe4',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 28</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 9.1/10</li>
                    <li><strong>Year:</strong> 2023</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Adventure, Drama, Fantasy</li>
                </ul>
                <hr>
                <p>Frieren embarks on a journey to understand humanity after her companions pass away.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/Iwr1aLEDpe4"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            // Latest releases (2025) - Updated with verified working trailers/teasers
            (object) [
                'name'          => 'The Rising of the Shield Hero Season 4',
                'brief'         => 'Naofumi continues to protect his world from waves of catastrophe.',
                'released_date' => '2025-08-08',
                'image_url'     => 'https://image.tmdb.org/t/p/original/yjq2n0agGJfmZQ9NpbYIhuBofcq.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=UML6cYPzcAo',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 12</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 7.8/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Summer</li>
                    <li><strong>Genres:</strong> Action, Adventure, Fantasy</li>
                </ul>
                <hr>
                <p>Naofumi faces new threats as the waves grow more powerful and frequent.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/UML6cYPzcAo"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Overlord Season 5',
                'brief'         => 'Ainz Ooal Gown continues his conquest of the New World.',
                'released_date' => '2025-08-22',
                'image_url'     => 'https://image.tmdb.org/t/p/original/K8ZUjxaj9F0t3AwJDz8ypzBynM.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=gg5uZ56VmAo',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 13</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.2/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Summer</li>
                    <li><strong>Genres:</strong> Action, Adventure, Fantasy</li>
                </ul>
                <hr>
                <p>Ainz expands the Sorcerer Kingdom while dealing with political intrigue and new enemies.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/gg5uZ56VmAo"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Re:Zero Season 3',
                'brief'         => 'Subaru Natsuki continues his struggle with the Return by Death ability.',
                'released_date' => '2025-09-05',
                'image_url'     => 'https://image.tmdb.org/t/p/original/aRwmcX36r1ZpR5Xq5mmFcpUDQ8J.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=lXs3yIc_2CU',
                'description'   => "
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 12</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.7/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Drama, Fantasy, Psychological</li>
                </ul>
                <hr>
                <p>Subaru faces the Witch Cult's Sin Archbishops in the Kingdom of Lugunica.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width='100%' height='400'
                    src='https://www.youtube.com/embed/lXs3yIc_2CU'
                    frameborder='0' allow='accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture' allowfullscreen>
                </iframe>
            ",
            ],

            (object) [
                'name'          => 'That Time I Got Reincarnated as a Slime Season 4',
                'brief'         => 'Rimuru Tempest continues to build his monster nation.',
                'released_date' => '2025-09-19',
                'image_url'     => 'https://image.tmdb.org/t/p/original/pzujcdPAoH361NObVrtbA7zACE7.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=IikTjpZoM6Y',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 12</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.5/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Action, Adventure, Fantasy</li>
                </ul>
                <hr>
                <p>Rimuru faces the Eastern Empire while continuing to develop Tempest Federation.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/IikTjpZoM6Y"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'One Piece: Egghead Arc',
                'brief'         => 'The Straw Hat Pirates arrive at the futuristic island of Egghead.',
                'released_date' => '2025-10-03',
                'image_url'     => 'https://image.tmdb.org/t/p/original/cMD9Ygz11zjJzAovURpO75Qg7rT.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=YJ34bLwtVUM',
                'description'   => "
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> Ongoing</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.9/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Action, Adventure, Fantasy</li>
                </ul>
                <hr>
                <p>Luffy and his crew explore Dr. Vegapunk's laboratory island and uncover World Government secrets.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width='100%' height='400'
                    src='https://www.youtube.com/embed/YJ34bLwtVUM'
                    frameborder='0' allow='accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture' allowfullscreen>
                </iframe>
            ",
            ],

            (object) [
                'name'          => 'Classroom of the Elite Season 4',
                'brief'         => 'Kiyotaka Ayanokōji continues manipulating his classmates in the Advanced Nurturing High School.',
                'released_date' => '2025-10-10',
                'image_url'     => 'https://image.tmdb.org/t/p/original/yuHanbUUIv2UWRxxQFt9n8jtmOJ.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=PI3rsW8j_xM',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 13</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.4/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Drama, Psychological, School</li>
                </ul>
                <hr>
                <p>Ayanokōji faces new challenges as Class D aims for promotion to Class A.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/PI3rsW8j_xM"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Bleach: Thousand-Year Blood War - The Conflict',
                'brief'         => 'The final battle between the Soul Reapers and the Quincy reaches its climax.',
                'released_date' => '2025-10-17',
                'image_url'     => 'https://image.tmdb.org/t/p/original/rFN7h3SKGNYFSYWwb4WkzkAOXhW.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=KPL8K8Rfyxc',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 13</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 9.0/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Action, Adventure, Supernatural</li>
                </ul>
                <hr>
                <p>Ichigo and his allies face Yhwach and the Sternritter in the final battles of the war.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/KPL8K8Rfyxc"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            // Last record: Most recent release (October 2025)
            (object) [
                'name'          => 'Spy x Family Season 3',
                'brief'         => 'A spy, an assassin, and a telepath maintain their pretend family for a mission.',
                'released_date' => '2025-10-24',
                'image_url'     => 'https://image.tmdb.org/t/p/original/7NAvPYPAu7MeHwP8E9sn81PqsRh.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=5ASJJI_RkiA',
                'description'   => '
                <h3>Anime Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 12</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.8/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Action, Comedy, Slice of Life</li>
                </ul>
                <hr>
                <p>As Operation Strix continues, Loid Forger must maintain his pretend family while new challenges arise.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/5ASJJI_RkiA"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],
        ]);
    }

    private function getCartoonList()
    {
        return collect([
            // Oldest first
            (object) [
                'name'          => "Dexter's Laboratory",
                'brief'         => 'A child genius conducts experiments in his secret laboratory.',
                'released_date' => '1996-04-27',
                'image_url'     => 'https://static.tvtropes.org/pmwiki/pub/images/dexterslab_3.png',
                'video_url'     => 'https://www.youtube.com/watch?v=Ya3Q9OLk25g',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 78</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.0/10</li>
                    <li><strong>Year:</strong> 1996</li>
                    <li><strong>Season:</strong> Spring</li>
                    <li><strong>Genres:</strong> Comedy, Science-Fiction</li>
                </ul>
                <hr>
                <p>Dexter is a boy genius with a secret laboratory where he creates inventions.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/Ya3Q9OLk25g"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'South Park',
                'brief'         => 'Four boys experience bizarre adventures in a Colorado town.',
                'released_date' => '1997-08-13',
                'image_url'     => 'https://static.wikia.nocookie.net/spsot/images/9/91/Phone_Destroyer_screen.png',
                'video_url'     => 'https://www.youtube.com/watch?v=qRJogSKK-3U',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 300+</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.7/10</li>
                    <li><strong>Year:</strong> 1997</li>
                    <li><strong>Season:</strong> Summer</li>
                    <li><strong>Genres:</strong> Comedy, Satire</li>
                </ul>
                <hr>
                <p>The series follows the adventures of four boys in the fictional town of South Park.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/qRJogSKK-3U"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'The Powerpuff Girls',
                'brief'         => 'Three superpowered kindergarten-aged girls protect their city from villains.',
                'released_date' => '1998-11-18',
                'image_url'     => 'https://static.wikia.nocookie.net/iepfanon/images/d/d2/The_Powerpuff_Girls_2016_poster.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=f7MiaSr-0ug',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 78</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 7.9/10</li>
                    <li><strong>Year:</strong> 1998</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Action, Comedy, Superhero</li>
                </ul>
                <hr>
                <p>Blossom, Bubbles, and Buttercup use their powers to protect Townsville from evil.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/f7MiaSr-0ug"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Family Guy',
                'brief'         => 'A dysfunctional family navigates life in Quahog, Rhode Island.',
                'released_date' => '1999-01-31',
                'image_url'     => 'https://static.telepedia.net/newqualitipediawiki/thumb/8/8c/FamilyGuyS8.jpg/426px-FamilyGuyS8.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=FV3359nKpNM',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 400+</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 7.8/10</li>
                    <li><strong>Year:</strong> 1999</li>
                    <li><strong>Season:</strong> Winter</li>
                    <li><strong>Genres:</strong> Comedy, Satire</li>
                </ul>
                <hr>
                <p>The series centers on the Griffins, a family consisting of parents and three children.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/FV3359nKpNM"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Futurama',
                'brief'         => 'A pizza delivery boy is cryogenically frozen and wakes up in the 31st century.',
                'released_date' => '1999-03-28',
                'image_url'     => 'https://static.wikia.nocookie.net/iepfanon/images/0/08/Futurama_-_poster_%28English%29.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=ZHN5Lg0SJyI',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 150</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.5/10</li>
                    <li><strong>Year:</strong> 1999</li>
                    <li><strong>Season:</strong> Spring</li>
                    <li><strong>Genres:</strong> Comedy, Science-Fiction</li>
                </ul>
                <hr>
                <p>Philip Fry is cryogenically frozen and wakes up 1000 years later in New New York.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/ZHN5Lg0SJyI"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Courage the Cowardly Dog',
                'brief'         => 'A timid dog protects his elderly owners from supernatural threats.',
                'released_date' => '1999-11-12',
                'image_url'     => 'https://static.telepedia.net/newqualitipediawiki/0/05/Courage_the_Cowardly_Dog.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=zxz5_OlpbUI',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 52</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.6/10</li>
                    <li><strong>Year:</strong> 1999</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Comedy, Horror, Surreal</li>
                </ul>
                <hr>
                <p>Courage must overcome his fears to protect Muriel and Eustace from monsters.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/zxz5_OlpbUI"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'The Fairly OddParents',
                'brief'         => 'A boy with miserable parents gets fairy godparents who grant his wishes.',
                'released_date' => '2001-03-30',
                'image_url'     => 'https://static.wikia.nocookie.net/nickelodeon/images/a/a0/Fairly_OddParents_Title_Card.jpeg',
                'video_url'     => 'https://www.youtube.com/watch?v=no8vgXg_rlw',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 172</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 7.2/10</li>
                    <li><strong>Year:</strong> 2001</li>
                    <li><strong>Season:</strong> Spring</li>
                    <li><strong>Genres:</strong> Comedy, Fantasy</li>
                </ul>
                <hr>
                <p>Timmy Turner is granted fairy godparents who can make his wishes come true.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/no8vgXg_rlw"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Samurai Jack',
                'brief'         => 'A samurai is thrown into a dystopian future and must find his way home.',
                'released_date' => '2001-08-10',
                'image_url'     => 'https://static.wikia.nocookie.net/iepfanon/images/7/79/Samurai_Jack_-_Poster.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=sBlh6g0X5wA',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 62</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.5/10</li>
                    <li><strong>Year:</strong> 2001</li>
                    <li><strong>Season:</strong> Summer</li>
                    <li><strong>Genres:</strong> Action, Adventure, Fantasy</li>
                </ul>
                <hr>
                <p>Jack is sent to the future by an evil demon and must find a way back to his own time.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/sBlh6g0X5wA"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Teen Titans',
                'brief'         => 'Five teenage superheroes fight crime and face personal challenges.',
                'released_date' => '2003-07-19',
                'image_url'     => 'https://static.wikia.nocookie.net/iepfanon/images/e/e8/Teen_Titans_-_Poster.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=yL75mtNZ6PA',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 65</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.1/10</li>
                    <li><strong>Year:</strong> 2003</li>
                    <li><strong>Season:</strong> Summer</li>
                    <li><strong>Genres:</strong> Action, Adventure, Superhero</li>
                </ul>
                <hr>
                <p>Robin, Starfire, Cyborg, Raven, and Beast Boy form a team of teenage superheroes.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/yL75mtNZ6PA"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Danny Phantom',
                'brief'         => 'A teenager gains ghost powers and becomes a superhero.',
                'released_date' => '2004-04-03',
                'image_url'     => 'https://images.shoutwiki.com/drawnfeet/f/fc/Danny_Phantom_cover_.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=gO_xfruuY2k',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 53</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 7.8/10</li>
                    <li><strong>Year:</strong> 2004</li>
                    <li><strong>Season:</strong> Spring</li>
                    <li><strong>Genres:</strong> Action, Adventure, Superhero</li>
                </ul>
                <hr>
                <p>Danny Fenton becomes half-ghost after an accident and fights ghostly threats.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/gO_xfruuY2k"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'The Boondocks',
                'brief'         => 'Two brothers move to the suburbs with their cantankerous grandfather.',
                'released_date' => '2005-11-06',
                'image_url'     => 'https://static.wikia.nocookie.net/iepfanon/images/4/4f/The_Boondocks_-_Poster.png',
                'video_url'     => 'https://www.youtube.com/watch?v=r6GRGEw7P9I',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 55</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.4/10</li>
                    <li><strong>Year:</strong> 2005</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Comedy, Satire, Drama</li>
                </ul>
                <hr>
                <p>Huey and Riley Freeman experience culture shock when they move to the suburbs.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/r6GRGEw7P9I"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Archer',
                'brief'         => 'A dysfunctional spy agency navigates dangerous missions and office politics.',
                'released_date' => '2009-09-17',
                'image_url'     => 'https://bleedingcool.com/wp-content/uploads/2023/10/F9KbqwxaAAAqE9a.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=WIfnM9ntFc8',
                'description'   => "
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 140+</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.6/10</li>
                    <li><strong>Year:</strong> 2009</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Action, Comedy, Spy</li>
                </ul>
                <hr>
                <p>Sterling Archer is the world's most dangerous spy working for an intelligence agency.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width='100%' height='400'
                    src='https://www.youtube.com/embed/WIfnM9ntFc8'
                    frameborder='0' allow='accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture' allowfullscreen>
                </iframe>
            ",
            ],

            (object) [
                'name'          => 'Adventure Time',
                'brief'         => 'A boy and his magical dog have adventures in the post-apocalyptic Land of Ooo.',
                'released_date' => '2010-04-05',
                'image_url'     => 'https://static.wikia.nocookie.net/iepfanon/images/c/c4/Adventure_Time_-_poster_%28English%29.jpeg',
                'video_url'     => 'https://www.youtube.com/watch?v=DRaLQ3kKz_k',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 283</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.6/10</li>
                    <li><strong>Year:</strong> 2010</li>
                    <li><strong>Season:</strong> Spring</li>
                    <li><strong>Genres:</strong> Adventure, Comedy, Fantasy</li>
                </ul>
                <hr>
                <p>Finn the Human and Jake the Dog explore the magical Land of Ooo and battle evil.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/DRaLQ3kKz_k"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Regular Show',
                'brief'         => 'Two friends work as groundskeepers at a park and encounter surreal adventures.',
                'released_date' => '2010-09-06',
                'image_url'     => 'https://static.wikia.nocookie.net/iepfanon/images/c/c8/Regular_Show_-_poster.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=Mm-Zc1_I1_8',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 261</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.4/10</li>
                    <li><strong>Year:</strong> 2010</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Adventure, Comedy, Surreal</li>
                </ul>
                <hr>
                <p>Mordecai and Rigby are best friends who work at a park and get into bizarre situations.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/Mm-Zc1_I1_8"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => "Bob's Burgers",
                'brief'         => 'A family runs a hamburger restaurant while dealing with everyday life.',
                'released_date' => '2011-01-09',
                'image_url'     => 'https://static.wikia.nocookie.net/vsbattles/images/0/05/Bob%27s_Burgers_show_image.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=GDcOfvVVyzE',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 250+</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 7.8/10</li>
                    <li><strong>Year:</strong> 2011</li>
                    <li><strong>Season:</strong> Winter</li>
                    <li><strong>Genres:</strong> Comedy, Family</li>
                </ul>
                <hr>
                <p>Bob Belcher runs his dream restaurant with his wife and three kids.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/GDcOfvVVyzE"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Gravity Falls',
                'brief'         => 'Twins uncover supernatural mysteries in a mysterious Oregon town.',
                'released_date' => '2012-06-15',
                'image_url'     => 'https://static.wikia.nocookie.net/iepfanon/images/0/07/Gravity_Falls_-_poster.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=yfUDIPUETUg',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 40</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.9/10</li>
                    <li><strong>Year:</strong> 2012</li>
                    <li><strong>Season:</strong> Summer</li>
                    <li><strong>Genres:</strong> Adventure, Comedy, Mystery</li>
                </ul>
                <hr>
                <p>Dipper and Mabel Pines spend summer with their great-uncle Stan in the mysterious Gravity Falls.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/yfUDIPUETUg"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Rick and Morty',
                'brief'         => 'A mad scientist and his grandson go on interdimensional adventures.',
                'released_date' => '2013-12-02',
                'image_url'     => 'https://static.tvmaze.com/uploads/images/original_untouched/1/3603.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=ySYnTO7leqI',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 70+</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.7/10</li>
                    <li><strong>Year:</strong> 2013</li>
                    <li><strong>Season:</strong> Winter</li>
                    <li><strong>Genres:</strong> Adventure, Comedy, Science-Fiction</li>
                </ul>
                <hr>
                <p>Rick is a mad scientist who drags his grandson Morty on dangerous adventures across the universe.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/ySYnTO7leqI"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Steven Universe',
                'brief'         => 'A boy with magical powers protects the universe with his friends.',
                'released_date' => '2013-11-04',
                'image_url'     => 'https://static.wikia.nocookie.net/warner-bros-entertainment/images/7/7e/Steven_Universe-_The_Movie_Poster.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=uGBTUdTMubs',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 160</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.2/10</li>
                    <li><strong>Year:</strong> 2013</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Adventure, Comedy, Fantasy</li>
                </ul>
                <hr>
                <p>Steven Universe lives with the Crystal Gems and learns to use his inherited powers.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/uGBTUdTMubs"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            // Latest releases (2025)
            (object) [
                'name'          => 'Invincible Season 3',
                'brief'         => 'Mark Grayson continues his journey as Invincible while facing new cosmic threats.',
                'released_date' => '2025-08-15',
                'image_url'     => 'https://static.tvtropes.org/pmwiki/pub/images/invincible_2021.png',
                'video_url'     => 'https://www.youtube.com/watch?v=djJS79GmsG0',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 8</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 9.0/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Summer</li>
                    <li><strong>Genres:</strong> Action, Adventure, Superhero</li>
                </ul>
                <hr>
                <p>Mark faces the aftermath of the Viltrumite War while new enemies emerge across the galaxy.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/djJS79GmsG0"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Hazbin Hotel Season 2',
                'brief'         => 'Charlie Morningstar continues her quest to rehabilitate demons in Hell.',
                'released_date' => '2025-09-01',
                'image_url'     => 'https://static.wikia.nocookie.net/hazbinhotel/images/a/a8/HazbinHotel_s1_official_poster_2.png',
                'video_url'     => 'https://www.youtube.com/watch?v=Ro311cUw5b0',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 10</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.7/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Comedy, Fantasy, Musical</li>
                </ul>
                <hr>
                <p>Charlie expands her hotel as she faces new challenges from Heaven and Hell.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/Ro311cUw5b0"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'The Legend of Vox Machina Season 3',
                'brief'         => 'Vox Machina faces their greatest challenge yet in the Chroma Conclave arc.',
                'released_date' => '2025-09-15',
                'image_url'     => 'https://static.wikia.nocookie.net/criticalrole/images/9/9a/TLOVM_one_sheet.JPG',
                'video_url'     => 'https://www.youtube.com/watch?v=3HraByA23eA',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 12</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.9/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Adventure, Fantasy, Comedy</li>
                </ul>
                <hr>
                <p>Vox Machina must unite the divided kingdoms of Tal\'Dorei against the Chroma Conclave.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/3HraByA23eA"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Blue Eye Samurai Season 2',
                'brief'         => 'Mizu continues her quest for vengeance in feudal Japan.',
                'released_date' => '2025-09-22',
                'image_url'     => 'https://static.wikia.nocookie.net/blue-eye-samurai/images/3/38/Blue_Eye_Samurai_Poster_1.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=3ciOn_4XFfE',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 8</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.8/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Action, Adventure, Drama</li>
                </ul>
                <hr>
                <p>Mizu travels to London in pursuit of the remaining white men who might be her father.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/3ciOn_4XFfE"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'My Adventures with Superman Season 3',
                'brief'         => 'Clark Kent balances his life as Superman with his relationship with Lois Lane.',
                'released_date' => '2025-10-05',
                'image_url'     => 'https://static.wikia.nocookie.net/myadventureswithsuperman/images/f/fb/Issue_1_Cover.jpeg',
                'video_url'     => 'https://www.youtube.com/watch?v=l0c-esgUaHY',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 10</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.5/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Action, Adventure, Romance</li>
                </ul>
                <hr>
                <p>Clark faces new threats while trying to maintain his secret identity and relationship with Lois.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/l0c-esgUaHY"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Young Justice: Phantoms Season 2',
                'brief'         => 'The young heroes face new challenges as they uncover a mysterious conspiracy.',
                'released_date' => '2025-10-12',
                'image_url'     => 'https://static0.srcdn.com/wordpress/wp-content/uploads/2023/05/young-justice-poster.jpeg',
                'video_url'     => 'https://www.youtube.com/watch?v=5lqHdKV8lBc',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 13</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.6/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Action, Adventure, Superhero</li>
                </ul>
                <hr>
                <p>The Team investigates the mysterious disappearances of heroes across the galaxy.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/5lqHdKV8lBc"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Pantheon Season 3',
                'brief'         => 'Uploaded intelligences navigate a world where humanity and AI coexist.',
                'released_date' => '2025-10-19',
                'image_url'     => 'https://static.wikia.nocookie.net/pantheon-amc/images/6/62/Title_Card.png',
                'video_url'     => 'https://www.youtube.com/watch?v=BoJoRpTsmR8',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 8</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.7/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Drama, Science-Fiction, Thriller</li>
                </ul>
                <hr>
                <p>Uploaded intelligences face new existential threats in a rapidly evolving digital world.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/BoJoRpTsmR8"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            // Last record: Most recent release (October 2025)
            (object) [
                'name'          => 'Scott Pilgrim Takes Off Season 2',
                'brief'         => 'Scott Pilgrim faces new challenges in his relationship with Ramona Flowers.',
                'released_date' => '2025-10-26',
                'image_url'     => 'https://static.wikia.nocookie.net/scottpilgrim/images/2/28/Scottpilgrimtovinyl.PNG',
                'video_url'     => 'https://www.youtube.com/watch?v=SWGSLxqy4Ms',
                'description'   => '
                <h3>Cartoon Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Episodes:</strong> 8</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.4/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Action, Comedy, Romance</li>
                </ul>
                <hr>
                <p>Scott and Ramona face new exes and challenges in their evolving relationship.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/SWGSLxqy4Ms"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],
        ]);
    }

    private function getTvSeriesList()
    {
        return collect([
            // Oldest first
            (object) [
                'name'          => 'The Cosby Show',
                'brief'         => 'An obstetrician and his lawyer wife raise their children in Brooklyn.',
                'released_date' => '1984-09-20',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/dc6sR5FWN4uX8fZENq2UTsrSg3x.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=ubkpnXTamI0',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 8</li>
                    <li><strong>Episodes:</strong> 202</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 7.6/10</li>
                    <li><strong>Year:</strong> 1984</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Comedy, Family</li>
                </ul>
                <hr>
                <p>Heathcliff Huxtable and his wife Clair raise their five children in Brooklyn.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/ubkpnXTamI0"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Full House',
                'brief'         => 'A widowed sportscaster raises his three daughters with help from his brother-in-law and friend.',
                'released_date' => '1987-09-22',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/7g0EyKsIaYjYw3gCIBKMHHE0Kcu.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=SDP7__2F1YE',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 8</li>
                    <li><strong>Episodes:</strong> 192</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 7.4/10</li>
                    <li><strong>Year:</strong> 1987</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Comedy, Family</li>
                </ul>
                <hr>
                <p>Danny Tanner raises his three daughters with help from his brother-in-law and best friend.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/SDP7__2F1YE"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'The Wonder Years',
                'brief'         => 'A boy grows up in a suburban middle-class family in the late 1960s and early 1970s.',
                'released_date' => '1988-01-31',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/tkaduqdhFrF1vp8L55OJfB5jw8Z.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=2jn-e2jWJLs',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 6</li>
                    <li><strong>Episodes:</strong> 115</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.4/10</li>
                    <li><strong>Year:</strong> 1988</li>
                    <li><strong>Season:</strong> Winter</li>
                    <li><strong>Genres:</strong> Comedy, Drama, Family</li>
                </ul>
                <hr>
                <p>Kevin Arnold recalls growing up during the late 1960s and early 1970s.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/2jn-e2jWJLs"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'The Fresh Prince of Bel-Air',
                'brief'         => 'A street-smart teenager moves from Philadelphia to live with his wealthy relatives.',
                'released_date' => '1990-09-10',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/fJXzwxCVr2TEkhhKRKcih9o5DYK.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=mPAVXDo0VV4',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 6</li>
                    <li><strong>Episodes:</strong> 148</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.0/10</li>
                    <li><strong>Year:</strong> 1990</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Comedy, Family</li>
                </ul>
                <hr>
                <p>Will Smith moves from West Philadelphia to live with his aunt and uncle in Bel-Air.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/mPAVXDo0VV4"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Friends',
                'brief'         => 'Follows the personal and professional lives of six friends living in Manhattan.',
                'released_date' => '1994-09-22',
                'image_url'     => 'https://m.media-amazon.com/images/I/71OJPQjJCcL._AC_SL1128_.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=Zg2LCD5QOJs',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 10</li>
                    <li><strong>Episodes:</strong> 236</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.9/10</li>
                    <li><strong>Year:</strong> 1994</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Comedy, Romance</li>
                </ul>
                <hr>
                <p>Six friends navigate life, love, and careers in New York City.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/Zg2LCD5QOJs"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Malcolm in the Middle',
                'brief'         => 'A gifted teenager tries to navigate life with his dysfunctional family.',
                'released_date' => '2000-01-09',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/ckLLIsNy3Z0Go1PYHA2PHzVymUA.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=o6gPg-P5FPg',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 7</li>
                    <li><strong>Episodes:</strong> 151</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.1/10</li>
                    <li><strong>Year:</strong> 2000</li>
                    <li><strong>Season:</strong> Winter</li>
                    <li><strong>Genres:</strong> Comedy, Family</li>
                </ul>
                <hr>
                <p>Malcolm, a gifted teenager, deals with life as the middle child in a dysfunctional family.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/o6gPg-P5FPg"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Gilmore Girls',
                'brief'         => 'A mother and daughter maintain a close relationship while dealing with life in a small town.',
                'released_date' => '2000-10-05',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/gwtzCwU2wdLLf8oejQu2TINiWfQ.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=VBK6ciLtd1I',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 7</li>
                    <li><strong>Episodes:</strong> 153</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.2/10</li>
                    <li><strong>Year:</strong> 2000</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Comedy, Drama, Family</li>
                </ul>
                <hr>
                <p>Lorelai and Rory Gilmore navigate life, love, and family in Stars Hollow.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/VBK6ciLtd1I"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'The Office (US)',
                'brief'         => 'A mockumentary on a group of office workers at the Dunder Mifflin paper company.',
                'released_date' => '2005-03-24',
                'image_url'     => 'https://image.tmdb.org/t/p/original/dg9e5fPRRId8PoBE0F6jl5y85Eu.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=C2z-nshFts',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 9</li>
                    <li><strong>Episodes:</strong> 201</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 9.0/10</li>
                    <li><strong>Year:</strong> 2005</li>
                    <li><strong>Season:</strong> Spring</li>
                    <li><strong>Genres:</strong> Comedy, Mockumentary</li>
                </ul>
                <hr>
                <p>Documentary crew follows employees at a mundane paper company in Scranton, Pennsylvania.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/C2z-nshFts"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Doctor Who',
                'brief'         => 'The adventures of a Time Lord who travels through time and space.',
                'released_date' => '2005-03-26',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/w8enSKCf6Zm0topeQ2XPccDqsqp.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=9vIsQ25Krq8',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 13</li>
                    <li><strong>Episodes:</strong> 150+</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.6/10</li>
                    <li><strong>Year:</strong> 2005</li>
                    <li><strong>Season:</strong> Spring</li>
                    <li><strong>Genres:</strong> Adventure, Drama, Science-Fiction</li>
                </ul>
                <hr>
                <p>The Doctor travels through time and space in the TARDIS with companions.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/9vIsQ25Krq8"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'How I Met Your Mother',
                'brief'         => 'A father recounts to his children the events that led to meeting their mother.',
                'released_date' => '2005-09-19',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/b34jPzmB0wZy7EjUZoleXOl2RRI.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=cjJLEYMzpjc',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 9</li>
                    <li><strong>Episodes:</strong> 208</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.3/10</li>
                    <li><strong>Year:</strong> 2005</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Comedy, Romance</li>
                </ul>
                <hr>
                <p>Ted Mosby tells his children the story of how he met their mother.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/cjJLEYMzpjc"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'The Big Bang Theory',
                'brief'         => 'A woman who moves into an apartment across the hall from two brilliant physicists.',
                'released_date' => '2007-09-24',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/ooBGRQBdbGzBxAVfExiO8r7kloA.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=WBb3fojgW0Q',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 12</li>
                    <li><strong>Episodes:</strong> 279</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.2/10</li>
                    <li><strong>Year:</strong> 2007</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Comedy, Romance</li>
                </ul>
                <hr>
                <p>Two physicists and their friends navigate the complexities of life, love, and science.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/WBb3fojgW0Q"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Parks and Recreation',
                'brief'         => 'The absurd antics of public officials in a Parks and Recreation department.',
                'released_date' => '2009-04-09',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/dFs6yHxheEGoZSoA0Fdkgy6Jxh0.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=5IZWeAwdJ-s',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 7</li>
                    <li><strong>Episodes:</strong> 125</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.6/10</li>
                    <li><strong>Year:</strong> 2009</li>
                    <li><strong>Season:</strong> Spring</li>
                    <li><strong>Genres:</strong> Comedy, Mockumentary</li>
                </ul>
                <hr>
                <p>Leslie Knope, a mid-level bureaucrat, wants to beautify her town of Pawnee, Indiana.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/5IZWeAwdJ-s"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Community',
                'brief'         => 'A lawyer suspended from his firm is forced to enroll in a community college.',
                'released_date' => '2009-09-17',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/3KUjDt8XY7w2Ku70UE0SECmv1zP.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=C4W4L9TLJa8',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 6</li>
                    <li><strong>Episodes:</strong> 110</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.5/10</li>
                    <li><strong>Year:</strong> 2009</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Comedy</li>
                </ul>
                <hr>
                <p>Jeff Winger forms a study group at Greendale Community College.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/C4W4L9TLJa8"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Modern Family',
                'brief'         => 'Three different but related families face trials and tribulations in their own ways.',
                'released_date' => '2009-09-23',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/k5Qg5rgPoKdh3yTJJrLtyoyYGwC.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=Ub_lfN2VMIo',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 11</li>
                    <li><strong>Episodes:</strong> 250</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.5/10</li>
                    <li><strong>Year:</strong> 2009</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Comedy, Family</li>
                </ul>
                <hr>
                <p>Mockumentary following three different types of families living in Los Angeles.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/Ub_lfN2VMIo"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'New Girl',
                'brief'         => 'After a bad breakup, a quirky teacher moves in with three single guys.',
                'released_date' => '2011-09-20',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/v5S58vtEV0fM0Chf9Pws9yfXOXT.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=KKFVKcDjel0',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 7</li>
                    <li><strong>Episodes:</strong> 146</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 7.7/10</li>
                    <li><strong>Year:</strong> 2011</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Comedy, Romance</li>
                </ul>
                <hr>
                <p>Jess Day moves into a loft with three men after a difficult breakup.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/KKFVKcDjel0"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Brooklyn Nine-Nine',
                'brief'         => 'Comedy series following the hilarious cases of an NYPD precinct.',
                'released_date' => '2013-09-17',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/A3SymGlOHefSKbz1bCOz56moupS.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=sEOuJ4z5aTc',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 8</li>
                    <li><strong>Episodes:</strong> 153</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.4/10</li>
                    <li><strong>Year:</strong> 2013</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Comedy, Crime</li>
                </ul>
                <hr>
                <p>Jake Peralta and his diverse colleagues solve crimes in Brooklyn\'s 99th precinct.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/sEOuJ4z5aTc"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Stranger Things',
                'brief'         => 'A group of kids witness supernatural forces and secret government exploits.',
                'released_date' => '2016-07-15',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/cVxVGwHce6xnW8UaVUggaPXbmoE.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=mnd7sFt5c3A',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 4</li>
                    <li><strong>Episodes:</strong> 34</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.7/10</li>
                    <li><strong>Year:</strong> 2016</li>
                    <li><strong>Season:</strong> Summer</li>
                    <li><strong>Genres:</strong> Drama, Fantasy, Horror</li>
                </ul>
                <hr>
                <p>When a young boy disappears, his friends and family uncover extraordinary mysteries.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/mnd7sFt5c3A"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'The Good Place',
                'brief'         => 'A woman wakes up in the afterlife and is introduced to "The Good Place".',
                'released_date' => '2016-09-19',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/qIhsuhoIYR5yTnDta0IL4senbeN.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=29iKAAeRvI4',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 4</li>
                    <li><strong>Episodes:</strong> 53</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.2/10</li>
                    <li><strong>Year:</strong> 2016</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Comedy, Fantasy, Philosophy</li>
                </ul>
                <hr>
                <p>Eleanor Shellstrop finds herself in the afterlife and tries to become a better person.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/29iKAAeRvI4"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Ted Lasso',
                'brief'         => 'An American football coach is hired to manage a British soccer team.',
                'released_date' => '2020-08-14',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/5fhZdwP1DVJ0FyVH6vrFdHwpXIn.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=3u7EIiohs6U',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 3</li>
                    <li><strong>Episodes:</strong> 34</li>
                    <li><strong>Status:</strong> Finished Airing</li>
                    <li><strong>Airing:</strong> No</li>
                    <li><strong>Rating:</strong> 8.8/10</li>
                    <li><strong>Year:</strong> 2020</li>
                    <li><strong>Season:</strong> Summer</li>
                    <li><strong>Genres:</strong> Comedy, Drama, Sports</li>
                </ul>
                <hr>
                <p>American football coach Ted Lasso heads to London to manage AFC Richmond.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/3u7EIiohs6U"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            // Latest releases (2025)
            (object) [
                'name'          => 'Agatha: The Darkhold Diaries',
                'brief'         => 'Agatha Harkness navigates the magical underworld of Los Angeles.',
                'released_date' => '2025-08-20',
                'image_url'     => 'https://upload.wikimedia.org/wikipedia/en/7/70/Agatha_All_Along_logo.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=R9pXbNz6Vbw',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 1</li>
                    <li><strong>Episodes:</strong> 8</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 7.8/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Summer</li>
                    <li><strong>Genres:</strong> Fantasy, Drama, Superhero</li>
                </ul>
                <hr>
                <p>Agatha Harkness ventures into LA\'s magical underworld to reclaim her powers.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/R9pXbNz6Vbw"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Severance Season 2',
                'brief'         => 'Employees undergo a procedure to separate their work and personal memories.',
                'released_date' => '2025-09-15',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/pPHpeI2X1qEd1CS1SeyrdhZ4qnT.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=_UXKlYvLGJY',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 2</li>
                    <li><strong>Episodes:</strong> 8</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.8/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Drama, Science-Fiction, Thriller</li>
                </ul>
                <hr>
                <p>Mark Scout continues to unravel the mysteries of Lumon Industries\' severance program.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/_UXKlYvLGJY"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'The Penguin',
                'brief'         => "Follows Oswald Cobblepot's rise to power in Gotham's criminal underworld.",
                'released_date' => '2025-09-22',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/vOWcqC4oDQws1doDWLO7d3dh5qc.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=DQghiGQi6Lo',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 1</li>
                    <li><strong>Episodes:</strong> 8</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.5/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Crime, Drama, Superhero</li>
                </ul>
                <hr>
                <p>Oswald Cobblepot builds his criminal empire in the aftermath of The Batman.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/DQghiGQi6Lo"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'The Lord of the Rings: The War of the Rohirrim',
                'brief'         => "Animated film exploring the history of Rohan and Helm's Deep.",
                'released_date' => '2025-09-30',
                'image_url'     => 'https://m.media-amazon.com/images/I/81CrLvuTZqL._AC_SL1500_.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=gCUg6Td5fgQ',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 1</li>
                    <li><strong>Episodes:</strong> 6</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.2/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Animation, Adventure, Fantasy</li>
                </ul>
                <hr>
                <p>The story of Helm Hammerhand and the founding of the fortress of Helm\'s Deep.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/gCUg6Td5fgQ"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Daredevil: Born Again',
                'brief'         => "Matt Murdock returns as Daredevil to protect Hell's Kitchen.",
                'released_date' => '2025-10-01',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/9lLuhV703HGCbnz6FxnqCwIwzAZ.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=7xALolZzhSM',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 1</li>
                    <li><strong>Episodes:</strong> 10</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.7/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Action, Crime, Superhero</li>
                </ul>
                <hr>
                <p>Matt Murdock balances his life as a lawyer and vigilante in a new era for Hell\'s Kitchen.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/7xALolZzhSM"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Star Wars: Skeleton Crew',
                'brief'         => 'A group of kids get lost in the galaxy and try to find their way home.',
                'released_date' => '2025-10-08',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/srQbJhLRKoAwRrNN5ga7webPHbC.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=f19gfOMZTtg',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 1</li>
                    <li><strong>Episodes:</strong> 8</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.3/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Adventure, Science-Fiction, Family</li>
                </ul>
                <hr>
                <p>Four kids from a small planet get lost in the galaxy and embark on an epic adventure.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/f19gfOMZTtg"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Arcane Season 2',
                'brief'         => 'Sisters Vi and Jinx face escalating conflict between Piltover and Zaun.',
                'released_date' => '2025-10-15',
                'image_url'     => 'https://thecosmiccircus.com/wp-content/uploads/2024/11/Arcane-s2-banner.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=ysqiEC6bLUI',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 2</li>
                    <li><strong>Episodes:</strong> 9</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 9.1/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Animation, Action, Drama</li>
                </ul>
                <hr>
                <p>The war between Piltover and Zaun reaches new heights as sisters fight on opposite sides.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/ysqiEC6bLUI"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            // Last record: Most recent release (October 2025)
            (object) [
                'name'          => 'Wednesday Season 2',
                'brief'         => 'Wednesday Addams navigates supernatural mysteries at Nevermore Academy.',
                'released_date' => '2025-10-22',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/36xXlhEpQqVVPuiZhfoQuaY4OlA.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=03u4xyj0TH4',
                'description'   => '
                <h3>TV Series Information</h3>
                <ul>
                    <li><strong>Type:</strong> TV</li>
                    <li><strong>Seasons:</strong> 2</li>
                    <li><strong>Episodes:</strong> 8</li>
                    <li><strong>Status:</strong> Currently Airing</li>
                    <li><strong>Airing:</strong> Yes</li>
                    <li><strong>Rating:</strong> 8.9/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Comedy, Fantasy, Mystery</li>
                </ul>
                <hr>
                <p>Wednesday Addams returns to Nevermore Academy to face new supernatural threats.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/03u4xyj0TH4"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],
        ]);
    }

    private function getMovieList()
    {
        return collect([
            // Oldest first
            (object) [
                'name'          => 'Star Wars: Episode V - The Empire Strikes Back',
                'brief'         => 'After the Rebels are brutally overpowered by the Empire, Luke Skywalker begins Jedi training.',
                'released_date' => '1980-05-21',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/nNAeTmF4CtdSgMDplXTDPOpYzsX.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=JNwNXF9Y6kY',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 124 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 8.7/10</li>
                    <li><strong>Year:</strong> 1980</li>
                    <li><strong>Season:</strong> Spring</li>
                    <li><strong>Genres:</strong> Action, Adventure, Fantasy</li>
                </ul>
                <hr>
                <p>Luke trains with Yoda while Han and Leia are pursued by Darth Vader and bounty hunters.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/JNwNXF9Y6kY"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Back to the Future',
                'brief'         => 'Marty McFly, a 17-year-old high school student, is accidentally sent thirty years into the past.',
                'released_date' => '1985-07-03',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/vN5B5WgYscRGcQpVhHl6p9DDTP0.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=qvsgGtivCgs',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 116 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 8.5/10</li>
                    <li><strong>Year:</strong> 1985</li>
                    <li><strong>Season:</strong> Summer</li>
                    <li><strong>Genres:</strong> Adventure, Comedy, Science-Fiction</li>
                </ul>
                <hr>
                <p>Marty must ensure his parents fall in love or he will cease to exist in the future.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/qvsgGtivCgs"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'The Godfather',
                'brief'         => 'The aging patriarch of an organized crime dynasty transfers control to his reluctant son.',
                'released_date' => '1972-03-24',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/3bhkrj58Vtu7enYsRolD1fZdja1.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=sY1S34973zA',
                'description'   => "
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 175 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 9.2/10</li>
                    <li><strong>Year:</strong> 1972</li>
                    <li><strong>Season:</strong> Spring</li>
                    <li><strong>Genres:</strong> Crime, Drama</li>
                </ul>
                <hr>
                <p>Michael Corleone becomes the head of the Corleone family after his father's death.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width='100%' height='400'
                    src='https://www.youtube.com/embed/sY1S34973zA'
                    frameborder='0' allow='accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture' allowfullscreen>
                </iframe>
            ",
            ],

            (object) [
                'name'          => 'Jurassic Park',
                'brief'         => 'A pragmatic paleontologist touring an almost complete theme park is tasked with protecting his grandchildren.',
                'released_date' => '1993-06-11',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/bRKmwU9eXZI5dKT11Zx1KsayiLW.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=lc0UehYemQA',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 127 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 8.2/10</li>
                    <li><strong>Year:</strong> 1993</li>
                    <li><strong>Season:</strong> Summer</li>
                    <li><strong>Genres:</strong> Adventure, Science-Fiction, Thriller</li>
                </ul>
                <hr>
                <p>Scientists create a theme park with cloned dinosaurs, but the creatures break free.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/lc0UehYemQA"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Forrest Gump',
                'brief'         => 'The presidencies of Kennedy and Johnson, the Vietnam War, Watergate, and other events unfold through the perspective of an Alabama man.',
                'released_date' => '1994-06-24',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/saHP97rTPS5eLmrLQEcANmKrsFl.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=bLvqoHBptjg',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 142 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 8.8/10</li>
                    <li><strong>Year:</strong> 1994</li>
                    <li><strong>Season:</strong> Summer</li>
                    <li><strong>Genres:</strong> Drama, Romance</li>
                </ul>
                <hr>
                <p>Forrest Gump, a man with a low IQ, witnesses and unwittingly influences several defining historical events.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/bLvqoHBptjg"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'The Lion King',
                'brief'         => 'Lion prince Simba flees his kingdom only to learn the true meaning of responsibility.',
                'released_date' => '1994-06-24',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/sKCr78MXSLixwmZ8DyJLrpMsd15.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=lFzVJEksoDY',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 88 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 8.5/10</li>
                    <li><strong>Year:</strong> 1994</li>
                    <li><strong>Season:</strong> Summer</li>
                    <li><strong>Genres:</strong> Animation, Adventure, Drama</li>
                </ul>
                <hr>
                <p>Simba must overcome his past and reclaim his rightful place as king of the Pride Lands.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/lFzVJEksoDY"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Pulp Fiction',
                'brief'         => 'The lives of two mob hitmen, a boxer, a gangster and his wife intertwine in four tales of violence.',
                'released_date' => '1994-10-14',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/vQWk5YBFWF4bZaofAbv0tShwBvQ.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=s7EdQ4FqbhY',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 154 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 8.9/10</li>
                    <li><strong>Year:</strong> 1994</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Crime, Drama</li>
                </ul>
                <hr>
                <p>Various interconnected stories about crime, redemption, and pop culture references.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/s7EdQ4FqbhY"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'The Shawshank Redemption',
                'brief'         => 'Two imprisoned men bond over a number of years, finding solace and eventual redemption through acts of common decency.',
                'released_date' => '1994-09-23',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/9cqNxx0GxF0bflZmeSMuL5tnGzr.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=6hB3S9bIaco',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 142 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 9.3/10</li>
                    <li><strong>Year:</strong> 1994</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Drama</li>
                </ul>
                <hr>
                <p>Andy Dufresne maintains his hope and dignity while serving a life sentence for murder.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/6hB3S9bIaco"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Titanic',
                'brief'         => 'A seventeen-year-old aristocrat falls in love with a kind but poor artist aboard the luxurious, ill-fated R.M.S. Titanic.',
                'released_date' => '1997-12-19',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/9xjZS2rlVxm8SFx8kPC3aIGCOYQ.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=2e-eXJ6HgkQ',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 195 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 7.9/10</li>
                    <li><strong>Year:</strong> 1997</li>
                    <li><strong>Season:</strong> Winter</li>
                    <li><strong>Genres:</strong> Drama, Romance</li>
                </ul>
                <hr>
                <p>Rose and Jack fall in love aboard the Titanic during its ill-fated maiden voyage.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/2e-eXJ6HgkQ"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'The Matrix',
                'brief'         => 'A computer hacker learns about the true nature of his reality and his role in the war against its controllers.',
                'released_date' => '1999-03-31',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/qK76PKQLd6zlMn0u83Ej9YQOqPL.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=vKQi3bBA1y8',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 136 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 8.7/10</li>
                    <li><strong>Year:</strong> 1999</li>
                    <li><strong>Season:</strong> Spring</li>
                    <li><strong>Genres:</strong> Action, Science-Fiction</li>
                </ul>
                <hr>
                <p>Neo discovers that his entire reality is a computer simulation created by machines.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/vKQi3bBA1y8"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Fight Club',
                'brief'         => 'An insomniac office worker and a devil-may-care soap maker form an underground fight club.',
                'released_date' => '1999-10-15',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/pB8BM7pdSp6B6Ih7QZ4DrQ3PmJK.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=qtRKdVHc-cE',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 139 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 8.8/10</li>
                    <li><strong>Year:</strong> 1999</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Drama</li>
                </ul>
                <hr>
                <p>The Narrator forms an underground fight club with the mysterious Tyler Durden.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/qtRKdVHc-cE"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Gladiator',
                'brief'         => 'A former Roman General sets out to exact vengeance against the corrupt emperor.',
                'released_date' => '2000-05-05',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/ty8TGRuvJLPUmAR1H1nRIsgwvim.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=P5ieIbInFpg',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 155 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 8.5/10</li>
                    <li><strong>Year:</strong> 2000</li>
                    <li><strong>Season:</strong> Spring</li>
                    <li><strong>Genres:</strong> Action, Adventure, Drama</li>
                </ul>
                <hr>
                <p>Maximus is betrayed and seeks revenge against the emperor who murdered his family.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/P5ieIbInFpg"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'The Lord of the Rings: The Fellowship of the Ring',
                'brief'         => 'A meek Hobbit and eight companions set out to destroy the One Ring.',
                'released_date' => '2001-12-19',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/6oom5QYQ2yQTMJIbnvbkBL9cHo6.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=V75dMMIW2B4',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 178 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 8.9/10</li>
                    <li><strong>Year:</strong> 2001</li>
                    <li><strong>Season:</strong> Winter</li>
                    <li><strong>Genres:</strong> Adventure, Drama, Fantasy</li>
                </ul>
                <hr>
                <p>Frodo Baggins embarks on a quest to destroy the One Ring and save Middle-earth.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/V75dMMIW2B4"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'The Dark Knight',
                'brief'         => 'Batman faces the Joker, a criminal mastermind who wants to undermine society.',
                'released_date' => '2008-07-18',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/qJ2tW6WMUDux911r6m7haRef0WH.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=EXeTwQWrcwY',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 152 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 9.0/10</li>
                    <li><strong>Year:</strong> 2008</li>
                    <li><strong>Season:</strong> Summer</li>
                    <li><strong>Genres:</strong> Action, Crime, Drama</li>
                </ul>
                <hr>
                <p>Batman must confront the Joker, who seeks to unleash chaos upon Gotham City.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/EXeTwQWrcwY"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Avatar',
                'brief'         => 'A paraplegic Marine dispatched to the moon Pandora on a unique mission becomes torn between following his orders.',
                'released_date' => '2009-12-18',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/gKY6q7SjCkAU6FqvqWybDYgUKIF.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=5PSNL1qE6VY',
                'description'   => "
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 162 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 7.9/10</li>
                    <li><strong>Year:</strong> 2009</li>
                    <li><strong>Season:</strong> Winter</li>
                    <li><strong>Genres:</strong> Action, Adventure, Fantasy</li>
                </ul>
                <hr>
                <p>Jake Sully becomes involved with the Na'vi people while on a mission to Pandora.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width='100%' height='400'
                    src='https://www.youtube.com/embed/5PSNL1qE6VY'
                    frameborder='0' allow='accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture' allowfullscreen>
                </iframe>
            ",
            ],

            (object) [
                'name'          => 'Inception',
                'brief'         => 'A thief who steals corporate secrets through dream-sharing technology.',
                'released_date' => '2010-07-16',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/xlaY2zyzMfkhk0HSC5VUwzoZPU1.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=YoHD9XEInc0',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 148 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 8.8/10</li>
                    <li><strong>Year:</strong> 2010</li>
                    <li><strong>Season:</strong> Summer</li>
                    <li><strong>Genres:</strong> Action, Science-Fiction, Thriller</li>
                </ul>
                <hr>
                <p>Cobb steals secrets from deep within the subconscious during the dream state.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/YoHD9XEInc0"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'The Avengers',
                'brief'         => "Earth's mightiest heroes must come together to stop Loki from subjugating humanity.",
                'released_date' => '2012-05-04',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/RYMX2wcKCBAr24UyPD7xwmjaTn.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=eOrNdBpGMv8',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 143 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 8.0/10</li>
                    <li><strong>Year:</strong> 2012</li>
                    <li><strong>Season:</strong> Spring</li>
                    <li><strong>Genres:</strong> Action, Adventure, Science-Fiction</li>
                </ul>
                <hr>
                <p>Iron Man, Captain America, Thor, Hulk, Black Widow, and Hawkeye unite to save the world.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/eOrNdBpGMv8"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Interstellar',
                'brief'         => "A team of explorers travel through a wormhole in space to ensure humanity's survival.",
                'released_date' => '2014-11-07',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/gEU2QniE6E77NI6lCU6MxlNBvIx.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=zSWdZVtXT7E',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 169 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 8.6/10</li>
                    <li><strong>Year:</strong> 2014</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Adventure, Drama, Science-Fiction</li>
                </ul>
                <hr>
                <p>Cooper must leave his family to pilot a spacecraft searching for a new home for humanity.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/zSWdZVtXT7E"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Spider-Man: Into the Spider-Verse',
                'brief'         => 'Teen Miles Morales becomes the Spider-Man of his universe and must join with others.',
                'released_date' => '2018-12-14',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/iiZZdoQBEYBv6id8su7ImL0oCbD.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=g4Hbz2jLxvQ',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 117 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 8.4/10</li>
                    <li><strong>Year:</strong> 2018</li>
                    <li><strong>Season:</strong> Winter</li>
                    <li><strong>Genres:</strong> Animation, Action, Adventure</li>
                </ul>
                <hr>
                <p>Miles Morales teams up with Spider-People from other dimensions to save the multiverse.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/g4Hbz2jLxvQ"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Parasite',
                'brief'         => 'A poor family schemes to become employed by a wealthy family by infiltrating their household.',
                'released_date' => '2019-05-30',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/7IiTTgloJzvGI1TAYymCfbfl3vT.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=5xH0HfJHsaY',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 132 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 8.6/10</li>
                    <li><strong>Year:</strong> 2019</li>
                    <li><strong>Season:</strong> Spring</li>
                    <li><strong>Genres:</strong> Comedy, Drama, Thriller</li>
                </ul>
                <hr>
                <p>The Kim family cunningly positions themselves as employees for the wealthy Park family.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/5xH0HfJHsaY"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            // Latest releases (2025)
            (object) [
                'name'          => 'Venom: The Last Dance',
                'brief'         => 'Eddie Brock and Venom face their final battle against a powerful new enemy.',
                'released_date' => '2025-08-15',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/1RaSkWakWBxxYOWRrqmwo2my5zg.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=HyIyd9joTTc',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 118 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 7.8/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Summer</li>
                    <li><strong>Genres:</strong> Action, Science-Fiction, Thriller</li>
                </ul>
                <hr>
                <p>Eddie and Venom go on the run while being pursued by both human and alien forces.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/HyIyd9joTTc"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Mickey 17',
                'brief'         => 'An expendable employee is sent to colonize an icy planet where he faces moral dilemmas.',
                'released_date' => '2025-09-12',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/edKpE9B5qN3e559OuMCLZdW1iBZ.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=osYpGSz_0i4',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 135 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 8.1/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Drama, Science-Fiction, Thriller</li>
                </ul>
                <hr>
                <p>Mickey Barnes is cloned multiple times to perform dangerous work on an ice planet.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/osYpGSz_0i4"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Transformers One',
                'brief'         => 'Animated origin story of Optimus Prime and Megatron on their home planet of Cybertron.',
                'released_date' => '2025-09-20',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/iRCgqpdVE4wyLQvGYU3ZP7pAtUc.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=4n6BL0bmOl8',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 112 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 7.9/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Animation, Action, Adventure</li>
                </ul>
                <hr>
                <p>The story of how Optimus Prime and Megatron went from brothers-in-arms to sworn enemies.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/watch?v=4n6BL0bmOl8"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'The Accountant 2',
                'brief'         => 'Christian Wolff returns to take on a new mysterious client with dangerous connections.',
                'released_date' => '2025-09-27',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/lUvfTcOZiK0sdcX0WNLPbMyKjGm.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=RwXDphhQ9Tg',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 125 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 7.6/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Action, Crime, Drama</li>
                </ul>
                <hr>
                <p>The accountant returns to uncover a financial conspiracy with deadly consequences.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/RwXDphhQ9Tg"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Red One',
                'brief'         => 'A globe-trotting action comedy about finding Santa Claus after he goes missing.',
                'released_date' => '2025-10-10',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/cdqLnri3NEGcmfnqwk2TSIYtddg.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=U8XH3W0cMss',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 120 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 7.5/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Action, Adventure, Comedy</li>
                </ul>
                <hr>
                <p>A security specialist and bounty hunter team up to rescue Santa Claus after he\'s kidnapped.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/U8XH3W0cMss"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Smile 2',
                'brief'         => 'A new victim encounters the terrifying entity that passes through traumatic experiences.',
                'released_date' => '2025-10-18',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/ht8Uv9QPv9y7K0RvUyJIaXOZTfd.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=0HY6QFlBzUY',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 105 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 7.2/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Horror, Thriller</li>
                </ul>
                <hr>
                <p>A pop star becomes the next target of the supernatural entity that feeds on trauma.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/0HY6QFlBzUY"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            (object) [
                'name'          => 'Wicked: Part One',
                'brief'         => 'The story of how a green-skinned woman became the Wicked Witch of the West.',
                'released_date' => '2025-11-22',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/xDGbZ0JJ3mYaGKy4Nzd9Kph6M9L.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=6COmYeLsz4c',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 150 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 8.3/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Fantasy, Musical, Romance</li>
                </ul>
                <hr>
                <p>Elphaba\'s journey from misunderstood student to the Wicked Witch of the West.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/6COmYeLsz4c"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],

            // Last record: Most recent release (October 2025)
            (object) [
                'name'          => "The Killer's Game",
                'brief'         => 'A veteran assassin diagnosed with a terminal illness puts a hit on himself.',
                'released_date' => '2025-10-25',
                'image_url'     => 'https://image.tmdb.org/t/p/w600_and_h900_face/4bKlTeOUr5AKrLky8mwWvlQqyVd.jpg',
                'video_url'     => 'https://www.youtube.com/watch?v=ZHK6WghyWGY',
                'description'   => '
                <h3>Movie Information</h3>
                <ul>
                    <li><strong>Type:</strong> Movie</li>
                    <li><strong>Runtime:</strong> 115 minutes</li>
                    <li><strong>Status:</strong> Released</li>
                    <li><strong>Rating:</strong> 7.7/10</li>
                    <li><strong>Year:</strong> 2025</li>
                    <li><strong>Season:</strong> Fall</li>
                    <li><strong>Genres:</strong> Action, Comedy, Thriller</li>
                </ul>
                <hr>
                <p>An assassin tries to cancel the contract on his own life after learning his diagnosis was wrong.</p>
                <hr>
                <h3>Trailer</h3>
                <iframe width="100%" height="400"
                    src="https://www.youtube.com/embed/ZHK6WghyWGY"
                    frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen>
                </iframe>
            ',
            ],
        ]);
    }

}
