<?php

namespace Tests\Unit\Policies;

use App\Enums\OpinionStatus;
use App\Models\Opinion;
use App\Policies\OpinionPolicy;
use Tests\TestCase;

class OpinionPolicyTest extends TestCase
{
    protected OpinionPolicy $policy;

    protected function setUp(): void
    {
        parent::setUp();
        $this->policy = app(OpinionPolicy::class);
    }

    public function test_view_any_allows_all(): void
    {
        $guest = $this->createMember();
        $this->assertTrue($this->policy->viewAny($guest));
    }

    public function test_view_allows_published(): void
    {
        $guest = $this->createMember();
        $opinion = Opinion::factory()->published()->create();

        $this->assertTrue($this->policy->view($guest, $opinion));
    }

    public function test_view_denies_draft_for_others(): void
    {
        $other = $this->createMember(['email' => 'other@test.com']);
        $owner = $this->createMember(['email' => 'owner@test.com']);
        $opinion = Opinion::factory()->draft()->create(['user_id' => $owner->id]);

        $this->assertFalse($this->policy->view($other, $opinion));
    }

    public function test_view_allows_admin(): void
    {
        $admin = $this->createAdmin();
        $opinion = Opinion::factory()->draft()->create();

        $this->assertTrue($this->policy->view($admin, $opinion));
    }

    public function test_view_allows_owner(): void
    {
        $owner = $this->createMember();
        $opinion = Opinion::factory()->draft()->create(['user_id' => $owner->id]);

        $this->assertTrue($this->policy->view($owner, $opinion));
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
        $opinion = Opinion::factory()->create();

        $this->assertTrue($this->policy->update($admin, $opinion));
    }

    public function test_update_allows_owner_on_draft(): void
    {
        $owner = $this->createMember();
        $opinion = Opinion::factory()->draft()->create(['user_id' => $owner->id]);

        $this->assertTrue($this->policy->update($owner, $opinion));
    }

    public function test_update_denies_owner_on_pending(): void
    {
        $owner = $this->createMember();
        $opinion = Opinion::factory()->create([
            'user_id' => $owner->id,
            'status' => OpinionStatus::Pending,
        ]);

        $this->assertFalse($this->policy->update($owner, $opinion));
    }

    public function test_approve_allows_admin_on_pending(): void
    {
        $admin = $this->createAdmin();
        $opinion = Opinion::factory()->pending()->create();

        $this->assertTrue($this->policy->approve($admin, $opinion));
    }

    public function test_approve_denies_on_non_pending(): void
    {
        $admin = $this->createAdmin();
        $opinion = Opinion::factory()->draft()->create();

        $this->assertFalse($this->policy->approve($admin, $opinion));
    }

    public function test_publish_allows_admin_on_approved(): void
    {
        $admin = $this->createAdmin();
        $opinion = Opinion::factory()->create(['status' => OpinionStatus::Approved]);

        $this->assertTrue($this->policy->publish($admin, $opinion));
    }

    public function test_publish_denies_on_draft(): void
    {
        $admin = $this->createAdmin();
        $opinion = Opinion::factory()->draft()->create();

        $this->assertFalse($this->policy->publish($admin, $opinion));
    }

    public function test_delete_allows_admin(): void
    {
        $admin = $this->createAdmin();
        $opinion = Opinion::factory()->create();

        $this->assertTrue($this->policy->delete($admin, $opinion));
    }

    public function test_unpublish_allows_admin_on_published(): void
    {
        $admin = $this->createAdmin();
        $opinion = Opinion::factory()->published()->create();

        $this->assertTrue($this->policy->unpublish($admin, $opinion));
    }
}
