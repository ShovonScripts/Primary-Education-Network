<?php

namespace Database\Factories;

use App\Models\Resource;
use App\Models\ResourceDownload;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class ResourceDownloadFactory extends Factory
{
    protected $model = ResourceDownload::class;

    public function definition(): array
    {
        return [
            'resource_id' => Resource::factory(),
            'user_id' => User::factory(),
            'ip_address' => fake()->ipv4(),
            'downloaded_at' => fake()->dateTimeThisMonth(),
        ];
    }
}
