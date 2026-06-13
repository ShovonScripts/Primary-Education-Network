<?php

namespace Tests\Feature\Api;

use Tests\TestCase;

class HealthCheckTest extends TestCase
{
    public function test_health_check_returns_success(): void
    {
        $response = $this->getJson('/api/health');

        $response->assertOk();
        $response->assertJsonStructure([
            'status',
            'timestamp',
            'duration_ms',
            'checks' => [
                'database', 'cache', 'storage', 'queue', 'schedule',
            ],
        ]);
    }

    public function test_health_check_database_healthy(): void
    {
        $response = $this->getJson('/api/health');

        $response->assertJsonPath('checks.database.healthy', true);
    }

    public function test_api_user_endpoint_requires_authentication(): void
    {
        $response = $this->getJson('/api/v1/user');

        $response->assertUnauthorized();
    }

    public function test_api_user_endpoint_returns_user(): void
    {
        $member = $this->createMember();
        $token = $member->createToken('test-token')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/user');

        $response->assertOk();
        $response->assertJsonPath('data.id', $member->id);
        $response->assertJsonPath('data.email', $member->email);
    }

    public function test_geo_location_endpoints(): void
    {
        $response = $this->getJson('/api/divisions');
        $response->assertOk();

        $divisions = $response->json();
        if (!empty($divisions)) {
            $divisionId = $divisions[0]['id'];
            $response = $this->getJson("/api/divisions/{$divisionId}/districts");
            $response->assertOk();
        }
    }

    public function test_search_endpoint_works(): void
    {
        $response = $this->get(route('search', ['q' => 'test']));
        $response->assertStatus(200);
    }

    public function test_search_requires_min_length(): void
    {
        $response = $this->get(route('search', ['q' => 'x']));
        $response->assertRedirect();
    }
}
