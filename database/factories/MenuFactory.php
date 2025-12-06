<?php
namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class MenuFactory extends Factory
{
    public function definition(): array
    {
        $user = User::where("id", 1)->first() ?? null;

        $name     = Str::ucfirst($this->faker->words(2, true));
        $isTopbar = $this->faker->boolean(20);
        $isHeader = $this->faker->boolean(30);
        $isFooter = $this->faker->boolean(40);
        $isActive = $this->faker->boolean(50);

        return [
            'name'          => $name,
            'is_topbar'     => $isTopbar,
            'is_header'     => $isHeader,
            'is_footer'     => $isFooter,
            'is_active'     => $isActive,
            "created_by_id" => $user?->id ?? "1",
        ];
    }
}
