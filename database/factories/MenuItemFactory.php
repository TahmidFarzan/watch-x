<?php
namespace Database\Factories;

use App\Models\Menu;
use App\Models\MenuItem;
use App\Models\UploadCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class MenuItemFactory extends Factory
{
    public function definition(): array
    {
        $user = User::where("id", 1)->first() ?? null;
        $menu = Menu::where("is_header", true)->first() ?? null;

        $name     = Str::ucfirst($this->faker->words(2, true));
        $position = MenuItem::where("menu_id", ($menu?->id ?? "1"))->max("position") + 1;
        $isCustom = $this->faker->boolean(30);
        $url      = ($isCustom == true) ? ($this->faker->url() ?? "") : null;

        $parentId      = null;
        $menuModelType = null;
        $menuModelId   = null;

        if (! $isCustom) {
            $uploadCategory = UploadCategory::where("is_active", true)->whereNull("parent_id")->inRandomOrder()->first() ?? null;
            if ($uploadCategory) {
                $name          = $uploadCategory->name;
                $isActive      = $uploadCategory->is_active;
                $menuModelId   = $uploadCategory->id ?? null;
                $menuModelType = $uploadCategory->getMorphClass() ?? null;
            }

        }

        return [
            "menu_id"         => $menu?->id ?? "2",
            'name'            => $name,
            'position'        => $position,
            'is_custom'       => $isCustom,
            'url'             => $url,
            'parent_id'       => $parentId,
            "menu_model_type" => $menuModelType,
            "menu_model_id"   => $menuModelId,

            "created_by_id"   => $user?->id ?? "1",
        ];
    }
}
