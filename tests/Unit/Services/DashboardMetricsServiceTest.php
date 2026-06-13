<?php

namespace Tests\Unit\Services;

use App\Enums\OpinionStatus;
use App\Models\Opinion;
use App\Models\User;
use App\Services\DashboardMetricsService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class DashboardMetricsServiceTest extends TestCase
{
    use RefreshDatabase;

    protected DashboardMetricsService $service;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        $this->service = new DashboardMetricsService();
    }

    public function test_returns_correct_structure(): void
    {
        $user = $this->createMember();

        $metrics = $this->service->forUser($user);

        $this->assertIsArray($metrics);
        $this->assertArrayHasKey('total', $metrics);
        $this->assertArrayHasKey('drafts', $metrics);
        $this->assertArrayHasKey('pending', $metrics);
        $this->assertArrayHasKey('published', $metrics);
        $this->assertArrayHasKey('comments', $metrics);
        $this->assertArrayHasKey('likes', $metrics);
        $this->assertArrayHasKey('change_total', $metrics);
        $this->assertArrayHasKey('change_published', $metrics);
        $this->assertArrayHasKey('change_pending', $metrics);
    }

    public function test_counts_zero_for_user_with_no_opinions(): void
    {
        $user = $this->createMember();

        $metrics = $this->service->forUser($user);

        $this->assertEquals(0, $metrics['total']);
        $this->assertEquals(0, $metrics['drafts']);
        $this->assertEquals(0, $metrics['pending']);
        $this->assertEquals(0, $metrics['published']);
    }

    public function test_correctly_counts_draft_opinions(): void
    {
        $user = $this->createMember();

        Opinion::factory()->count(2)->create([
            'user_id' => $user->id,
            'status' => OpinionStatus::Draft,
        ]);

        $metrics = $this->service->forUser($user);

        $this->assertEquals(2, $metrics['drafts']);
        $this->assertEquals(2, $metrics['total']);
    }

    public function test_correctly_counts_pending_opinions(): void
    {
        $user = $this->createMember();

        Opinion::factory()->count(3)->create([
            'user_id' => $user->id,
            'status' => OpinionStatus::Pending,
        ]);

        $metrics = $this->service->forUser($user);

        $this->assertEquals(3, $metrics['pending']);
        $this->assertEquals(3, $metrics['total']);
    }

    public function test_correctly_counts_published_opinions(): void
    {
        $user = $this->createMember();

        Opinion::factory()->count(4)->create([
            'user_id' => $user->id,
            'status' => OpinionStatus::Published,
            'published_at' => now(),
        ]);

        $metrics = $this->service->forUser($user);

        $this->assertEquals(4, $metrics['published']);
        $this->assertEquals(4, $metrics['total']);
    }

    public function test_mixed_status_counts(): void
    {
        $user = $this->createMember();

        Opinion::factory()->create(['user_id' => $user->id, 'status' => OpinionStatus::Draft]);
        Opinion::factory()->create(['user_id' => $user->id, 'status' => OpinionStatus::Pending]);
        Opinion::factory()->create(['user_id' => $user->id, 'status' => OpinionStatus::Published, 'published_at' => now()]);

        $metrics = $this->service->forUser($user);

        $this->assertEquals(3, $metrics['total']);
        $this->assertEquals(1, $metrics['drafts']);
        $this->assertEquals(1, $metrics['pending']);
        $this->assertEquals(1, $metrics['published']);
    }

    public function test_result_is_cached(): void
    {
        $user = $this->createMember();

        Opinion::factory()->create([
            'user_id' => $user->id,
            'status' => OpinionStatus::Draft,
        ]);

        // First call
        $metrics1 = $this->service->forUser($user);

        // Add another opinion
        Opinion::factory()->create([
            'user_id' => $user->id,
            'status' => OpinionStatus::Draft,
        ]);

        // Second call should return cached result
        $metrics2 = $this->service->forUser($user);

        $this->assertEquals($metrics1['total'], $metrics2['total']);
        $this->assertEquals(1, $metrics2['total']); // Still 1 because cached
    }

    public function test_forget_clears_cache(): void
    {
        $user = $this->createMember();

        Opinion::factory()->create([
            'user_id' => $user->id,
            'status' => OpinionStatus::Draft,
        ]);

        $this->service->forUser($user);

        // Add another opinion
        Opinion::factory()->create([
            'user_id' => $user->id,
            'status' => OpinionStatus::Draft,
        ]);

        // Clear cache
        $this->service->forget($user->id);

        // Get fresh metrics
        $metrics = $this->service->forUser($user);

        $this->assertEquals(2, $metrics['total']);
    }

    public function test_change_values_are_strings(): void
    {
        $user = $this->createMember();

        $metrics = $this->service->forUser($user);

        $this->assertIsString($metrics['change_total']);
        $this->assertIsString($metrics['change_published']);
        $this->assertIsString($metrics['change_pending']);
    }

    public function test_separate_users_have_separate_cache(): void
    {
        $user1 = $this->createMember();
        $user2 = $this->createMember(['email' => 'member2@test.com']);

        Opinion::factory()->count(2)->create([
            'user_id' => $user1->id,
            'status' => OpinionStatus::Published,
            'published_at' => now(),
        ]);

        Opinion::factory()->count(3)->create([
            'user_id' => $user2->id,
            'status' => OpinionStatus::Published,
            'published_at' => now(),
        ]);

        $metrics1 = $this->service->forUser($user1);
        $metrics2 = $this->service->forUser($user2);

        $this->assertEquals(2, $metrics1['total']);
        $this->assertEquals(3, $metrics2['total']);
    }
}