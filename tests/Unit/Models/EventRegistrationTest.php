<?php

namespace Tests\Unit\Models;

use App\Enums\EventRegistrationStatus;
use App\Models\Event;
use App\Models\EventRegistration;
use Tests\TestCase;

class EventRegistrationTest extends TestCase
{
    public function test_can_be_instantiated_via_factory(): void
    {
        $reg = EventRegistration::factory()->create();
        $this->assertInstanceOf(EventRegistration::class, $reg);
    }

    public function test_status_cast_returns_enum_instance(): void
    {
        $reg = EventRegistration::factory()->create(['status' => EventRegistrationStatus::Registered]);
        $this->assertInstanceOf(EventRegistrationStatus::class, $reg->status);
    }

    public function test_registered_at_cast_returns_carbon_instance(): void
    {
        $reg = EventRegistration::factory()->create(['registered_at' => now()]);
        $this->assertInstanceOf(\Carbon\Carbon::class, $reg->registered_at);
    }

    public function test_attended_at_cast_returns_carbon_instance(): void
    {
        $reg = EventRegistration::factory()->create(['attended_at' => now()]);
        $this->assertInstanceOf(\Carbon\Carbon::class, $reg->attended_at);
    }

    public function test_event_relationship_returns_belongs_to(): void
    {
        $reg = EventRegistration::factory()->create();
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $reg->event());
    }

    public function test_event_relationship_returns_parent_event(): void
    {
        $event = Event::factory()->create();
        $reg = EventRegistration::factory()->create(['event_id' => $event->id]);
        $this->assertInstanceOf(Event::class, $reg->event);
        $this->assertEquals($event->id, $reg->event->id);
    }

    public function test_user_relationship_returns_belongs_to(): void
    {
        $reg = EventRegistration::factory()->create();
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $reg->user());
    }

    public function test_user_relationship_returns_registered_user(): void
    {
        $member = $this->createMember();
        $reg = EventRegistration::factory()->create(['user_id' => $member->id]);
        $this->assertInstanceOf(\App\Models\User::class, $reg->user);
        $this->assertEquals($member->id, $reg->user->id);
    }
}