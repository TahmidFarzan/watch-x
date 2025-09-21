<?php
namespace Database\Factories;

use App\Models\UploadCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UploadCategoryFactory extends Factory
{
    public function definition(): array
    {
        $user   = User::where("id", 1)->first() ?? null;
        $parent = UploadCategory::where("is_active", true)->inRandomOrder()->first() ?? null;

        $name        = $this->faker->name();
        $brief       = $this->faker->sentence();
        $description = $this->faker->sentence(100);

        return [
            'name'          => $name,
            'brief'         => $brief,
            'description'   => $description,
            "is_active"     => $this->faker->boolean(80),
            'parent_id'     => $parent?->id ?? null,
            'seo_title'     => $name,
            'seo_brief'     => $brief,
            'seo_keywords'  => null,
            "created_by_id" => $user?->id ?? "1",
        ];
    }
}
