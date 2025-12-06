<?php
namespace Database\Factories;

use App\Models\UploadCategory;
use App\Models\UploadType;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UploadFactory extends Factory
{
    public function definition(): array
    {
        $randomImageId = fake()->numberBetween(1, 1000);
        $randomVidoeId = fake()->randomElement([5, 10, 15, 20]);

        $user           = User::find(1) ?? null;
        $uploadCategory = UploadCategory::where("is_active", true)->inRandomOrder()->first() ?? null;
        $uploadType     = UploadType::inRandomOrder()->first() ?? null;

        $name        = $this->faker->words(3, true);
        $brief       = $this->faker->sentence(8);
        $description = $this->faker->paragraphs(3, true);

        $featureImageUrl    = "https://picsum.photos/640/480?random={$randomImageId}";
        $featureVideoUrl    = "https://samplelib.com/lib/preview/mp4/sample-" . $randomVidoeId . "s.mp4";
        $socialThumbnailUrl = "https://picsum.photos/640/480?random={$randomImageId}";

        return [
            'name'                 => $name,
            'brief'                => $brief,
            'description'          => $description,

            'is_active'            => $this->faker->boolean(80),
            'upload_category_id'   => $uploadCategory?->id ?? 1,
            'upload_type_id'       => $uploadType?->id ?? 1,

            'seo_title'            => $name,
            'seo_brief'            => $brief,
            'seo_keywords'         => null,

            'created_by_id'        => $user?->id ?? 1,

            'feature_image_url'    => $featureImageUrl,
            'feature_video_url'    => $featureVideoUrl,
            'social_thumbnail_url' => $socialThumbnailUrl,
        ];
    }
}
