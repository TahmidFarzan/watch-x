<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name'              => fake()->name(),
            'email'             => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password'          => static::$password ??= Hash::make('password'),
            'remember_token'    => Str::random(10),
            'birth_date'        => fake()->dateTimeBetween('-25 years', '-18 years')->format('Y-m-d'),

            'gender'            => fake()->randomElement(['Male', 'Female']),
            'religion'          => fake()->randomElement(['Islam', 'Hindu', 'Christian', 'Other']),

            'marital_status'    => fake()->randomElement(['Single', 'Married', 'Divorced', 'Separated', 'Other']),
            'profession'        => fake()->jobTitle(),
            'mobile'            => "+8801" . fake()->numberBetween(3, 9) . fake()->numberBetween(10000000, 99999999),

            'updated_at'        => null,
            'created_by_id'     => 1,
            'is_administrator'  => false,
            'is_default'        => false,
            'created_at'        => now(),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }
}
