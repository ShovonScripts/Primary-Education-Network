<?php

namespace Database\Factories;

use App\Models\Division;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class DivisionFactory extends Factory
{
    protected $model = Division::class;

    public function definition(): array
    {
        $name = fake()->unique()->state();

        return [
            'name' => $name,
            'name_bn' => $name,
            'slug' => Str::slug($name),
        ];
    }
}
