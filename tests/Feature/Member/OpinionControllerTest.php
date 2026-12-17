<?php

namespace Tests\Feature\Member;

use App\Enums\OpinionStatus;
use App\Models\Opinion;
use App\Models\OpinionCategory;
use App\Models\User;
use Tests\TestCase;

class OpinionControllerTest extends TestCase
{
    // Index tests
    public function test_authenticated_member_can_access_opinions_index(): void
    {
        $member = $this->loginAsMember();

        $response = $this->get(route('member.opinions'));

        $response->assertStatus(200);
        $response->assertViewIs('member.opinions.index');
    }

    public function test_guest_is_redirected_to_login_for_index(): void
    {
        $response = $this->get(route('member.opinions'));

        $response->assertRedirect(route('login'));
    }

    public function test_opinions_index_shows_categories(): void
    {
        $this->loginAsMember();

        $response = $this->get(route('member.opinions'));

        $response->assertStatus(200);
        $response->assertViewHas('categories');
    }

    // Create tests
    public function test_authenticated_member_can_access_opinions_create(): void
    {
        $this->loginAsMember();

        $response = $this->get(route('member.opinions.create'));

        $response->assertStatus(200);
        $response->assertViewIs('member.opinions.create');
    }

    public function test_guest_is_redirected_to_login_for_create(): void
    {
        $response = $this->get(route('member.opinions.create'));

        $response->assertRedirect(route('login'));
    }

    // Store tests
    public function test_member_can_store_opinion(): void
    {
        $member = $this->loginAsMember();
        $category = OpinionCategory::first();

        $response = $this->post(route('member.opinions.store'), [
            'title' => 'Test Opinion Title',
            'content' => '<p>This is a test opinion content with enough characters to pass validation requirements.</p>',
            'category_id' => $category->id,
            'summary' => 'Test summary for the opinion',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('opinions', [
            'title' => 'Test Opinion Title',
            'user_id' => $member->id,
        ]);
    }

    public function test_store_creates_draft_opinion(): void
    {
        $member = $this->loginAsMember();
        $category = OpinionCategory::first();

        $this->post(route('member.opinions.store'), [
            'title' => 'Draft Opinion Test',
            'content' => '<p>This is a test opinion content with enough characters to pass validation requirements.</p>',
            'category_id' => $category->id,
        ]);

        $opinion = Opinion::where('title', 'Draft Opinion Test')->first();
        $this->assertEquals(OpinionStatus::Draft, $opinion->status);
    }

    public function test_store_validates_required_fields(): void
    {
        $this->loginAsMember();

        $response = $this->post(route('member.opinions.store'), []);

        $response->assertSessionHasErrors(['title', 'content', 'category_id']);
    }

    public function test_store_validates_content_minimum_length(): void
    {
        $member = $this->loginAsMember();
        $category = OpinionCategory::first();

        $response = $this->post(route('member.opinions.store'), [
            'title' => 'Short Content',
            'content' => '<p>Too short</p>',
            'category_id' => $category->id,
        ]);

        $response->assertSessionHasErrors(['content']);
    }

    public function test_store_validates_category_exists(): void
    {
        $this->loginAsMember();

        $response = $this->post(route('member.opinions.store'), [
            'title' => 'Test Opinion',
            'content' => '<p>This is a test opinion content with enough characters to pass validation requirements.</p>',
            'category_id' => 99999,
        ]);

        $response->assertSessionHasErrors(['category_id']);
    }

    // Edit tests
    public function test_member_can_access_edit_own_opinion(): void
    {
        $member = $this->loginAsMember();
        $opinion = Opinion::factory()->draft()->create(['user_id' => $member->id]);

        $response = $this->get(route('member.opinions.edit', $opinion));

        $response->assertStatus(200);
        $response->assertViewIs('member.opinions.edit');
    }

    public function test_member_cannot_edit_other_members_opinion(): void
    {
        $member = $this->loginAsMember();
        $otherUser = User::factory()->create();
        $opinion = Opinion::factory()->draft()->create(['user_id' => $otherUser->id]);

        $response = $this->get(route('member.opinions.edit', $opinion));

        $response->assertStatus(403);
    }

    public function test_member_cannot_edit_published_opinion(): void
    {
        $member = $this->loginAsMember();
        $opinion = Opinion::factory()->published()->create(['user_id' => $member->id]);

        $response = $this->get(route('member.opinions.edit', $opinion));

        $response->assertStatus(403);
    }

    // Update tests
    public function test_member_can_update_own_draft_opinion(): void
    {
        $member = $this->loginAsMember();
        $opinion = Opinion::factory()->draft()->create(['user_id' => $member->id]);
        $category = OpinionCategory::first();

        $response = $this->put(route('member.opinions.update', $opinion), [
            'title' => 'Updated Title',
            'content' => '<p>Updated content with enough characters to pass validation requirements.</p>',
            'category_id' => $category->id,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('opinions', [
            'id' => $opinion->id,
            'title' => 'Updated Title',
        ]);
    }

    public function test_member_cannot_update_other_members_opinion(): void
    {
        $member = $this->loginAsMember();
        $otherUser = User::factory()->create();
        $opinion = Opinion::factory()->draft()->create(['user_id' => $otherUser->id]);
        $category = OpinionCategory::first();

        $response = $this->put(route('member.opinions.update', $opinion), [
            'title' => 'Updated Title',
            'content' => '<p>Updated content with enough characters to pass validation requirements.</p>',
            'category_id' => $category->id,
        ]);

        $response->assertStatus(403);
    }

    public function test_update_validates_required_fields(): void
    {
        $member = $this->loginAsMember();
        $opinion = Opinion::factory()->draft()->create(['user_id' => $member->id]);

        $response = $this->put(route('member.opinions.update', $opinion), []);

        $response->assertSessionHasErrors(['title', 'content', 'category_id']);
    }

    // Preview tests
    public function test_member_can_preview_own_opinion(): void
    {
        $member = $this->loginAsMember();
        $opinion = Opinion::factory()->create(['user_id' => $member->id]);

        $response = $this->get(route('member.opinions.preview', $opinion));

        $response->assertStatus(200);
        $response->assertViewIs('member.opinions.preview');
    }

    public function test_member_cannot_preview_other_members_opinion(): void
    {
        $this->loginAsMember();
        $otherUser = User::factory()->create();
        $opinion = Opinion::factory()->draft()->create(['user_id' => $otherUser->id]);

        $response = $this->get(route('member.opinions.preview', $opinion));

        $response->assertStatus(403);
    }

    public function test_member_can_preview_published_opinion(): void
    {
        $member = $this->loginAsMember();
        $opinion = Opinion::factory()->published()->create(['user_id' => $member->id]);

        $response = $this->get(route('member.opinions.preview', $opinion));

        $response->assertStatus(200);
    }

    // Submit for review tests
    public function test_member_can_submit_draft_opinion_for_review(): void
    {
        $member = $this->loginAsMember();
        $opinion = Opinion::factory()->draft()->create(['user_id' => $member->id]);

        $response = $this->post(route('member.opinions.submit', $opinion), [
            'note' => 'Please review my opinion',
        ]);

        $response->assertRedirect();
        $opinion->refresh();
        $this->assertEquals(OpinionStatus::Pending, $opinion->status);
    }

    public function test_member_cannot_submit_non_draft_opinion(): void
    {
        $member = $this->loginAsMember();
        $opinion = Opinion::factory()->pending()->create(['user_id' => $member->id]);

        $response = $this->post(route('member.opinions.submit', $opinion));

        $response->assertStatus(403);
        $opinion->refresh();
        $this->assertEquals(OpinionStatus::Pending, $opinion->status);
    }

    public function test_member_cannot_submit_other_members_opinion(): void
    {
        $member = $this->loginAsMember();
        $otherUser = User::factory()->create();
        $opinion = Opinion::factory()->draft()->create(['user_id' => $otherUser->id]);

        $response = $this->post(route('member.opinions.submit', $opinion));

        $response->assertStatus(403);
    }

    public function test_submitted_opinion_has_submitted_at_timestamp(): void
    {
        $member = $this->loginAsMember();
        $opinion = Opinion::factory()->draft()->create(['user_id' => $member->id]);

        $this->post(route('member.opinions.submit', $opinion));

        $opinion->refresh();
        $this->assertNotNull($opinion->submitted_at);
    }
}
