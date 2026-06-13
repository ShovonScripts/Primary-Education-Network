<?php

namespace Database\Factories;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Factories\Factory;

class SettingFactory extends Factory
{
    protected $model = Setting::class;

    public function definition(): array
    {
        $type = fake()->randomElement(['string', 'boolean', 'integer']);
        $value = match ($type) {
            'boolean' => fake()->boolean() ? 'true' : 'false',
            'integer' => (string) fake()->numberBetween(1, 100),
            default => fake()->sentence(),
        };

        return [
            'key' => fake()->unique()->word(),
            'value' => $value,
            'group' => fake()->randomElement(['general', 'appearance', 'notifications', 'system']),
            'type' => $type,
            'label' => fake()->words(2, true),
        ];
    }
}
