<?php
namespace Database\Factories;

use App\Models\Menu;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ThemeFactory extends Factory
{
    public function definition(): array
    {
        $user = User::where("id", 1)->first() ?? null;

        $name       = Str::ucfirst($this->faker->words(2, true));
        $topbarMenu = Menu::where("is_topbar", true)->first() ?? null;
        $headerMenu = Menu::where("is_header", true)->first() ?? null;
        $footerMenu = Menu::where("is_footer", true)->first() ?? null;
        $isActive   = $this->faker->boolean(50);
        return [
            'name'            => $name,
            "topbar_menu_id"  => $headerMenu?->id ?? null,
            "header_menu_id" => $topbarMenu?->id ?? null,
            "footer_menu_id"  => $footerMenu?->id ?? null,

            "created_by_id"   => $user?->id ?? "1",
            'is_active'       => $isActive,
        ];
    }
}
