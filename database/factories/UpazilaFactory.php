<?php

namespace Database\Factories;

use App\Models\District;
use App\Models\Upazila;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class UpazilaFactory extends Factory
{
    protected $model = Upazila::class;

    public function definition(): array
    {
        $name = fake()->unique()->city();

        return [
            'district_id' => District::factory(),
            'name' => $name,
            'name_bn' => $name,
            'slug' => Str::slug($name),
        ];
    }
}
