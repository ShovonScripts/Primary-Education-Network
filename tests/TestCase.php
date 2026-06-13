<?php

namespace Tests;

use App\Models\User;
use Database\Seeders\DivisionSeeder;
use Database\Seeders\DistrictSeeder;
use Database\Seeders\OpinionCategorySeeder;
use Database\Seeders\ResourceCategorySeeder;
use Database\Seeders\RolePermissionSeeder;
use Database\Seeders\UpazilaSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\WithFaker;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase, WithFaker;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            DivisionSeeder::class,
            DistrictSeeder::class,
            UpazilaSeeder::class,
            RolePermissionSeeder::class,
            OpinionCategorySeeder::class,
            ResourceCategorySeeder::class,
        ]);
    }

    protected function createAdmin(array $overrides = []): User
    {
        $user = User::factory()->create(array_merge([
            'email' => 'admin@test.com',
        ], $overrides));

        $user->assignRole('admin');

        return $user;
    }

    protected function createMember(array $overrides = []): User
    {
        $user = User::factory()->create(array_merge([
            'email' => 'member@test.com',
        ], $overrides));

        $user->assignRole('member');

        return $user;
    }

    protected function createPendingMember(array $overrides = []): User
    {
        $user = User::factory()->pending()->create(array_merge([
            'email' => 'pending@test.com',
        ], $overrides));

        $user->assignRole('member');

        return $user;
    }

    protected function loginAsAdmin(): User
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        return $admin;
    }

    protected function loginAsMember(): User
    {
        $member = $this->createMember();
        $this->actingAs($member);

        return $member;
    }

    protected function assertForbidden(): void
    {
        $this->assertTrue(in_array($this->response->status(), [403, 404]),
            'Expected 403/403 but got ' . $this->response->status()
        );
    }
}
