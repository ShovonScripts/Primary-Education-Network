<?php

namespace Tests\Unit\Services;

use App\Enums\OpinionStatus;
use App\Events\ArticleApproved;
use App\Events\ArticlePublished;
use App\Events\ArticleRejected;
use App\Events\RevisionRequested;
use App\Models\Opinion;
use App\Services\EditorialService;
use Illuminate\Support\Facades\Event;
use Tests\TestCase;

class EditorialServiceTest extends TestCase
{
    protected EditorialService $service;

    protected $admin;

    protected $editor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(EditorialService::class);
        $this->admin = $this->createAdmin();
        $this->editor = $this->createAdmin(['email' => 'editor@test.com']);
    }

    public function test_approve_changes_status_and_dispatches_event(): void
    {
        Event::fake([ArticleApproved::class]);
        $opinion = Opinion::factory()->pending()->create();

        $result = $this->service->approve($opinion, $this->admin, 'Approved');

        $this->assertEquals(OpinionStatus::Approved, $result->fresh()->status);
        Event::assertDispatched(ArticleApproved::class);
    }

    public function test_reject_changes_status_and_dispatches_event(): void
    {
        Event::fake([ArticleRejected::class]);
        $opinion = Opinion::factory()->pending()->create();

        $result = $this->service->reject($opinion, $this->admin, 'Insufficient quality');

        $this->assertEquals(OpinionStatus::Rejected, $result->fresh()->status);
        Event::assertDispatched(ArticleRejected::class);
    }

    public function test_request_revision_changes_status_to_draft(): void
    {
        Event::fake([RevisionRequested::class]);
        $opinion = Opinion::factory()->pending()->create();

        $result = $this->service->requestRevision($opinion, $this->admin, 'Please revise');

        $this->assertEquals(OpinionStatus::Draft, $result->fresh()->status);
        Event::assertDispatched(RevisionRequested::class);
    }

    public function test_publish_changes_status_and_dispatches_event(): void
    {
        Event::fake([ArticlePublished::class]);
        $opinion = Opinion::factory()->create(['status' => OpinionStatus::Approved]);

        $result = $this->service->publish($opinion, $this->admin);

        $this->assertEquals(OpinionStatus::Published, $result->fresh()->status);
        $this->assertNotNull($result->fresh()->published_at);
        Event::assertDispatched(ArticlePublished::class);
    }

    public function test_unpublish_reverts_to_approved(): void
    {
        $opinion = Opinion::factory()->published()->create();

        $result = $this->service->unpublish($opinion, $this->admin);

        $this->assertEquals(OpinionStatus::Approved, $result->fresh()->status);
        $this->assertNull($result->fresh()->published_at);
    }

    public function test_toggle_feature(): void
    {
        $opinion = Opinion::factory()->published()->create(['is_featured' => false]);

        $toggled = $this->service->toggleFeature($opinion);
        $this->assertTrue($toggled->fresh()->is_featured);

        $toggledBack = $this->service->toggleFeature($toggled);
        $this->assertFalse($toggledBack->fresh()->is_featured);
    }
}
