<?php

namespace Tests\Feature\Api;

use App\Models\District;
use App\Models\Division;
use App\Models\Upazila;
use Tests\TestCase;

class GeoLocationTest extends TestCase
{
    public function test_divisions_endpoint_returns_list(): void
    {
        $response = $this->getJson('/api/divisions');

        $response->assertOk();
        $response->assertJsonStructure([
            '*' => ['id', 'name', 'slug'],
        ]);

        // Verify data is not empty (seeders populate data)
        $this->assertNotEmpty($response->json());
    }

    public function test_divisions_districts_endpoint_returns_districts(): void
    {
        $division = Division::first();

        $response = $this->getJson("/api/divisions/{$division->id}/districts");

        $response->assertOk();
        $response->assertJsonStructure([
            '*' => ['id', 'name'],
        ]);
    }

    public function test_districts_upazilas_endpoint_returns_upazilas(): void
    {
        $district = District::first();

        $response = $this->getJson("/api/districts/{$district->id}/upazilas");

        $response->assertOk();
        $response->assertJsonStructure([
            '*' => ['id', 'name'],
        ]);
    }
}