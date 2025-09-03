<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class UploadCategoryFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
			'brief' => fake()->sentence(),
			'description' => fake()->sentence(),
			"is_active" => false,
			'parent_id' => null,
            'seo_title' => null,
            'seo_brief' => null,
            'seo_keywords' => null,
        ];
    }
}
