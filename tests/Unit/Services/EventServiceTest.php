<?php

namespace Tests\Unit\Services;

use App\Enums\EventStatus;
use App\Events\EventCancelled;
use App\Events\EventCreated;
use App\Events\EventParticipantRegistered;
use App\Events\EventParticipantUnregistered;
use App\Events\EventPublished;
use App\Services\EventService;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class EventServiceTest extends TestCase
{
    protected EventService $service;

    protected $member;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(EventService::class);
        $this->member = $this->createMember();
        $this->admin = $this->createAdmin();
    }

    public function test_create_draft_creates_event(): void
    {
        Event::fake([EventCreated::class]);

        $event = $this->service->createDraft($this->member, [
            'title' => 'Test Event',
            'description' => 'Test description',
            'location' => 'Test Location',
            'event_type' => 'seminar',
            'start_date' => now()->addMonth(),
            'end_date' => now()->addMonth()->addDay(),
            'capacity' => 100,
        ]);

        $this->assertNotNull($event->id);
        $this->assertEquals(EventStatus::Draft, $event->status);

        Event::assertDispatched(EventCreated::class);
    }

    public function test_publish_event(): void
    {
        Event::fake([EventPublished::class]);

        $event = $this->service->createDraft($this->member, [
            'title' => 'Test Event',
            'description' => 'Test description',
            'location' => 'Test Location',
            'event_type' => 'seminar',
            'start_date' => now()->addMonth(),
            'end_date' => now()->addMonth()->addDay(),
            'capacity' => 100,
        ]);

        $published = $this->service->publish($event, $this->admin);

        $this->assertEquals(EventStatus::Published, $published->status);

        Event::assertDispatched(EventPublished::class);
    }

    public function test_register_participant(): void
    {
        Event::fake([EventParticipantRegistered::class]);

        $event = \App\Models\Event::factory()->published()->create(['capacity' => 100]);

        $this->service->registerParticipant($event, $this->member);

        $this->assertEquals(1, $event->fresh()->current_participants);

        Event::assertDispatched(EventParticipantRegistered::class);
    }

    public function test_register_participant_throws_when_full(): void
    {
        $event = \App\Models\Event::factory()->published()->create([
            'capacity' => 1,
            'current_participants' => 1,
        ]);

        $this->expectException(\RuntimeException::class);
        $this->service->registerParticipant($event, $this->member);
    }

    public function test_register_participant_throws_duplicate(): void
    {
        $event = \App\Models\Event::factory()->published()->create(['capacity' => 100]);

        $this->service->registerParticipant($event, $this->member);

        $this->expectException(\RuntimeException::class);
        $this->service->registerParticipant($event, $this->member);
    }

    public function test_unregister_participant(): void
    {
        Event::fake([EventParticipantUnregistered::class]);

        $event = \App\Models\Event::factory()->published()->create(['capacity' => 100]);

        $this->service->registerParticipant($event, $this->member);
        $this->service->unregisterParticipant($event, $this->member);

        $this->assertEquals(0, $event->fresh()->current_participants);

        Event::assertDispatched(EventParticipantUnregistered::class);
    }

    public function test_cancel_event(): void
    {
        Event::fake([EventCancelled::class]);

        $event = \App\Models\Event::factory()->published()->create();

        $cancelled = $this->service->cancel($event, $this->admin, 'Test reason');

        $this->assertEquals(EventStatus::Cancelled, $cancelled->status);

        Event::assertDispatched(EventCancelled::class);
    }
}
