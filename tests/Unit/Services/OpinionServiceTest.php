<?php

namespace Tests\Unit\Services;

use App\Enums\OpinionStatus;
use App\Events\OpinionSubmitted;
use App\Models\Opinion;
use App\Models\OpinionCategory;
use App\Services\OpinionService;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class OpinionServiceTest extends TestCase
{
    protected OpinionService $service;
    protected $member;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(OpinionService::class);
        $this->member = $this->createMember();
    }

    public function test_create_draft_creates_opinion_with_draft_status(): void
    {
        $category = OpinionCategory::first();
        $opinion = $this->service->createDraft($this->member, [
            'title' => 'Test Opinion',
            'content' => '<p>Test content</p>',
            'category_id' => $category->id,
        ]);

        $this->assertNotNull($opinion->id);
        $this->assertEquals(OpinionStatus::Draft, $opinion->status);
        $this->assertEquals($this->member->id, $opinion->user_id);
    }

    public function test_update_draft_updates_opinion(): void
    {
        $category = OpinionCategory::first();
        $opinion = $this->service->createDraft($this->member, [
            'title' => 'Original Title',
            'content' => '<p>Original content</p>',
            'category_id' => $category->id,
        ]);

        $updated = $this->service->updateDraft($opinion, [
            'title' => 'Updated Title',
            'content' => '<p>Updated content</p>',
            'category_id' => $category->id,
        ]);

        $this->assertEquals('Updated Title', $updated->title);
    }

    public function test_submit_for_review_changes_status_and_dispatches_event(): void
    {
        Event::fake([OpinionSubmitted::class]);

        $category = OpinionCategory::first();
        $opinion = $this->service->createDraft($this->member, [
            'title' => 'Test Opinion',
            'content' => '<p>Test content</p>',
            'category_id' => $category->id,
        ]);

        $this->service->submitForReview($opinion, $this->member, 'Ready for review');

        $this->assertEquals(OpinionStatus::Pending, $opinion->fresh()->status);

        Event::assertDispatched(OpinionSubmitted::class);
    }
}
