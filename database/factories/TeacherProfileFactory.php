<?php

namespace Database\Factories;

use App\Models\TeacherProfile;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class TeacherProfileFactory extends Factory
{
    protected $model = TeacherProfile::class;

    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'employee_id' => fake()->unique()->numerify('EMP-#####'),
            'qualifications' => fake()->sentence(),
            'experience_years' => fake()->numberBetween(1, 35),
            'social_links' => [
                'facebook' => 'https://facebook.com/' . fake()->userName(),
                'twitter' => 'https://twitter.com/' . fake()->userName(),
                'linkedin' => 'https://linkedin.com/in/' . fake()->userName(),
            ],
            'is_public' => true,
            'is_featured' => fake()->boolean(15),
        ];
    }
}
