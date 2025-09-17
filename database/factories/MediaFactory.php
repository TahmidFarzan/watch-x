<?php
namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class MediaFactory extends Factory
{
    public function definition(): array
    {
        $user = User::where("id", 1)->first() ?? null;
        $name = $this->faker->name();
        return [
            'name'                  => $name,
            'collection_name'       => 'default',
            "file_name"             => null,
            'mime_type'             => "text/plain",
            'disk'                  => "public",
            'conversions_disk'      => "public",
            'manipulations'         => [],
            'custom_properties'     => ["alt" => $name, "caption" => $name],
            'generated_conversions' => [],
            'responsive_images'     => [],
            'order_column'          => 1,
            "model_type"            => $user?->getMorphClass() ?? "App\Models\User",
            "model_id"              => $user?->id ?? "1",
            "media_type"            => "Url",
            "url"                   => "https://dummyimage.com/512x512/d9d9d9/080808.png",
            "created_by_id"         => $user?->id ?? "1",
        ];
    }
}

