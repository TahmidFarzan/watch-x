<?php

namespace Database\Factories;

use App\Models\Upload;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UploadServerFactory extends Factory
{
    public function definition(): array
    {
        $randomId = fake()->numberBetween(1, 1084);
        $videoId = fake()->randomElement([5, 10, 15, 20, 30, 60]);
        $audioId = fake()->numberBetween(1, 15);
        $documentId = fake()->numberBetween(1, 15);
        $applicationId = fake()->numberBetween(1, 15);
        $otherId = fake()->numberBetween(1, 15);

        $dynamicImageUrl = "https://picsum.photos/id/{$randomId}/640/480";

        $dynamicVideoUrl = "https://samplelib.com/lib/preview/mp4/sample-{$videoId}s.mp4";

        $dynamicAudioUrl = "https://www.soundhelix.com/examples/mp3/SoundHelix-Song-{$audioId}.mp3";

        $dynamicDocumentUrl = match ($documentId % 3) {
            0 => "https://www.w3.org/WAI/ER/tests/xhtml/testfiles/resources/pdf/dummy.pdf",
            1 => "https://file-examples.com/storage/fe1ccc/sample{$documentId}.docx",
            default => "https://file-examples.com/storage/fe1ddd/sample{$documentId}.xlsx",
        };

        $dynamicApplicationUrl = match ($applicationId % 3) {
            0 => "https://7-zip.org/a/7z2401-x64.exe",
            1 => "https://7-zip.org/a/7z2401.exe",
            default => "https://file-examples.com/wp-content/uploads/2017/02/zip_{$applicationId}MB.zip",
        };

        $dynamicOtherUrl = "https://speed.hetzner.de/{$otherId}MB.bin";

        $user = User::find(1) ?? null;
        $upload = Upload::where("is_active", true)->inRandomOrder()->first();

        $name = $this->faker->words(3, true);
        $url = null;
        $sortUrl = null;

        if ($upload) {
            switch ($upload->uploadType->name) {
                case 'Image':
                    $url = $dynamicImageUrl;
                    break;
                case 'Video':
                    $url = $dynamicVideoUrl;
                    break;
                case 'Audio':
                    $url = $dynamicAudioUrl;
                    break;
                case 'Document':
                    $url = $dynamicDocumentUrl;
                    break;
                case 'Application':
                    $url = $dynamicApplicationUrl;
                    break;
                default:
                    $url = $dynamicOtherUrl;
            }
        }

        return [
            'name' => $name,
            'url' => $url,
            'sort_url' => $sortUrl,
            'upload_id' => $upload?->id ?? null,
            'created_by_id' => $user?->id ?? 1,
        ];
    }
}
