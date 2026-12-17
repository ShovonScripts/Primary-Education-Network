<?php

namespace Tests\Unit\Models;

use App\Enums\ResourceType;
use App\Models\Resource;
use Tests\TestCase;

class ResourceModelTest extends TestCase
{
    public function test_factory_creates_valid_resource(): void
    {
        $resource = Resource::factory()->create();
        $this->assertNotNull($resource->title);
        $this->assertNotNull($resource->slug);
        $this->assertNotNull($resource->uploader);
        $this->assertNotNull($resource->category);
    }

    public function test_published_scope(): void
    {
        Resource::factory()->count(3)->published()->create();
        Resource::factory()->create();

        $this->assertEquals(3, Resource::published()->count());
    }

    public function test_featured_scope(): void
    {
        Resource::factory()->count(2)->featured()->create();
        Resource::factory()->count(3)->published()->create();

        $this->assertEquals(2, Resource::featured()->count());
    }

    public function test_by_type_scope(): void
    {
        Resource::factory()->count(2)->published()->ofType(ResourceType::PDF)->create();
        Resource::factory()->published()->ofType(ResourceType::Image)->create();

        $this->assertEquals(2, Resource::byType('pdf')->count());
    }

    public function test_popular_scope_orders_by_download_count(): void
    {
        Resource::factory()->published()->create(['download_count' => 10]);
        Resource::factory()->published()->create(['download_count' => 100]);

        $popular = Resource::popular()->get();
        $this->assertTrue($popular->first()->download_count >= $popular->last()->download_count);
    }

    public function test_auto_slugs(): void
    {
        $resource = Resource::factory()->create(['title' => 'Test Resource Title']);
        $this->assertStringStartsWith('test-resource-title', $resource->slug);
    }

    public function test_has_downloads_relation(): void
    {
        $resource = Resource::factory()->create();
        $this->assertCount(0, $resource->downloads);
    }

    public function test_has_uploader_relation(): void
    {
        $resource = Resource::factory()->create();
        $this->assertNotNull($resource->uploader);
    }

    public function test_has_category_relation(): void
    {
        $resource = Resource::factory()->create();
        $this->assertNotNull($resource->category);
    }
}
