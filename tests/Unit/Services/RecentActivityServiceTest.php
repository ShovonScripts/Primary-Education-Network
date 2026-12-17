<?php

namespace Tests\Unit\Services;

use App\Enums\ActivityType;
use App\Enums\OpinionStatus;
use App\Models\Activity;
use App\Models\Opinion;
use App\Models\OpinionStatusHistory;
use App\Services\RecentActivityService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Collection;
use Tests\TestCase;

class RecentActivityServiceTest extends TestCase
{
    use RefreshDatabase;

    protected RecentActivityService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new RecentActivityService;
    }

    public function test_returns_empty_collection_for_user_with_no_activity(): void
    {
        $user = $this->createMember();

        $activities = $this->service->forUser($user);

        $this->assertInstanceOf(Collection::class, $activities);
        $this->assertTrue($activities->isEmpty());
    }

    public function test_returns_activities_for_user(): void
    {
        $user = $this->createMember();

        Activity::factory()->count(3)->create([
            'user_id' => $user->id,
            'type' => ActivityType::OpinionSubmitted,
        ]);

        $activities = $this->service->forUser($user);

        $this->assertCount(3, $activities);
    }

    public function test_returns_only_activities_for_specific_user(): void
    {
        $user1 = $this->createMember();
        $user2 = $this->createMember(['email' => 'user2@test.com']);

        Activity::factory()->count(2)->create([
            'user_id' => $user1->id,
            'type' => ActivityType::OpinionSubmitted,
        ]);

        Activity::factory()->count(3)->create([
            'user_id' => $user2->id,
            'type' => ActivityType::OpinionSubmitted,
        ]);

        $activities = $this->service->forUser($user1);

        $this->assertCount(2, $activities);
    }

    public function test_respects_limit_parameter(): void
    {
        $user = $this->createMember();

        Activity::factory()->count(10)->create([
            'user_id' => $user->id,
            'type' => ActivityType::OpinionSubmitted,
        ]);

        $activities = $this->service->forUser($user, 5);

        $this->assertCount(5, $activities);
    }

    public function test_includes_status_histories(): void
    {
        $user = $this->createMember();

        $opinion = Opinion::factory()->create([
            'user_id' => $user->id,
            'status' => OpinionStatus::Published,
            'published_at' => now(),
        ]);

        OpinionStatusHistory::factory()->create([
            'opinion_id' => $opinion->id,
            'user_id' => $user->id,
            'to_status' => OpinionStatus::Published,
        ]);

        $activities = $this->service->forUser($user);

        $this->assertFalse($activities->isEmpty());
    }

    public function test_activity_format_contains_required_keys(): void
    {
        $user = $this->createMember();

        Activity::factory()->create([
            'user_id' => $user->id,
            'type' => ActivityType::OpinionSubmitted,
        ]);

        $activities = $this->service->forUser($user);

        $activity = $activities->first();
        $this->assertArrayHasKey('icon', $activity);
        $this->assertArrayHasKey('color', $activity);
        $this->assertArrayHasKey('text', $activity);
        $this->assertArrayHasKey('time', $activity);
        $this->assertArrayHasKey('timestamp', $activity);
    }

    public function test_activity_icon_is_svg_string(): void
    {
        $user = $this->createMember();

        Activity::factory()->create([
            'user_id' => $user->id,
            'type' => ActivityType::OpinionSubmitted,
        ]);

        $activities = $this->service->forUser($user);

        $this->assertStringStartsWith('<svg', $activities->first()['icon']);
    }

    public function test_activities_are_sorted_by_timestamp_descending(): void
    {
        $user = $this->createMember();

        Activity::factory()->create([
            'user_id' => $user->id,
            'type' => ActivityType::OpinionSubmitted,
            'created_at' => now()->subDays(5),
        ]);

        Activity::factory()->create([
            'user_id' => $user->id,
            'type' => ActivityType::ProfileUpdated,
            'created_at' => now()->subDays(2),
        ]);

        Activity::factory()->create([
            'user_id' => $user->id,
            'type' => ActivityType::OpinionPublished,
            'created_at' => now(),
        ]);

        $activities = $this->service->forUser($user);

        $timestamps = $activities->pluck('timestamp');
        $this->assertTrue($timestamps->first()->gt($timestamps->last()));
    }

    public function test_activity_with_subject_includes_subject_label(): void
    {
        $user = $this->createMember();

        $opinion = Opinion::factory()->create([
            'user_id' => $user->id,
            'title' => 'Test Opinion Title',
            'status' => OpinionStatus::Published,
        ]);

        Activity::factory()->create([
            'user_id' => $user->id,
            'type' => ActivityType::OpinionSubmitted,
            'subject_type' => Opinion::class,
            'subject_id' => $opinion->id,
        ]);

        $activities = $this->service->forUser($user);

        $this->assertStringContainsString('Test Opinion Title', $activities->first()['text']);
    }

    public function test_status_history_format_contains_required_keys(): void
    {
        $user = $this->createMember();

        $opinion = Opinion::factory()->create([
            'user_id' => $user->id,
            'status' => OpinionStatus::Pending,
        ]);

        OpinionStatusHistory::factory()->create([
            'opinion_id' => $opinion->id,
            'user_id' => $user->id,
            'to_status' => OpinionStatus::Pending,
        ]);

        $activities = $this->service->forUser($user);

        $history = $activities->first();
        $this->assertArrayHasKey('icon', $history);
        $this->assertArrayHasKey('color', $history);
        $this->assertArrayHasKey('text', $history);
        $this->assertArrayHasKey('time', $history);
        $this->assertArrayHasKey('timestamp', $history);
    }

    public function test_status_history_includes_opinion_title(): void
    {
        $user = $this->createMember();

        $opinion = Opinion::factory()->create([
            'user_id' => $user->id,
            'title' => 'My Opinion Title',
            'status' => OpinionStatus::Published,
        ]);

        OpinionStatusHistory::factory()->create([
            'opinion_id' => $opinion->id,
            'user_id' => $user->id,
            'to_status' => OpinionStatus::Published,
        ]);

        $activities = $this->service->forUser($user);

        $this->assertStringContainsString('My Opinion Title', $activities->first()['text']);
    }

    public function test_timestamp_is_carbon_instance(): void
    {
        $user = $this->createMember();

        Activity::factory()->create([
            'user_id' => $user->id,
            'type' => ActivityType::OpinionSubmitted,
        ]);

        $activities = $this->service->forUser($user);

        $this->assertInstanceOf(Carbon::class, $activities->first()['timestamp']);
    }

    public function test_time_is_human_readable_string(): void
    {
        $user = $this->createMember();

        Activity::factory()->create([
            'user_id' => $user->id,
            'type' => ActivityType::OpinionSubmitted,
            'created_at' => now()->subMinutes(5),
        ]);

        $activities = $this->service->forUser($user);

        $this->assertIsString($activities->first()['time']);
    }
}
