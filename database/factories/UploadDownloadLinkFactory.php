<?php

namespace Database\Factories;

use App\Models\Upload;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UploadDownloadLinkFactory extends Factory
{
    public function definition(): array
    {
        $videoId = fake()->randomElement([5, 10, 15, 20, 30, 60]);

        $dynamicVideoUrl = "https://samplelib.com/lib/preview/mp4/sample-{$videoId}s.mp4";

        $user = User::find(1) ?? null;
        $upload = Upload::where("is_active", true)->inRandomOrder()->first();

        $name = $this->faker->words(3, true);
        $url = $dynamicVideoUrl;
        $sortUrl = null;

        return [
            'name' => $name,
            'url' => $url,
            'sort_url' => $sortUrl,
            'upload_id' => $upload?->id ?? null,
            'created_by_id' => $user?->id ?? 1,
        ];
    }
}
