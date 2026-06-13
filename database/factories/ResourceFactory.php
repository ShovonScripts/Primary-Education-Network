<?php

namespace Database\Factories;

use App\Enums\ResourceType;
use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

class ResourceFactory extends Factory
{
    protected $model = Resource::class;

    public function definition(): array
    {
        $title = fake()->sentence(5);
        $type = fake()->randomElement(ResourceType::cases());

        return [
            'user_id' => User::factory(),
            'category_id' => ResourceCategory::factory(),
            'title' => $title,
            'description' => fake()->paragraphs(2, true),
            'file' => 'resources/' . Str::random(20) . '.pdf',
            'file_size' => fake()->numberBetween(50000, 5000000),
            'resource_type' => $type,
            'author' => fake()->name(),
            'tags' => fake()->randomElements(['পাঠ্যসূচি', 'শিক্ষক', 'শ্রেণি', 'মূল্যায়ন', 'গবেষণা'], rand(1, 3)),
            'download_count' => fake()->numberBetween(0, 500),
            'is_featured' => false,
            'is_published' => false,
        ];
    }

    public function published(): static
    {
        return $this->state(fn () => [
            'is_published' => true,
            'published_at' => now()->subDays(rand(1, 30)),
        ]);
    }

    public function featured(): static
    {
        return $this->state(fn () => ['is_featured' => true]);
    }

    public function ofType(ResourceType $type): static
    {
        return $this->state(fn () => ['resource_type' => $type]);
    }
}
