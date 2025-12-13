<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class UploadDownloadResolutionFactory extends Factory
{
    public function definition(): array
    {
        $user = User::where("id", 1)->first() ?? null;

        $name        = $this->faker->name();
        $brief       = $this->faker->sentence();
        return [
            'name'          => $name,
            'brief'         => $brief,
            "created_by_id" => $user?->id ?? "1",
        ];
    }
}
