<?php

namespace Tests\Unit\Services;

use App\Enums\OpinionStatus;
use App\Enums\ResourceType;
use App\Models\Resource;
use App\Models\ResourceCategory;
use App\Models\ResourceDownload;
use App\Services\PublicResourceService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PublicResourceServiceTest extends TestCase
{
    use RefreshDatabase;

    protected PublicResourceService $service;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        $this->service = new PublicResourceService();
    }

    public function test_get_published_resources_returns_paginated_results(): void
    {
        Resource::factory()->count(15)->create([
            'is_published' => true,
        ]);

        $result = $this->service->getPublishedResources(5);

        $this->assertEquals(5, $result->perPage());
        $this->assertEquals(15, $result->total());
    }

    public function test_get_published_resources_filters_by_category(): void
    {
        $category = ResourceCategory::first();

        Resource::factory()->count(3)->create([
            'is_published' => true,
            'category_id' => $category->id,
        ]);

        Resource::factory()->count(2)->create([
            'is_published' => true,
        ]);

        $result = $this->service->getPublishedResources(12, $category->id);

        $this->assertEquals(3, $result->total());
    }

    public function test_get_published_resources_filters_by_type(): void
    {
        Resource::factory()->count(3)->create([
            'is_published' => true,
            'resource_type' => ResourceType::PDF,
        ]);

        Resource::factory()->count(2)->create([
            'is_published' => true,
            'resource_type' => ResourceType::Video,
        ]);

        $result = $this->service->getPublishedResources(12, null, ResourceType::PDF->value);

        $this->assertEquals(3, $result->total());
    }

    public function test_get_published_resources_excludes_unpublished(): void
    {
        Resource::factory()->count(3)->create([
            'is_published' => true,
        ]);

        Resource::factory()->count(2)->create([
            'is_published' => false,
        ]);

        $result = $this->service->getPublishedResources(12);

        $this->assertEquals(3, $result->total());
    }

    public function test_get_published_resources_orders_by_created_at_desc(): void
    {
        Resource::factory()->create([
            'is_published' => true,
            'created_at' => now()->subDays(5),
        ]);

        Resource::factory()->create([
            'is_published' => true,
            'created_at' => now(),
        ]);

        $result = $this->service->getPublishedResources(12);

        $this->assertEquals(2, $result->total());
        // Most recent should be first
        $this->assertTrue($result->first()->created_at->gt($result->last()->created_at));
    }

    public function test_get_featured_resources_returns_collection(): void
    {
        Resource::factory()->count(3)->create([
            'is_published' => true,
            'is_featured' => true,
        ]);

        $result = $this->service->getFeaturedResources(2);

        $this->assertInstanceOf(\Illuminate\Support\Collection::class, $result);
        $this->assertCount(2, $result);
    }

    public function test_get_featured_resources_respects_limit(): void
    {
        Resource::factory()->count(8)->create([
            'is_published' => true,
            'is_featured' => true,
        ]);

        $result = $this->service->getFeaturedResources(4);

        $this->assertCount(4, $result);
    }

    public function test_get_featured_resources_is_cached(): void
    {
        Resource::factory()->create([
            'is_published' => true,
            'is_featured' => true,
        ]);

        $result1 = $this->service->getFeaturedResources(1);

        Resource::factory()->create([
            'is_published' => true,
            'is_featured' => true,
        ]);

        $result2 = $this->service->getFeaturedResources(1);

        $this->assertEquals($result1->first()->id, $result2->first()->id);
    }

    public function test_get_popular_resources_returns_collection(): void
    {
        Resource::factory()->count(5)->create([
            'is_published' => true,
            'download_count' => 100,
        ]);

        $result = $this->service->getPopularResources(3);

        $this->assertInstanceOf(\Illuminate\Support\Collection::class, $result);
        $this->assertCount(3, $result);
    }

    public function test_get_popular_resources_is_cached(): void
    {
        Resource::factory()->create([
            'is_published' => true,
            'download_count' => 100,
        ]);

        $result1 = $this->service->getPopularResources(1);

        Resource::factory()->create([
            'is_published' => true,
            'download_count' => 200,
        ]);

        $result2 = $this->service->getPopularResources(1);

        $this->assertEquals($result1->first()->id, $result2->first()->id);
    }

    public function test_get_latest_resources_returns_collection(): void
    {
        Resource::factory()->count(5)->create([
            'is_published' => true,
        ]);

        $result = $this->service->getLatestResources(3);

        $this->assertInstanceOf(\Illuminate\Support\Collection::class, $result);
        $this->assertCount(3, $result);
    }

    public function test_get_latest_resources_is_cached(): void
    {
        Resource::factory()->create([
            'is_published' => true,
            'created_at' => now()->subDays(5),
        ]);

        $result1 = $this->service->getLatestResources(1);

        Resource::factory()->create([
            'is_published' => true,
            'created_at' => now(),
        ]);

        $result2 = $this->service->getLatestResources(1);

        $this->assertEquals($result1->first()->id, $result2->first()->id);
    }

    public function test_get_categories_with_counts_returns_collection(): void
    {
        $result = $this->service->getCategoriesWithCounts();

        $this->assertInstanceOf(\Illuminate\Support\Collection::class, $result);
    }

    public function test_get_categories_with_counts_includes_resources_count(): void
    {
        $category = ResourceCategory::first();

        Resource::factory()->count(4)->create([
            'is_published' => true,
            'category_id' => $category->id,
        ]);

        $result = $this->service->getCategoriesWithCounts();
        $categoryResult = $result->find($category->id);

        $this->assertNotNull($categoryResult);
        $this->assertEquals(4, $categoryResult->resources_count);
    }

    public function test_get_stats_returns_correct_structure(): void
    {
        $result = $this->service->getStats();

        $this->assertIsArray($result);
        $this->assertArrayHasKey('totalResources', $result);
        $this->assertArrayHasKey('totalDownloads', $result);
        $this->assertArrayHasKey('totalCategories', $result);
    }

    public function test_get_stats_counts_published_resources(): void
    {
        Resource::factory()->count(5)->create([
            'is_published' => true,
        ]);

        Resource::factory()->count(3)->create([
            'is_published' => false,
        ]);

        $stats = $this->service->getStats();

        $this->assertEquals(5, $stats['totalResources']);
    }

    public function test_get_stats_counts_total_downloads(): void
    {
        $resource = Resource::factory()->create([
            'is_published' => true,
        ]);

        ResourceDownload::factory()->count(7)->create([
            'resource_id' => $resource->id,
        ]);

        $stats = $this->service->getStats();

        $this->assertEquals(7, $stats['totalDownloads']);
    }

    public function test_get_stats_counts_active_categories(): void
    {
        $result = $this->service->getStats();

        // The seeder creates multiple active categories
        $this->assertGreaterThan(0, $result['totalCategories']);
    }

    public function test_published_resources_have_relationships_loaded(): void
    {
        Resource::factory()->count(3)->create([
            'is_published' => true,
        ]);

        $result = $this->service->getPublishedResources(12);

        $this->assertTrue($result->first()->relationLoaded('category'));
        $this->assertTrue($result->first()->relationLoaded('uploader'));
    }

    public function test_get_search_returns_filtered_results(): void
    {
        Resource::factory()->create([
            'is_published' => true,
            'title' => 'Math Book',
        ]);

        Resource::factory()->create([
            'is_published' => true,
            'title' => 'Science Guide',
        ]);

        $result = $this->service->getPublishedResources(12, null, null, 'Math');

        $this->assertEquals(1, $result->total());
        $this->assertStringContainsString('Math', $result->first()->title);
    }
}