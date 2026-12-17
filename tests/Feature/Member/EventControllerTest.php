<?php

namespace Tests\Feature\Member;

use App\Enums\EventRegistrationStatus;
use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\EventRegistration;
use App\Models\User;
use Tests\TestCase;

class EventControllerTest extends TestCase
{
    // Index tests
    public function test_authenticated_member_can_access_events_index(): void
    {
        $this->loginAsMember();

        $response = $this->get(route('member.events'));

        $response->assertStatus(200);
        $response->assertViewIs('member.events.index');
    }

    public function test_guest_is_redirected_to_login_for_index(): void
    {
        $response = $this->get(route('member.events'));

        $response->assertRedirect(route('login'));
    }

    public function test_events_index_shows_user_events_and_registrations(): void
    {
        $member = $this->loginAsMember();
        Event::factory()->count(2)->create(['user_id' => $member->id]);

        $response = $this->get(route('member.events'));

        $response->assertStatus(200);
        $response->assertViewHas('events');
        $response->assertViewHas('registrations');
    }

    // Create tests
    public function test_authenticated_member_can_access_events_create(): void
    {
        $this->loginAsMember();

        $response = $this->get(route('member.events.create'));

        $response->assertStatus(200);
        $response->assertViewIs('member.events.create');
    }

    // Store tests
    public function test_member_can_store_event(): void
    {
        $member = $this->loginAsMember();

        $response = $this->post(route('member.events.store'), [
            'title' => 'Test Event Title',
            'description' => 'This is a test event description with enough characters to pass validation requirements for the event.',
            'location' => 'Dhaka, Bangladesh',
            'event_type' => 'offline',
            'start_date' => now()->addWeek()->format('Y-m-d H:i:s'),
            'end_date' => now()->addWeek()->addDays(2)->format('Y-m-d H:i:s'),
            'capacity' => 100,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('events', [
            'title' => 'Test Event Title',
            'user_id' => $member->id,
        ]);
    }

    public function test_store_creates_draft_event(): void
    {
        $member = $this->loginAsMember();

        $this->post(route('member.events.store'), [
            'title' => 'Draft Event Test',
            'description' => 'This is a test event description with enough characters to pass validation requirements for the event.',
            'location' => 'Dhaka, Bangladesh',
            'event_type' => 'offline',
            'start_date' => now()->addWeek()->format('Y-m-d H:i:s'),
            'end_date' => now()->addWeek()->addDays(2)->format('Y-m-d H:i:s'),
        ]);

        $event = Event::where('title', 'Draft Event Test')->first();
        $this->assertEquals(EventStatus::Draft, $event->status);
    }

    public function test_store_validates_required_fields(): void
    {
        $this->loginAsMember();

        $response = $this->post(route('member.events.store'), []);

        $response->assertSessionHasErrors(['title', 'description', 'location', 'event_type', 'start_date', 'end_date']);
    }

    public function test_store_validates_event_type(): void
    {
        $this->loginAsMember();

        $response = $this->post(route('member.events.store'), [
            'title' => 'Test Event',
            'description' => 'This is a test event description with enough characters.',
            'location' => 'Dhaka',
            'event_type' => 'invalid_type',
            'start_date' => now()->addWeek()->format('Y-m-d H:i:s'),
            'end_date' => now()->addWeek()->addDays(2)->format('Y-m-d H:i:s'),
        ]);

        $response->assertSessionHasErrors(['event_type']);
    }

    // Edit tests
    public function test_member_can_access_edit_own_event(): void
    {
        $member = $this->loginAsMember();
        $event = Event::factory()->draft()->create(['user_id' => $member->id]);

        $response = $this->get(route('member.events.edit', $event));

        $response->assertStatus(200);
        $response->assertViewIs('member.events.edit');
    }

    public function test_member_cannot_edit_other_members_event(): void
    {
        $member = $this->loginAsMember();
        $otherUser = User::factory()->create();
        $event = Event::factory()->draft()->create(['user_id' => $otherUser->id]);

        $response = $this->get(route('member.events.edit', $event));

        $response->assertStatus(403);
    }

    public function test_member_cannot_edit_published_event(): void
    {
        $member = $this->loginAsMember();
        $event = Event::factory()->published()->create(['user_id' => $member->id]);

        $response = $this->get(route('member.events.edit', $event));

        $response->assertStatus(403);
    }

    // Update tests
    public function test_member_can_update_own_draft_event(): void
    {
        $member = $this->loginAsMember();
        $event = Event::factory()->draft()->create(['user_id' => $member->id]);

        $response = $this->put(route('member.events.update', $event), [
            'title' => 'Updated Event Title',
            'description' => 'This is an updated event description with enough characters to pass validation requirements.',
            'location' => 'Chittagong, Bangladesh',
            'event_type' => 'offline',
            'start_date' => now()->addWeek()->format('Y-m-d H:i:s'),
            'end_date' => now()->addWeek()->addDays(2)->format('Y-m-d H:i:s'),
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('events', [
            'id' => $event->id,
            'title' => 'Updated Event Title',
        ]);
    }

    public function test_member_cannot_update_other_members_event(): void
    {
        $member = $this->loginAsMember();
        $otherUser = User::factory()->create();
        $event = Event::factory()->draft()->create(['user_id' => $otherUser->id]);

        $response = $this->put(route('member.events.update', $event), [
            'title' => 'Hacked Title',
            'description' => 'This is a hacked description with enough characters.',
            'location' => 'Hacked Location',
            'event_type' => 'offline',
            'start_date' => now()->addWeek()->format('Y-m-d H:i:s'),
            'end_date' => now()->addWeek()->addDays(2)->format('Y-m-d H:i:s'),
        ]);

        $response->assertStatus(403);
    }

    // Register tests
    public function test_member_can_register_for_published_event(): void
    {
        $member = $this->loginAsMember();
        $event = Event::factory()->published()->create([
            'start_date' => now()->addWeek(),
            'registration_deadline' => now()->addDay(),
            'capacity' => 100,
        ]);

        $response = $this->post(route('member.events.register', $event));

        $response->assertRedirect();
        $this->assertDatabaseHas('event_registrations', [
            'event_id' => $event->id,
            'user_id' => $member->id,
            'status' => EventRegistrationStatus::Registered->value,
        ]);
    }

    public function test_member_cannot_register_for_draft_event(): void
    {
        $member = $this->loginAsMember();
        $event = Event::factory()->draft()->create();

        $response = $this->post(route('member.events.register', $event));

        $response->assertStatus(403);
    }

    public function test_member_cannot_register_for_event_after_deadline(): void
    {
        $member = $this->loginAsMember();
        $event = Event::factory()->published()->create([
            'start_date' => now()->addWeek(),
            'registration_deadline' => now()->subDay(),
        ]);

        $response = $this->post(route('member.events.register', $event));

        $response->assertStatus(403);
    }

    public function test_member_cannot_register_for_event_at_capacity(): void
    {
        $member = $this->loginAsMember();
        $event = Event::factory()->published()->create([
            'start_date' => now()->addWeek(),
            'registration_deadline' => now()->addDay(),
            'capacity' => 1,
            'current_participants' => 1,
        ]);

        $response = $this->post(route('member.events.register', $event));

        $response->assertStatus(403);
    }

    public function test_member_cannot_register_twice(): void
    {
        $member = $this->loginAsMember();
        $event = Event::factory()->published()->create([
            'start_date' => now()->addWeek(),
            'registration_deadline' => now()->addDay(),
            'capacity' => 100,
        ]);

        EventRegistration::create([
            'event_id' => $event->id,
            'user_id' => $member->id,
            'status' => EventRegistrationStatus::Registered,
        ]);

        $response = $this->post(route('member.events.register', $event));

        $response->assertSessionHas('error');
    }

    // Unregister tests
    public function test_member_can_unregister_from_event(): void
    {
        $member = $this->loginAsMember();
        $event = Event::factory()->published()->create();

        EventRegistration::create([
            'event_id' => $event->id,
            'user_id' => $member->id,
            'status' => EventRegistrationStatus::Registered,
        ]);

        $response = $this->post(route('member.events.unregister', $event));

        $response->assertRedirect();
        $this->assertDatabaseMissing('event_registrations', [
            'event_id' => $event->id,
            'user_id' => $member->id,
            'status' => EventRegistrationStatus::Registered->value,
        ]);
    }

    public function test_member_cannot_unregister_if_not_registered(): void
    {
        $member = $this->loginAsMember();
        $event = Event::factory()->published()->create();

        $response = $this->post(route('member.events.unregister', $event));

        $response->assertSessionHas('error');
    }
}
