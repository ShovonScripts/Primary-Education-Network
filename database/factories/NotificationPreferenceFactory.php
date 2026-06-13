<?php

namespace Database\Factories;

use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class NotificationPreferenceFactory extends Factory
{
    protected $model = NotificationPreference::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'opinion_approved' => fake()->boolean(80),
            'opinion_rejected' => fake()->boolean(80),
            'opinion_published' => fake()->boolean(80),
            'event_registration' => fake()->boolean(80),
            'event_reminder' => fake()->boolean(80),
            'resource_published' => fake()->boolean(80),
        ];
    }
}
