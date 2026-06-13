<?php

namespace Database\Factories;

use App\Enums\EventRegistrationStatus;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventRegistrationFactory extends Factory
{
    protected $model = EventRegistration::class;

    public function definition(): array
    {
        return [
            'event_id' => Event::factory(),
            'user_id' => User::factory(),
            'status' => EventRegistrationStatus::Registered,
            'registered_at' => now()->subDays(rand(1, 14)),
        ];
    }

    public function attended(): static
    {
        return $this->state(fn () => [
            'status' => EventRegistrationStatus::Attended,
            'attended_at' => now()->subDays(rand(1, 5)),
        ]);
    }

    public function cancelled(): static
    {
        return $this->state(fn () => ['status' => EventRegistrationStatus::Cancelled]);
    }
}
