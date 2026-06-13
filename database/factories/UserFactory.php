<?php

namespace Database\Factories;

use App\Enums\Designation;
use App\Enums\Gender;
use App\Enums\Specialization;
use App\Enums\UserStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'remember_token' => Str::random(10),
            'mobile' => '017' . fake()->numerify('########'),
            'dob' => fake()->date('Y-m-d', '2000-01-01'),
            'gender' => fake()->randomElement(Gender::cases())->value,
            'school' => fake()->company() . ' প্রাথমিক বিদ্যালয়',
            'designation' => fake()->randomElement(Designation::cases())->value,
            'bio' => fake()->optional(0.7)->paragraph(),
            'specialization' => fake()->randomElement(Specialization::cases())->value,
            'status' => UserStatus::Active->value,
            'last_login_at' => fake()->optional(0.8)->dateTimeThisMonth(),
        ];
    }

    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => UserStatus::Pending->value,
        ]);
    }

    public function suspended(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => UserStatus::Suspended->value,
        ]);
    }
}
