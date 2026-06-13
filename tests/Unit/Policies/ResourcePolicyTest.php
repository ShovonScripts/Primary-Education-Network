<?php

namespace Tests\Unit\Policies;

use App\Models\Resource;
use App\Policies\ResourcePolicy;
use Tests\TestCase;

class ResourcePolicyTest extends TestCase
{
    protected ResourcePolicy $policy;

    protected function setUp(): void
    {
        parent::setUp();
        $this->policy = app(ResourcePolicy::class);
    }

    public function test_view_any_allows_all(): void
    {
        $member = $this->createMember();
        $this->assertTrue($this->policy->viewAny($member));
    }

    public function test_view_allows_published(): void
    {
        $member = $this->createMember();
        $resource = Resource::factory()->published()->create();

        $this->assertTrue($this->policy->view($member, $resource));
    }

    public function test_view_denies_unpublished_for_others(): void
    {
        $member = $this->createMember();
        $resource = Resource::factory()->create();

        $this->assertFalse($this->policy->view($member, $resource));
    }

    public function test_view_allows_admin(): void
    {
        $admin = $this->createAdmin();
        $resource = Resource::factory()->create();

        $this->assertTrue($this->policy->view($admin, $resource));
    }

    public function test_create_allows_active(): void
    {
        $member = $this->createMember();
        $this->assertTrue($this->policy->create($member));
    }

    public function test_update_allows_admin(): void
    {
        $admin = $this->createAdmin();
        $resource = Resource::factory()->create();

        $this->assertTrue($this->policy->update($admin, $resource));
    }

    public function test_update_allows_owner(): void
    {
        $owner = $this->createMember();
        $resource = Resource::factory()->create(['user_id' => $owner->id]);

        $this->assertTrue($this->policy->update($owner, $resource));
    }

    public function test_publish_allows_admin(): void
    {
        $admin = $this->createAdmin();
        $resource = Resource::factory()->create();

        $this->assertTrue($this->policy->publish($admin, $resource));
    }

    public function test_publish_denies_member(): void
    {
        $member = $this->createMember();
        $resource = Resource::factory()->create();

        $this->assertFalse($this->policy->publish($member, $resource));
    }

    public function test_download_allows_on_published(): void
    {
        $member = $this->createMember();
        $resource = Resource::factory()->published()->create();

        $this->assertTrue($this->policy->download($member, $resource));
    }

    public function test_download_denies_on_unpublished(): void
    {
        $member = $this->createMember();
        $resource = Resource::factory()->create();

        $this->assertFalse($this->policy->download($member, $resource));
    }
}
