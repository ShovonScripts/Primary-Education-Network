<?php

namespace Database\Factories;

use App\Enums\ActivityType;
use App\Models\Activity;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ActivityFactory extends Factory
{
    protected $model = Activity::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'type' => fake()->randomElement(ActivityType::cases())->value,
            'description' => fake()->sentence(),
            'subject_type' => fake()->randomElement([\App\Models\Opinion::class, \App\Models\Event::class]),
            'subject_id' => fake()->numberBetween(1, 100),
            'properties' => ['key' => fake()->word()],
        ];
    }
}
