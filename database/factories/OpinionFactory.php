<?php

namespace Database\Factories;

use App\Enums\OpinionStatus;
use App\Models\Opinion;
use App\Models\OpinionCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class OpinionFactory extends Factory
{
    protected $model = Opinion::class;

    public function definition(): array
    {
        $sentences = fake()->sentences(8);
        $title = fake()->sentence(6);
        $status = fake()->randomElement(OpinionStatus::cases());

        return [
            'user_id' => User::factory(),
            'category_id' => OpinionCategory::inRandomOrder()->first()?->id ?? 1,
            'title' => $title,
            'content' => implode("\n\n", array_map(fn ($s) => "<p>{$s}</p>", $sentences)),
            'summary' => fake()->optional(0.8)->paragraph(2),
            'reading_time' => fake()->numberBetween(3, 12),
            'view_count' => fake()->numberBetween(0, 1500),
            'is_featured' => fake()->boolean(10),
            'is_on_homepage' => fake()->boolean(15),
            'status' => $status->value,
            'submitted_at' => in_array($status, [OpinionStatus::Pending, OpinionStatus::Approved, OpinionStatus::Published, OpinionStatus::Rejected])
                ? fake()->dateTimeThisMonth()
                : null,
            'published_at' => $status === OpinionStatus::Published
                ? fake()->dateTimeThisMonth()
                : null,
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OpinionStatus::Published->value,
            'is_featured' => false,
            'is_on_homepage' => false,
            'submitted_at' => now()->subDays(rand(1, 14)),
            'published_at' => now()->subDays(rand(0, 7)),
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OpinionStatus::Pending->value,
            'submitted_at' => now()->subDays(rand(1, 5)),
            'published_at' => null,
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn (array $attributes) => [
            'is_featured' => true,
            'status' => OpinionStatus::Published->value,
            'published_at' => now(),
        ]);
    }

    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => OpinionStatus::Draft->value,
            'submitted_at' => null,
            'published_at' => null,
        ]);
    }
}
