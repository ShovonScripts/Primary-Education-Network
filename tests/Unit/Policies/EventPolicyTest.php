<?php

namespace Tests\Unit\Policies;

use App\Enums\EventStatus;
use App\Models\Event;
use App\Policies\EventPolicy;
use Tests\TestCase;

class EventPolicyTest extends TestCase
{
    protected EventPolicy $policy;

    protected function setUp(): void
    {
        parent::setUp();
        $this->policy = app(EventPolicy::class);
    }

    public function test_view_any_allows_all(): void
    {
        $member = $this->createMember();
        $this->assertTrue($this->policy->viewAny($member));
    }

    public function test_view_allows_published(): void
    {
        $member = $this->createMember();
        $event = Event::factory()->published()->create();

        $this->assertTrue($this->policy->view($member, $event));
    }

    public function test_view_denies_draft_for_others(): void
    {
        $member = $this->createMember();
        $event = Event::factory()->draft()->create(['user_id' => $this->createMember(['email' => 'owner@test.com'])->id]);

        $this->assertFalse($this->policy->view($member, $event));
    }

    public function test_view_allows_admin(): void
    {
        $admin = $this->createAdmin();
        $event = Event::factory()->draft()->create();

        $this->assertTrue($this->policy->view($admin, $event));
    }

    public function test_create_allows_active(): void
    {
        $member = $this->createMember();
        $this->assertTrue($this->policy->create($member));
    }

    public function test_create_denies_pending(): void
    {
        $pending = $this->createPendingMember();
        $this->assertFalse($this->policy->create($pending));
    }

    public function test_update_allows_admin(): void
    {
        $admin = $this->createAdmin();
        $event = Event::factory()->create();

        $this->assertTrue($this->policy->update($admin, $event));
    }

    public function test_update_allows_owner_on_draft(): void
    {
        $owner = $this->createMember();
        $event = Event::factory()->draft()->create(['user_id' => $owner->id]);

        $this->assertTrue($this->policy->update($owner, $event));
    }

    public function test_publish_allows_admin(): void
    {
        $admin = $this->createAdmin();
        $event = Event::factory()->create();

        $this->assertTrue($this->policy->publish($admin, $event));
    }

    public function test_publish_denies_member(): void
    {
        $member = $this->createMember();
        $event = Event::factory()->create();

        $this->assertFalse($this->policy->publish($member, $event));
    }

    public function test_register_allows_member_on_published(): void
    {
        $member = $this->createMember();
        $event = Event::factory()->published()->create(['capacity' => 100]);

        $this->assertTrue($this->policy->register($member, $event));
    }

    public function test_register_denies_on_full_event(): void
    {
        $member = $this->createMember();
        $event = Event::factory()->published()->create([
            'capacity' => 50,
            'current_participants' => 50,
        ]);

        $this->assertFalse($this->policy->register($member, $event));
    }

    public function test_register_denies_on_draft(): void
    {
        $member = $this->createMember();
        $event = Event::factory()->draft()->create(['capacity' => 100]);

        $this->assertFalse($this->policy->register($member, $event));
    }
}
