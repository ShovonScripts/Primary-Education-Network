<?php

namespace Database\Factories;

use App\Enums\OpinionStatus;
use App\Models\Opinion;
use App\Models\OpinionStatusHistory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class OpinionStatusHistoryFactory extends Factory
{
    protected $model = OpinionStatusHistory::class;

    public function definition(): array
    {
        $statuses = OpinionStatus::cases();

        return [
            'opinion_id' => Opinion::factory(),
            'user_id' => User::factory(),
            'from_status' => $statuses[0]->value,
            'to_status' => $statuses[1]->value,
            'note' => fake()->optional()->sentence(),
        ];
    }
}
