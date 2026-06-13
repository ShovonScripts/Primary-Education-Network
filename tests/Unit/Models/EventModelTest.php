<?php

namespace Tests\Unit\Models;

use App\Enums\EventStatus;
use App\Models\Event;
use Tests\TestCase;

class EventModelTest extends TestCase
{
    public function test_factory_creates_valid_event(): void
    {
        $event = Event::factory()->create();
        $this->assertNotNull($event->title);
        $this->assertNotNull($event->slug);
        $this->assertNotNull($event->organizer);
    }

    public function test_published_scope(): void
    {
        Event::factory()->count(2)->published()->create();
        Event::factory()->draft()->create();

        $this->assertEquals(2, Event::published()->count());
    }

    public function test_upcoming_scope(): void
    {
        Event::factory()->published()->create(['start_date' => now()->addMonth()]);
        Event::factory()->published()->create(['start_date' => now()->subDay()]);

        $this->assertEquals(1, Event::upcoming()->count());
    }

    public function test_past_scope(): void
    {
        Event::factory()->create(['end_date' => now()->subDay(), 'status' => EventStatus::Completed]);
        Event::factory()->create(['end_date' => now()->addDay(), 'status' => EventStatus::Published]);

        $this->assertEquals(1, Event::past()->count());
    }

    public function test_featured_scope(): void
    {
        Event::factory()->count(2)->featured()->create();
        Event::factory()->count(3)->create();

        $this->assertEquals(2, Event::featured()->count());
    }

    public function test_auto_slugs(): void
    {
        $event = Event::factory()->create(['title' => 'Test Event Title']);
        $this->assertStringStartsWith('test-event-title', $event->slug);
    }

    public function test_has_registrations_relation(): void
    {
        $event = Event::factory()->create();
        $this->assertCount(0, $event->registrations);
    }

    public function test_has_organizer_relation(): void
    {
        $event = Event::factory()->create();
        $this->assertNotNull($event->organizer);
    }

    public function test_ongoing_scope(): void
    {
        Event::factory()->count(2)->ongoing()->create();
        Event::factory()->published()->create(['start_date' => now()->addMonth()]);

        $this->assertEquals(2, Event::ongoing()->count());
    }
}
