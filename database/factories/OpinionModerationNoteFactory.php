<?php

namespace Database\Factories;

use App\Models\Opinion;
use App\Models\OpinionModerationNote;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OpinionModerationNoteFactory extends Factory
{
    protected $model = OpinionModerationNote::class;

    public function definition(): array
    {
        return [
            'opinion_id' => Opinion::factory(),
            'user_id' => User::factory(),
            'type' => fake()->randomElement(['note', 'warning', 'info']),
            'note' => fake()->paragraph(),
            'meta' => ['section' => fake()->word()],
        ];
    }
}
