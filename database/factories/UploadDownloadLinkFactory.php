<?php
namespace Database\Factories;

use App\Models\Upload;
use App\Models\UploadDownloadResolution;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UploadDownloadLinkFactory extends Factory
{
    public function definition(): array
    {
        $videoId = fake()->randomElement([5, 10, 15, 20, 30, 60]);

        $dynamicVideoUrl = "https://samplelib.com/lib/preview/mp4/sample-{$videoId}s.mp4";

        $user                     = User::find(1) ?? null;
        $upload                   = Upload::where("is_active", true)->inRandomOrder()->first();
        $uploadDownloadResolution = UploadDownloadResolution::inRandomOrder()->first();

        $name        = "Random video {$videoId}";
        $url         = $dynamicVideoUrl;
        $isDirectUrl = $this->faker->boolean(100);

        return [
            'name'                          => $name,
            'url'                           => $url,
            'upload_download_resolution_id' => $uploadDownloadResolution?->id ?? 1,
            'upload_id'                     => $upload?->id ?? null,
            'created_by_id'                 => $user?->id ?? 1,
            'is_direct_url'                 => $isDirectUrl,
        ];
    }
}
