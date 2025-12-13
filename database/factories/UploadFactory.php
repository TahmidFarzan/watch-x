<?php
namespace Database\Factories;

use App\Models\UploadCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UploadFactory extends Factory
{
    public function definition(): array
    {
        $randomImageId = fake()->numberBetween(1, 1000);

        $user           = User::find(1) ?? null;
        $uploadCategory = UploadCategory::where('is_active', true)->inRandomOrder()->first() ?? null;

        $name        = $this->faker->words(3, true);
        $brief       = $this->faker->sentence(8);
        $description = $this->faker->paragraphs(3, true);
        $isActive    = $this->faker->boolean(80);
        $isTrending  = $this->faker->boolean(55);

        $releasedDate = $this->faker->dateTimeBetween('-2 years', 'now');

        $featureImageUrl    = "https://picsum.photos/640/480?random={$randomImageId}";
        $socialThumbnailUrl = "https://picsum.photos/640/480?random={$randomImageId}";

        return [
            'name'                 => $name,
            'brief'                => $brief,
            'description'          => $description,

            'released_date'        => $releasedDate,
            'is_active'            => $isActive,
            'is_trending'          => $isTrending,
            'upload_category_id'   => $uploadCategory?->id ?? 1,

            'seo_title'            => $name,
            'seo_brief'            => $brief,
            'seo_keywords'         => null,

            'created_by_id'        => $user?->id ?? 1,

            'feature_image_url'    => $featureImageUrl,
            'social_thumbnail_url' => $socialThumbnailUrl,
        ];
    }
}
