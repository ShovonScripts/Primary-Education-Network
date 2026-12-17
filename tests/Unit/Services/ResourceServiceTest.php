<?php

namespace Tests\Unit\Services;

use App\Events\ResourceDownloaded;
use App\Events\ResourcePublished;
use App\Events\ResourceUploaded;
use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\ResourceDownload;
use App\Services\ResourceService;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ResourceServiceTest extends TestCase
{
    protected ResourceService $service;

    protected $member;

    protected $admin;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(ResourceService::class);
        $this->member = $this->createMember();
        $this->admin = $this->createAdmin();
    }

    public function test_upload_creates_resource(): void
    {
        Event::fake([ResourceUploaded::class]);
        Storage::fake('public');

        $resource = $this->service->upload($this->member, [
            'title' => 'Test Resource',
            'description' => 'Test description',
            'category_id' => ResourceCategory::first()->id,
            'resource_type' => 'pdf',
            'file_size' => 1000,
        ]);

        $this->assertNotNull($resource->id);
        $this->assertEquals($this->member->id, $resource->user_id);

        Event::assertDispatched(ResourceUploaded::class);
    }

    public function test_publish_resource(): void
    {
        Event::fake([ResourcePublished::class]);

        $resource = Resource::factory()->create();

        $published = $this->service->publish($resource, $this->admin);

        $this->assertTrue($published->is_published);
        $this->assertNotNull($published->published_at);

        Event::assertDispatched(ResourcePublished::class);
    }

    public function test_unpublish_resource(): void
    {
        $resource = Resource::factory()->published()->create();

        $unpublished = $this->service->unpublish($resource);

        $this->assertFalse($unpublished->is_published);
        $this->assertNull($unpublished->published_at);
    }

    public function test_toggle_feature(): void
    {
        $resource = Resource::factory()->create(['is_featured' => false]);

        $toggled = $this->service->toggleFeature($resource);
        $this->assertTrue($toggled->is_featured);

        $toggledBack = $this->service->toggleFeature($toggled);
        $this->assertFalse($toggledBack->is_featured);
    }

    public function test_record_download_increments_count_and_creates_record(): void
    {
        Event::fake([ResourceDownloaded::class]);
        $resource = Resource::factory()->create(['download_count' => 0]);

        $this->service->recordDownload($resource, $this->member, '127.0.0.1');

        $this->assertEquals(1, $resource->fresh()->download_count);
        $this->assertEquals(1, ResourceDownload::count());
        $this->assertEquals($this->member->id, ResourceDownload::first()->user_id);

        Event::assertDispatched(ResourceDownloaded::class);
    }
}
