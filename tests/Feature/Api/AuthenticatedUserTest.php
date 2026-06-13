<?php

namespace Tests\Feature\Api;

use App\Http\Resources\V1\UserResource;
use Tests\TestCase;

class AuthenticatedUserTest extends TestCase
{
    public function test_user_endpoint_requires_authentication(): void
    {
        $response = $this->getJson('/api/v1/user');

        $response->assertUnauthorized();
    }

    public function test_user_endpoint_returns_authenticated_user(): void
    {
        $user = $this->createMember();
        $token = $user->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/v1/user');

        $response->assertOk();
        $response->assertJsonPath('data.id', $user->id);
        $response->assertJsonPath('data.email', $user->email);

        // Verify shape matches UserResource (roles is omitted unless relationship is loaded)
        $response->assertJsonStructure([
            'data' => [
                'id',
                'name',
                'email',
                'mobile',
                'designation',
                'school',
                'status',
                'photo',
                'created_at',
            ],
        ]);
    }
}