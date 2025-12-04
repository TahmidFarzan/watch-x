<?php
namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        $user = User::where("id", 1)->first() ?? null;
        return [
            'name'              => $this->faker->name(),
            'email'             => $this->faker->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password'          => static::$password ??= Hash::make('password'),
            'remember_token'    => Str::random(10),
            'birth_date'        => $this->faker->dateTimeBetween('-25 years', '-18 years')->format('Y-m-d'),

            'gender'            => $this->faker->randomElement(['Male', 'Female']),
            'religion'          => $this->faker->randomElement(['Islam', 'Hindu', 'Christian', 'Other']),

            'marital_status'    => $this->faker->randomElement(['Single', 'Married', 'Divorced', 'Separated', 'Other']),
            'profession'        => $this->faker->jobTitle(),
            'mobile'            => "+8801" . $this->faker->numberBetween(3, 9) . $this->faker->numberBetween(10000000, 99999999),

            "created_by_id"     => $user?->id ?? "1",
            'is_administrator'  => false,
            'is_default'        => false,
            "profile_image_url" => "https://i.ibb.co.com/whpjWPcp/user.png",
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn(array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
