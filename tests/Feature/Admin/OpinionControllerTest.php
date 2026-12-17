<?php

namespace Tests\Feature\Admin;

use App\Enums\OpinionStatus;
use App\Models\Opinion;
use Tests\TestCase;

class OpinionControllerTest extends TestCase
{
    // Index tests
    public function test_admin_can_access_opinions_index(): void
    {
        $this->loginAsAdmin();

        $response = $this->get(route('admin.opinions'));

        $response->assertStatus(200);
        $response->assertViewIs('admin.opinions.index');
    }

    public function test_admin_opinions_index_has_stats_and_tabs(): void
    {
        $this->loginAsAdmin();

        $response = $this->get(route('admin.opinions'));

        $response->assertStatus(200);
        $response->assertViewHas('stats');
        $response->assertViewHas('tabs');
        $response->assertViewHas('opinions');
    }

    public function test_guest_is_redirected_to_login_for_opinions_index(): void
    {
        $response = $this->get(route('admin.opinions'));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_member_gets_403_for_opinions_index(): void
    {
        $this->loginAsMember();

        $response = $this->get(route('admin.opinions'));

        $response->assertStatus(403);
    }

    // Review tests
    public function test_admin_can_access_opinion_review(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->get(route('admin.opinions.review', $opinion));

        $response->assertStatus(200);
        $response->assertViewIs('admin.opinions.review');
    }

    public function test_admin_opinion_review_loads_relations(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->get(route('admin.opinions.review', $opinion));

        $response->assertStatus(200);
        $response->assertViewHas('opinion');
        $response->assertViewHas('statusHistories');
        $response->assertViewHas('moderationNotes');
    }

    public function test_guest_is_redirected_to_login_for_opinion_review(): void
    {
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->get(route('admin.opinions.review', $opinion));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_member_gets_403_for_opinion_review(): void
    {
        $this->loginAsMember();
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->get(route('admin.opinions.review', $opinion));

        $response->assertStatus(403);
    }

    // Approve tests
    public function test_admin_can_approve_pending_opinion(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->post(route('admin.opinions.approve', $opinion), [
            'note' => 'Good work',
        ]);

        $response->assertRedirect();
        $opinion->refresh();
        $this->assertEquals(OpinionStatus::Approved, $opinion->status);
    }

    public function test_admin_can_approve_pending_opinion_without_note(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->post(route('admin.opinions.approve', $opinion));

        $response->assertRedirect();
        $opinion->refresh();
        $this->assertEquals(OpinionStatus::Approved, $opinion->status);
    }

    // Policy denies (403) when opinion is not pending - status check in controller never reached
    public function test_admin_cannot_approve_non_pending_opinion(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->draft()->create();

        $response = $this->post(route('admin.opinions.approve', $opinion));

        // Policy check happens first and denies with 403
        $response->assertStatus(403);
    }

    public function test_guest_cannot_approve_opinion(): void
    {
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->post(route('admin.opinions.approve', $opinion));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_approve_opinion(): void
    {
        $this->loginAsMember();
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->post(route('admin.opinions.approve', $opinion));

        $response->assertStatus(403);
    }

    // Reject tests
    public function test_admin_can_reject_pending_opinion(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->post(route('admin.opinions.reject', $opinion), [
            'reason' => 'Inappropriate content',
        ]);

        $response->assertRedirect();
        $opinion->refresh();
        $this->assertEquals(OpinionStatus::Rejected, $opinion->status);
    }

    public function test_admin_reject_requires_reason(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->post(route('admin.opinions.reject', $opinion));

        $response->assertSessionHasErrors('reason');
    }

    // Policy denies (403) when opinion is not pending
    public function test_admin_cannot_reject_non_pending_opinion(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->draft()->create();

        $response = $this->post(route('admin.opinions.reject', $opinion), [
            'reason' => 'Some reason',
        ]);

        $response->assertStatus(403);
    }

    public function test_guest_cannot_reject_opinion(): void
    {
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->post(route('admin.opinions.reject', $opinion), [
            'reason' => 'Some reason',
        ]);

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_reject_opinion(): void
    {
        $this->loginAsMember();
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->post(route('admin.opinions.reject', $opinion), [
            'reason' => 'Some reason',
        ]);

        $response->assertStatus(403);
    }

    // Request Revision tests
    public function test_admin_can_request_revision_for_pending_opinion(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->post(route('admin.opinions.revision', $opinion), [
            'note' => 'Please revise the content',
        ]);

        $response->assertRedirect();
    }

    public function test_admin_revision_requires_note(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->post(route('admin.opinions.revision', $opinion));

        $response->assertSessionHasErrors('note');
    }

    // Policy denies (403) when opinion is not pending
    public function test_admin_cannot_request_revision_for_non_pending_opinion(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->draft()->create();

        $response = $this->post(route('admin.opinions.revision', $opinion), [
            'note' => 'Some note',
        ]);

        $response->assertStatus(403);
    }

    public function test_guest_cannot_request_revision(): void
    {
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->post(route('admin.opinions.revision', $opinion), [
            'note' => 'Some note',
        ]);

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_request_revision(): void
    {
        $this->loginAsMember();
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->post(route('admin.opinions.revision', $opinion), [
            'note' => 'Some note',
        ]);

        $response->assertStatus(403);
    }

    // Publish tests
    public function test_admin_can_publish_approved_opinion(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->create(['status' => OpinionStatus::Approved]);

        $response = $this->post(route('admin.opinions.publish', $opinion));

        $response->assertRedirect();
        $opinion->refresh();
        $this->assertEquals(OpinionStatus::Published, $opinion->status);
    }

    public function test_admin_can_publish_with_featured_flag(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->create(['status' => OpinionStatus::Approved]);

        $response = $this->post(route('admin.opinions.publish', $opinion), [
            'is_featured' => true,
        ]);

        $response->assertRedirect();
        $opinion->refresh();
        $this->assertTrue($opinion->is_featured);
    }

    // Policy denies (403) when opinion is not approved
    public function test_admin_cannot_publish_non_approved_opinion(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->post(route('admin.opinions.publish', $opinion));

        $response->assertStatus(403);
    }

    public function test_guest_cannot_publish_opinion(): void
    {
        $opinion = Opinion::factory()->create(['status' => OpinionStatus::Approved]);

        $response = $this->post(route('admin.opinions.publish', $opinion));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_publish_opinion(): void
    {
        $this->loginAsMember();
        $opinion = Opinion::factory()->create(['status' => OpinionStatus::Approved]);

        $response = $this->post(route('admin.opinions.publish', $opinion));

        $response->assertStatus(403);
    }

    // Unpublish tests
    public function test_admin_can_unpublish_published_opinion(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->published()->create();

        $response = $this->post(route('admin.opinions.unpublish', $opinion));

        $response->assertRedirect();
        $opinion->refresh();
        $this->assertEquals(OpinionStatus::Approved, $opinion->status);
    }

    // Policy denies (403) when opinion is not published
    public function test_admin_cannot_unpublish_non_published_opinion(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->post(route('admin.opinions.unpublish', $opinion));

        $response->assertStatus(403);
    }

    public function test_guest_cannot_unpublish_opinion(): void
    {
        $opinion = Opinion::factory()->published()->create();

        $response = $this->post(route('admin.opinions.unpublish', $opinion));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_unpublish_opinion(): void
    {
        $this->loginAsMember();
        $opinion = Opinion::factory()->published()->create();

        $response = $this->post(route('admin.opinions.unpublish', $opinion));

        $response->assertStatus(403);
    }

    // Toggle Feature tests
    public function test_admin_can_toggle_feature_on_published_opinion(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->published()->create(['is_featured' => false]);

        $response = $this->post(route('admin.opinions.feature', $opinion));

        $response->assertStatus(200);
        $response->assertJson(['is_featured' => true]);
    }

    public function test_admin_can_toggle_off_feature_on_published_opinion(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->published()->create(['is_featured' => true]);

        $response = $this->post(route('admin.opinions.feature', $opinion));

        $response->assertStatus(200);
        $response->assertJson(['is_featured' => false]);
    }

    public function test_guest_cannot_toggle_feature(): void
    {
        $opinion = Opinion::factory()->published()->create();

        $response = $this->post(route('admin.opinions.feature', $opinion));

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_toggle_feature(): void
    {
        $this->loginAsMember();
        $opinion = Opinion::factory()->published()->create();

        $response = $this->post(route('admin.opinions.feature', $opinion));

        $response->assertStatus(403);
    }

    // Schedule tests - policy allows scheduling for pending or approved opinions
    public function test_admin_can_schedule_pending_opinion(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->post(route('admin.opinions.schedule', $opinion), [
            'scheduled_at' => now()->addDay()->format('Y-m-d H:i:s'),
        ]);

        $response->assertStatus(200);
    }

    public function test_admin_can_schedule_approved_opinion(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->create(['status' => OpinionStatus::Approved]);

        $response = $this->post(route('admin.opinions.schedule', $opinion), [
            'scheduled_at' => now()->addDay()->format('Y-m-d H:i:s'),
        ]);

        $response->assertStatus(200);
    }

    public function test_admin_can_remove_schedule_from_opinion(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->create([
            'status' => OpinionStatus::Pending,
            'scheduled_at' => now()->addDay(),
        ]);

        $response = $this->post(route('admin.opinions.schedule', $opinion), []);

        $response->assertStatus(200);
    }

    public function test_admin_schedule_requires_future_date(): void
    {
        $this->loginAsAdmin();
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->post(route('admin.opinions.schedule', $opinion), [
            'scheduled_at' => now()->subDay()->format('Y-m-d H:i:s'),
        ]);

        $response->assertSessionHasErrors('scheduled_at');
    }

    public function test_guest_cannot_schedule_opinion(): void
    {
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->post(route('admin.opinions.schedule', $opinion), [
            'scheduled_at' => now()->addDay()->format('Y-m-d H:i:s'),
        ]);

        $response->assertRedirect(route('login'));
    }

    public function test_non_admin_cannot_schedule_opinion(): void
    {
        $this->loginAsMember();
        $opinion = Opinion::factory()->pending()->create();

        $response = $this->post(route('admin.opinions.schedule', $opinion), [
            'scheduled_at' => now()->addDay()->format('Y-m-d H:i:s'),
        ]);

        $response->assertStatus(403);
    }

    // Filter by status
    public function test_admin_can_filter_opinions_by_status(): void
    {
        $this->loginAsAdmin();
        Opinion::factory()->pending()->create();

        $response = $this->get(route('admin.opinions', ['status' => 'pending']));

        $response->assertStatus(200);
    }
}
