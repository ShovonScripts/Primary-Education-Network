<?php

namespace Database\Factories;

use App\Models\Permission;
use Illuminate\Database\Eloquent\Factories\Factory;

class PermissionFactory extends Factory
{
    protected $model = Permission::class;

    public function definition(): array
    {
        $name = fake()->unique()->word();

        return [
            'name' => $name,
            'guard_name' => 'web',
            'display_name' => ucfirst($name),
            'group' => fake()->randomElement(['users', 'opinions', 'events', 'resources', 'system']),
        ];
    }
}
