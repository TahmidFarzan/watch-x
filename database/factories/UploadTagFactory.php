<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UploadTagFactory extends Factory
{
    public function definition(): array
    {
        $user = User::where("id", 1)->first() ?? null;

        $name        = $this->faker->name();
        $brief       = $this->faker->sentence();
        $description = $this->faker->sentence(50);
        $isActive    = $this->faker->boolean(80);
        return [
            'name'          => $name,
            'brief'         => $brief,
            'description'   => $description,
            'seo_title'     => $name,
            'seo_brief'     => $brief,
            'seo_keywords'  => null,
            'is_active'     => $isActive,
            "created_by_id" => $user?->id ?? "1",
        ];
    }
}
