<?php

namespace Tests\Feature\Event;

use App\Enums\EventStatus;
use App\Models\Event;
use Tests\TestCase;

class EventWorkflowTest extends TestCase
{
    public function test_public_can_view_events_page(): void
    {
        $response = $this->get(route('events'));
        $response->assertStatus(200);
    }

    public function test_public_can_view_published_event(): void
    {
        $event = Event::factory()->published()->create();

        $response = $this->get(route('events.show', $event));
        $response->assertStatus(200);
    }

    public function test_public_cannot_view_draft_event(): void
    {
        $event = Event::factory()->draft()->create();

        $response = $this->get(route('events.show', $event));
        $response->assertStatus(404);
    }

    public function test_member_can_create_event(): void
    {
        $this->loginAsMember();

        $response = $this->post(route('member.events.store'), [
            'title' => 'Test Event',
            'description' => 'Test event description with enough words to meet the minimum character requirement for validation purposes.',
            'location' => 'Test Location',
            'event_type' => 'offline',
            'event_category' => 'academic',
            'start_date' => now()->addMonth()->format('Y-m-d H:i:s'),
            'end_date' => now()->addMonth()->addDay()->format('Y-m-d H:i:s'),
            'capacity' => 100,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('events', ['title' => 'Test Event']);
    }

    public function test_member_can_register_for_event(): void
    {
        $member = $this->loginAsMember();
        $event = Event::factory()->published()->create(['capacity' => 100]);

        $response = $this->post(route('member.events.register', $event));

        $response->assertRedirect();
        $this->assertDatabaseHas('event_registrations', [
            'event_id' => $event->id,
            'user_id' => $member->id,
        ]);
    }

    public function test_admin_can_publish_event(): void
    {
        $admin = $this->loginAsAdmin();
        $event = Event::factory()->draft()->create();

        $response = $this->post(route('admin.events.publish', $event));

        $response->assertRedirect();
        $this->assertEquals(EventStatus::Published, $event->fresh()->status);
    }

    public function test_admin_can_cancel_event(): void
    {
        $admin = $this->loginAsAdmin();
        $event = Event::factory()->published()->create();

        $response = $this->post(route('admin.events.cancel', $event), [
            'reason' => 'Test cancellation',
        ]);

        $response->assertRedirect();
        $this->assertEquals(EventStatus::Cancelled, $event->fresh()->status);
    }

    public function test_admin_can_view_participants(): void
    {
        $admin = $this->loginAsAdmin();
        $event = Event::factory()->published()->create();

        $response = $this->get(route('admin.events.participants', $event));
        $response->assertStatus(200);
    }
}
