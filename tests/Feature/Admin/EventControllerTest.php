<?php

namespace Tests\Feature\Admin;

use App\Enums\EventRegistrationStatus;
use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;
use Tests\TestCase;

class EventControllerTest extends TestCase
{
    // Index tests
    public function test_admin_can_access_events_index(): void
    {
        $this->loginAsAdmin();

        $response = $this->get(route('admin.events'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.events.index');
    }

    public function test_admin_events_index_has_stats(): void
    {
        $this->loginAsAdmin();

        $response = $this->get(route('admin.events'));

        $response->assertStatus(200);
        $response->assertViewHas('stats');
        $response->assertViewHas('events');
    }

    public function test_guest_is_redirected_to_login_for_events_index(): void
    {
        $response = $this->get(route('admin.events'));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_member_gets_403_for_events_index(): void
    {
        $this->loginAsMember();

        $response = $this->get(route('admin.events'));

        $response->assertStatus(403);
    }

    // Review tests
    public function test_admin_can_access_event_review(): void
    {
        $this->loginAsAdmin();
        $event = Event::factory()->draft()->create();

        $response = $this->get(route('admin.events.review', $event));

        $response->assertStatus(200);
        $response->assertViewIs('admin.events.review');
    }

    public function test_admin_event_review_loads_relations(): void
    {
        $this->loginAsAdmin();
        $event = Event::factory()->draft()->create();

        $response = $this->get(route('admin.events.review', $event));

        $response->assertStatus(200);
        $response->assertViewHas('event');
    }

    public function test_guest_is_redirected_to_login_for_event_review(): void
    {
        $event = Event::factory()->draft()->create();

        $response = $this->get(route('admin.events.review', $event));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_member_gets_403_for_event_review(): void
    {
        $this->loginAsMember();
        $event = Event::factory()->draft()->create();

        $response = $this->get(route('admin.events.review', $event));

        $response->assertStatus(403);
    }

    // Publish tests
    public function test_admin_can_publish_draft_event(): void
    {
        $this->loginAsAdmin();
        $event = Event::factory()->draft()->create();

        $response = $this->post(route('admin.events.publish', $event));

        $response->assertRedirect();
        $event->refresh();
        $this->assertEquals(EventStatus::Published, $event->status);
    }

    public function test_admin_can_publish_event_with_future_start_date(): void
    {
        $this->loginAsAdmin();
        $event = Event::factory()->create([
            'status' => EventStatus::Draft,
            'start_date' => now()->addMonth(),
        ]);

        $response = $this->post(route('admin.events.publish', $event));

        $response->assertRedirect();
        $event->refresh();
        $this->assertEquals(EventStatus::Published, $event->status);
    }

    public function test_guest_cannot_publish_event(): void
    {
        $event = Event::factory()->draft()->create();

        $response = $this->post(route('admin.events.publish', $event));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_publish_event(): void
    {
        $this->loginAsMember();
        $event = Event::factory()->draft()->create();

        $response = $this->post(route('admin.events.publish', $event));

        $response->assertStatus(403);
    }

    // Cancel tests
    public function test_admin_can_cancel_published_event(): void
    {
        $this->loginAsAdmin();
        $event = Event::factory()->published()->create();

        $response = $this->post(route('admin.events.cancel', $event), [
            'reason' => 'Venue unavailable',
        ]);

        $response->assertRedirect();
        $event->refresh();
        $this->assertEquals(EventStatus::Cancelled, $event->status);
    }

    public function test_admin_cancel_requires_reason(): void
    {
        $this->loginAsAdmin();
        $event = Event::factory()->published()->create();

        $response = $this->post(route('admin.events.cancel', $event));

        $response->assertSessionHasErrors('reason');
    }

    public function test_guest_cannot_cancel_event(): void
    {
        $event = Event::factory()->published()->create();

        $response = $this->post(route('admin.events.cancel', $event), [
            'reason' => 'Some reason',
        ]);

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_cancel_event(): void
    {
        $this->loginAsMember();
        $event = Event::factory()->published()->create();

        $response = $this->post(route('admin.events.cancel', $event), [
            'reason' => 'Some reason',
        ]);

        $response->assertStatus(403);
    }

    // Toggle Feature tests
    public function test_admin_can_toggle_feature_on_event(): void
    {
        $this->loginAsAdmin();
        $event = Event::factory()->published()->create(['is_featured' => false]);

        $response = $this->post(route('admin.events.feature', $event));

        $response->assertRedirect();
        $event->refresh();
        $this->assertTrue($event->is_featured);
    }

    public function test_admin_can_toggle_off_feature_on_event(): void
    {
        $this->loginAsAdmin();
        $event = Event::factory()->published()->create(['is_featured' => true]);

        $response = $this->post(route('admin.events.feature', $event));

        $response->assertRedirect();
        $event->refresh();
        $this->assertFalse($event->is_featured);
    }

    public function test_guest_cannot_toggle_event_feature(): void
    {
        $event = Event::factory()->published()->create();

        $response = $this->post(route('admin.events.feature', $event));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_toggle_event_feature(): void
    {
        $this->loginAsMember();
        $event = Event::factory()->published()->create();

        $response = $this->post(route('admin.events.feature', $event));

        $response->assertStatus(403);
    }

    // Participants tests
    public function test_admin_can_view_event_participants(): void
    {
        $this->loginAsAdmin();
        $event = Event::factory()->published()->create();

        $response = $this->get(route('admin.events.participants', $event));

        $response->assertStatus(200);
        $response->assertViewIs('admin.events.participants');
    }

    public function test_admin_participants_shows_stats(): void
    {
        $this->loginAsAdmin();
        $event = Event::factory()->published()->create();

        $response = $this->get(route('admin.events.participants', $event));

        $response->assertStatus(200);
        $response->assertViewHas('event');
        $response->assertViewHas('stats');
    }

    public function test_guest_is_redirected_to_login_for_participants(): void
    {
        $event = Event::factory()->published()->create();

        $response = $this->get(route('admin.events.participants', $event));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_member_gets_403_for_participants(): void
    {
        $this->loginAsMember();
        $event = Event::factory()->published()->create();

        $response = $this->get(route('admin.events.participants', $event));

        $response->assertStatus(403);
    }

    // Export Participants tests
    public function test_admin_can_export_event_participants(): void
    {
        $this->loginAsAdmin();
        $event = Event::factory()->published()->create();
        $member = User::factory()->create();
        EventRegistration::factory()->create([
            'event_id' => $event->id,
            'user_id' => $member->id,
            'status' => EventRegistrationStatus::Registered,
        ]);

        $response = $this->get(route('admin.events.participants.export', $event));

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'text/csv; charset=UTF-8');
        $response->assertHeader('Content-Disposition');
    }

    public function test_admin_export_returns_csv_content(): void
    {
        $this->loginAsAdmin();
        $event = Event::factory()->published()->create();

        $response = $this->get(route('admin.events.participants.export', $event));

        $response->assertStatus(200);
        $content = $response->getContent();
        $this->assertStringContainsString('Name', $content);
        $this->assertStringContainsString('ইমেইল', $content);
    }

    public function test_guest_cannot_export_participants(): void
    {
        $event = Event::factory()->published()->create();

        $response = $this->get(route('admin.events.participants.export', $event));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_export_participants(): void
    {
        $this->loginAsMember();
        $event = Event::factory()->published()->create();

        $response = $this->get(route('admin.events.participants.export', $event));

        $response->assertStatus(403);
    }

    // Filter by status
    public function test_admin_can_filter_events_by_status(): void
    {
        $this->loginAsAdmin();
        Event::factory()->draft()->create();

        $response = $this->get(route('admin.events', ['status' => 'draft']));

        $response->assertStatus(200);
    }
}
