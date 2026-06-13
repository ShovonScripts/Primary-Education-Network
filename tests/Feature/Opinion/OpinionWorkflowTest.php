<?php

namespace Tests\Feature\Opinion;

use App\Enums\OpinionStatus;
use App\Models\Opinion;
use App\Models\OpinionCategory;
use Tests\TestCase;

class OpinionWorkflowTest extends TestCase
{
    public function test_member_can_access_opinion_index(): void
    {
        $member = $this->loginAsMember();
        $response = $this->get(route('member.opinions'));
        $response->assertStatus(200);
    }

    public function test_member_can_create_opinion(): void
    {
        $member = $this->loginAsMember();
        $category = OpinionCategory::first();

        $response = $this->post(route('member.opinions.store'), [
            'title' => 'Test Opinion Title',
            'content' => '<p>Test content paragraph for opinion creation workflow test with enough characters to pass validation.</p>',
            'category_id' => $category->id,
            'summary' => 'Test summary',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('opinions', ['title' => 'Test Opinion Title']);
    }

    public function test_member_can_view_own_opinions(): void
    {
        $member = $this->loginAsMember();
        $opinion = Opinion::factory()->create(['user_id' => $member->id]);

        $response = $this->get(route('member.opinions'));
        $response->assertStatus(200);
    }

    public function test_admin_can_access_opinion_index(): void
    {
        $this->loginAsAdmin();
        $response = $this->get(route('admin.opinions'));
        $response->assertStatus(200);
    }

    public function test_admin_can_review_opinion(): void
    {
        $admin = $this->loginAsAdmin();
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->get(route('admin.opinions.review', $opinion));
        $response->assertStatus(200);
    }

    public function test_admin_can_approve_opinion(): void
    {
        $admin = $this->loginAsAdmin();
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->post(route('admin.opinions.approve', $opinion), [
            'note' => 'Approved',
        ]);

        $response->assertRedirect();
        $this->assertEquals(OpinionStatus::Approved, $opinion->fresh()->status);
    }

    public function test_admin_can_reject_opinion(): void
    {
        $admin = $this->loginAsAdmin();
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->post(route('admin.opinions.reject', $opinion), [
            'reason' => 'Insufficient quality',
        ]);

        $response->assertRedirect();
        $this->assertEquals(OpinionStatus::Rejected, $opinion->fresh()->status);
    }

    public function test_admin_can_publish_approved_opinion(): void
    {
        $admin = $this->loginAsAdmin();
        $opinion = Opinion::factory()->create(['status' => OpinionStatus::Approved]);

        $response = $this->post(route('admin.opinions.publish', $opinion));

        $response->assertRedirect();
        $this->assertEquals(OpinionStatus::Published, $opinion->fresh()->status);
    }

    public function test_public_can_view_published_opinions(): void
    {
        Opinion::factory()->count(3)->published()->create();
        Opinion::factory()->draft()->create();

        $response = $this->get(route('opinions'));
        $response->assertStatus(200);
    }

    public function test_public_cannot_view_draft_opinions(): void
    {
        $opinion = Opinion::factory()->draft()->create();

        $response = $this->get(route('opinions.show', $opinion));
        $response->assertStatus(404);
    }

    public function test_public_can_view_published_opinion(): void
    {
        $opinion = Opinion::factory()->published()->create();

        $response = $this->get(route('opinions.show', $opinion));
        $response->assertStatus(200);
    }
}
