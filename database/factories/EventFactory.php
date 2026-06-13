<?php

namespace Database\Factories;

use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class EventFactory extends Factory
{
    protected $model = Event::class;

    public function definition(): array
    {
        $title = fake()->sentence(4);

        return [
            'user_id' => User::factory(),
            'title' => $title,
            'description' => fake()->paragraphs(3, true),
            'location' => fake()->city() . ', ' . fake()->country(),
            'event_type' => fake()->randomElement(['seminar', 'workshop', 'conference', 'training', 'meeting']),
            'event_category' => fake()->randomElement(['academic', 'administrative', 'cultural', 'sports']),
            'start_date' => fake()->dateTimeBetween('+1 week', '+2 months'),
            'end_date' => fn (array $attrs) => (clone $attrs['start_date'])->modify('+' . rand(1, 3) . ' days'),
            'registration_deadline' => fn (array $attrs) => (clone $attrs['start_date'])->modify('-1 week'),
            'capacity' => fake()->numberBetween(20, 500),
            'current_participants' => 0,
            'status' => EventStatus::Draft,
            'is_featured' => false,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => ['status' => EventStatus::Published]);
    }

    public function draft(): static
    {
        return $this->state(fn () => ['status' => EventStatus::Draft]);
    }

    public function cancelled(): static
    {
        return $this->state(fn () => ['status' => EventStatus::Cancelled]);
    }

    public function ongoing(): static
    {
        return $this->state(fn () => [
            'status' => EventStatus::Ongoing,
            'start_date' => now()->subDay(),
            'end_date' => now()->addDay(),
        ]);
    }

    public function past(): static
    {
        return $this->state(fn () => [
            'status' => EventStatus::Completed,
            'start_date' => now()->subMonth(),
            'end_date' => now()->subMonth()->addDays(2),
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true]);
    }
}
