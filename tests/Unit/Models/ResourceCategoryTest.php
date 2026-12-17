<?php

namespace Tests\Unit\Models;

use App\Models\Resource;
use App\Models\ResourceCategory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Tests\TestCase;

class ResourceCategoryTest extends TestCase
{
    public function test_can_be_instantiated_via_factory(): void
    {
        $cat = ResourceCategory::factory()->create();
        $this->assertInstanceOf(ResourceCategory::class, $cat);
    }

    public function test_is_active_cast_returns_boolean(): void
    {
        $cat = ResourceCategory::factory()->create(['is_active' => true]);
        $this->assertTrue($cat->is_active);
        $this->assertIsBool($cat->is_active);
    }

    public function test_sort_order_cast_returns_integer(): void
    {
        $cat = ResourceCategory::factory()->create(['sort_order' => 3]);
        $this->assertIsInt($cat->sort_order);
        $this->assertEquals(3, $cat->sort_order);
    }

    public function test_resources_relationship_returns_has_many(): void
    {
        $cat = ResourceCategory::factory()->create();
        $this->assertInstanceOf(HasMany::class, $cat->resources());
    }

    public function test_resources_relationship_returns_resource_collection(): void
    {
        $cat = ResourceCategory::factory()->create();
        $resource = Resource::factory()->create(['category_id' => $cat->id]);
        $this->assertCount(1, $cat->resources);
        $this->assertInstanceOf(Resource::class, $cat->resources->first());
    }

    public function test_published_resources_relationship_returns_only_published(): void
    {
        $cat = ResourceCategory::factory()->create();
        Resource::factory()->create(['category_id' => $cat->id, 'is_published' => true]);
        Resource::factory()->create(['category_id' => $cat->id, 'is_published' => false]);

        $this->assertCount(1, $cat->publishedResources);
        $this->assertTrue($cat->publishedResources->first()->is_published);
    }

    public function test_slug_is_generated_automatically_on_create(): void
    {
        $cat = ResourceCategory::factory()->create(['name' => 'Test Category', 'slug' => null]);
        $this->assertNotNull($cat->slug);
        $this->assertStringContainsString('test-category', $cat->slug);
    }
}
