<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class UploadTypeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name' => $this->faker->name(),
            'description' => $$this->faker->sentence(),
        ];
    }
}
