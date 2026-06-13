<?php

namespace Tests\Unit\Services;

use App\Enums\EventRegistrationStatus;
use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;
use App\Services\PublicEventService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PublicEventServiceTest extends TestCase
{
    use RefreshDatabase;

    protected PublicEventService $service;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        $this->service = new PublicEventService();
    }

    public function test_get_upcoming_events_returns_paginated_events(): void
    {
        Event::factory()->count(5)->create([
            'status' => EventStatus::Published,
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(11),
        ]);

        $result = $this->service->getUpcomingEvents(3);

        $this->assertEquals(3, $result->perPage());
        $this->assertEquals(5, $result->total());
    }

    public function test_get_upcoming_events_excludes_past_events(): void
    {
        Event::factory()->create([
            'status' => EventStatus::Published,
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(11),
        ]);

        Event::factory()->create([
            'status' => EventStatus::Published,
            'start_date' => now()->subDays(5),
            'end_date' => now()->subDays(4),
        ]);

        $result = $this->service->getUpcomingEvents(12);

        $this->assertEquals(1, $result->total());
    }

    public function test_get_upcoming_events_excludes_draft_events(): void
    {
        Event::factory()->create([
            'status' => EventStatus::Draft,
            'start_date' => now()->addDays(10),
        ]);

        $result = $this->service->getUpcomingEvents(12);

        $this->assertEquals(0, $result->total());
    }

    public function test_get_past_events_returns_paginated_events(): void
    {
        Event::factory()->count(3)->create([
            'status' => EventStatus::Published,
            'start_date' => now()->subDays(10),
            'end_date' => now()->subDays(9),
        ]);

        $result = $this->service->getPastEvents(2);

        $this->assertEquals(2, $result->perPage());
        $this->assertEquals(3, $result->total());
    }

    public function test_get_past_events_ordered_by_start_date_descending(): void
    {
        Event::factory()->create([
            'status' => EventStatus::Published,
            'start_date' => now()->subDays(20),
            'end_date' => now()->subDays(19),
        ]);

        Event::factory()->create([
            'status' => EventStatus::Published,
            'start_date' => now()->subDays(10),
            'end_date' => now()->subDays(9),
        ]);

        $result = $this->service->getPastEvents(12);

        $this->assertEquals(2, $result->total());
        // Most recent should be first
        $this->assertEquals(now()->subDays(10)->startOfDay(), $result->first()->start_date->startOfDay());
    }

    public function test_get_featured_events_returns_cached_collection(): void
    {
        Event::factory()->count(3)->create([
            'status' => EventStatus::Published,
            'is_featured' => true,
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(11),
        ]);

        $result = $this->service->getFeaturedEvents(2);

        $this->assertCount(2, $result);
        $this->assertInstanceOf(\Illuminate\Support\Collection::class, $result);
    }

    public function test_get_featured_events_respects_limit(): void
    {
        Event::factory()->count(6)->create([
            'status' => EventStatus::Published,
            'is_featured' => true,
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(11),
        ]);

        $result = $this->service->getFeaturedEvents(4);

        $this->assertCount(4, $result);
    }

    public function test_get_featured_events_only_includes_upcoming(): void
    {
        Event::factory()->create([
            'status' => EventStatus::Published,
            'is_featured' => true,
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(11),
        ]);

        Event::factory()->create([
            'status' => EventStatus::Published,
            'is_featured' => true,
            'start_date' => now()->subDays(5),
            'end_date' => now()->subDays(4),
        ]);

        $result = $this->service->getFeaturedEvents(4);

        $this->assertCount(1, $result);
    }

    public function test_get_stats_returns_correct_structure(): void
    {
        $result = $this->service->getStats();

        $this->assertIsArray($result);
        $this->assertArrayHasKey('totalUpcoming', $result);
        $this->assertArrayHasKey('totalCompleted', $result);
        $this->assertArrayHasKey('totalRegistrations', $result);
    }

    public function test_get_stats_counts_upcoming_events(): void
    {
        Event::factory()->count(3)->create([
            'status' => EventStatus::Published,
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(11),
        ]);

        Event::factory()->count(2)->create([
            'status' => EventStatus::Published,
            'start_date' => now()->subDays(10),
            'end_date' => now()->subDays(9),
        ]);

        $stats = $this->service->getStats();

        $this->assertEquals(3, $stats['totalUpcoming']);
    }

    public function test_get_stats_counts_completed_events(): void
    {
        Event::factory()->count(2)->create([
            'status' => EventStatus::Published,
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(11),
        ]);

        Event::factory()->count(4)->create([
            'status' => EventStatus::Published,
            'start_date' => now()->subDays(10),
            'end_date' => now()->subDays(9),
        ]);

        $stats = $this->service->getStats();

        $this->assertEquals(4, $stats['totalCompleted']);
    }

    public function test_get_stats_includes_registrations_count(): void
    {
        $user = $this->createMember();
        $event = Event::factory()->create([
            'status' => EventStatus::Published,
            'start_date' => now()->addDays(10),
        ]);

        EventRegistration::factory()->create([
            'event_id' => $event->id,
            'user_id' => $user->id,
            'status' => EventRegistrationStatus::Registered,
        ]);

        $stats = $this->service->getStats();

        $this->assertEquals(1, $stats['totalRegistrations']);
    }

    public function test_events_have_organizer_relation_loaded(): void
    {
        Event::factory()->count(3)->create([
            'status' => EventStatus::Published,
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(11),
        ]);

        $result = $this->service->getUpcomingEvents(12);

        $this->assertTrue($result->first()->relationLoaded('organizer'));
    }

    public function test_events_have_registrations_count_loaded(): void
    {
        Event::factory()->create([
            'status' => EventStatus::Published,
            'start_date' => now()->addDays(10),
            'end_date' => now()->addDays(11),
        ]);

        $result = $this->service->getUpcomingEvents(12);

        $this->assertEquals(0, $result->first()->registrations_count);
    }
}