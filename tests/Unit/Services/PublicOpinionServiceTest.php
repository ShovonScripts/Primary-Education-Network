<?php

namespace Tests\Unit\Services;

use App\Enums\OpinionStatus;
use App\Models\Opinion;
use App\Models\OpinionCategory;
use App\Models\User;
use App\Services\PublicOpinionService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class PublicOpinionServiceTest extends TestCase
{
    use RefreshDatabase;

    protected PublicOpinionService $service;

    protected function setUp(): void
    {
        parent::setUp();
        Cache::flush();
        $this->service = new PublicOpinionService();
    }

    public function test_get_featured_opinion_returns_single_opinion(): void
    {
        Opinion::factory()->create([
            'status' => OpinionStatus::Published,
            'is_featured' => true,
            'published_at' => now(),
        ]);

        $result = $this->service->getFeaturedOpinion();

        $this->assertInstanceOf(Opinion::class, $result);
    }

    public function test_get_featured_opinion_returns_null_when_none(): void
    {
        $result = $this->service->getFeaturedOpinion();

        $this->assertNull($result);
    }

    public function test_get_featured_opinion_is_cached(): void
    {
        Opinion::factory()->create([
            'status' => OpinionStatus::Published,
            'is_featured' => true,
            'published_at' => now(),
        ]);

        $result1 = $this->service->getFeaturedOpinion();

        // Add another featured opinion
        Opinion::factory()->create([
            'status' => OpinionStatus::Published,
            'is_featured' => true,
            'published_at' => now()->addMinute(),
        ]);

        $result2 = $this->service->getFeaturedOpinion();

        // Should still be the first one (cached)
        $this->assertEquals($result1->id, $result2->id);
    }

    public function test_get_latest_opinions_returns_paginated_results(): void
    {
        Opinion::factory()->count(15)->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
        ]);

        $result = $this->service->getLatestOpinions(5);

        $this->assertEquals(5, $result->perPage());
        $this->assertEquals(15, $result->total());
    }

    public function test_get_latest_opinions_filters_by_category(): void
    {
        $category = OpinionCategory::first();
        $otherCategory = OpinionCategory::where('id', '!=', $category->id)->first();

        Opinion::factory()->count(3)->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
            'category_id' => $category->id,
        ]);

        Opinion::factory()->count(2)->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
            'category_id' => $otherCategory ? $otherCategory->id : ($category->id + 100),
        ]);

        $result = $this->service->getLatestOpinions(12, $category->id);

        $this->assertEquals(3, $result->total());
    }

    public function test_get_latest_opinions_filters_by_author(): void
    {
        $author = $this->createMember();

        Opinion::factory()->count(3)->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
            'user_id' => $author->id,
        ]);

        Opinion::factory()->count(2)->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
        ]);

        $result = $this->service->getLatestOpinions(12, null, $author->id);

        $this->assertEquals(3, $result->total());
    }

    public function test_get_latest_opinions_orders_by_published_at_desc(): void
    {
        Opinion::factory()->create([
            'status' => OpinionStatus::Published,
            'published_at' => now()->subDays(5),
        ]);

        Opinion::factory()->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
        ]);

        $result = $this->service->getLatestOpinions(12);

        $this->assertEquals(2, $result->total());
        // Most recent should be first
        $this->assertTrue($result->first()->published_at->gt($result->last()->published_at));
    }

    public function test_get_latest_opinions_excludes_non_published(): void
    {
        Opinion::factory()->count(2)->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
        ]);

        Opinion::factory()->create([
            'status' => OpinionStatus::Draft,
        ]);

        Opinion::factory()->create([
            'status' => OpinionStatus::Pending,
        ]);

        $result = $this->service->getLatestOpinions(12);

        $this->assertEquals(2, $result->total());
    }

    public function test_get_popular_opinions_returns_collection(): void
    {
        Opinion::factory()->count(5)->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
            'view_count' => 100,
        ]);

        $result = $this->service->getPopularOpinions(3);

        $this->assertInstanceOf(\Illuminate\Support\Collection::class, $result);
        $this->assertCount(3, $result);
    }

    public function test_get_popular_opinions_is_cached(): void
    {
        Opinion::factory()->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
            'view_count' => 100,
        ]);

        $result1 = $this->service->getPopularOpinions(1);

        // Add higher view count
        Opinion::factory()->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
            'view_count' => 200,
        ]);

        $result2 = $this->service->getPopularOpinions(1);

        $this->assertEquals($result1->first()->id, $result2->first()->id);
    }

    public function test_get_categories_with_counts_returns_collection(): void
    {
        $result = $this->service->getCategoriesWithCounts();

        $this->assertInstanceOf(\Illuminate\Support\Collection::class, $result);
    }

    public function test_get_categories_with_counts_includes_opinions_count(): void
    {
        $category = OpinionCategory::first();

        Opinion::factory()->count(3)->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
            'category_id' => $category->id,
        ]);

        $result = $this->service->getCategoriesWithCounts();
        $categoryResult = $result->find($category->id);

        $this->assertNotNull($categoryResult);
        $this->assertEquals(3, $categoryResult->opinions_count);
    }

    public function test_get_featured_authors_returns_collection(): void
    {
        $author = $this->createMember();

        Opinion::factory()->count(5)->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
            'user_id' => $author->id,
        ]);

        $result = $this->service->getFeaturedAuthors(4);

        $this->assertInstanceOf(\Illuminate\Support\Collection::class, $result);
    }

    public function test_get_featured_authors_respects_limit(): void
    {
        $author1 = $this->createMember(['email' => 'author1@test.com']);
        $author2 = $this->createMember(['email' => 'author2@test.com']);
        $author3 = $this->createMember(['email' => 'author3@test.com']);

        Opinion::factory()->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
            'user_id' => $author1->id,
        ]);

        Opinion::factory()->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
            'user_id' => $author2->id,
        ]);

        Opinion::factory()->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
            'user_id' => $author3->id,
        ]);

        $result = $this->service->getFeaturedAuthors(2);

        $this->assertCount(2, $result);
    }

    public function test_get_stats_returns_correct_structure(): void
    {
        $result = $this->service->getStats();

        $this->assertIsArray($result);
        $this->assertArrayHasKey('totalOpinions', $result);
        $this->assertArrayHasKey('activeAuthors', $result);
    }

    public function test_get_stats_counts_published_opinions(): void
    {
        Opinion::factory()->count(4)->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
        ]);

        Opinion::factory()->count(2)->create([
            'status' => OpinionStatus::Draft,
        ]);

        $stats = $this->service->getStats();

        $this->assertEquals(4, $stats['totalOpinions']);
    }

    public function test_get_stats_counts_unique_active_authors(): void
    {
        $author1 = $this->createMember(['email' => 'author1@test.com']);
        $author2 = $this->createMember(['email' => 'author2@test.com']);

        Opinion::factory()->count(3)->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
            'user_id' => $author1->id,
        ]);

        Opinion::factory()->count(5)->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
            'user_id' => $author2->id,
        ]);

        $stats = $this->service->getStats();

        $this->assertEquals(2, $stats['activeAuthors']);
    }

    public function test_get_related_opinions_returns_collection(): void
    {
        $category = OpinionCategory::first();
        $author = $this->createMember();

        $opinion = Opinion::factory()->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
            'category_id' => $category->id,
            'user_id' => $author->id,
        ]);

        Opinion::factory()->count(3)->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
            'category_id' => $category->id,
        ]);

        $result = $this->service->getRelatedOpinions($opinion, 3);

        $this->assertInstanceOf(\Illuminate\Support\Collection::class, $result);
    }

    public function test_get_related_opinions_excludes_self(): void
    {
        $category = OpinionCategory::first();
        $author = $this->createMember();

        $opinion = Opinion::factory()->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
            'category_id' => $category->id,
            'user_id' => $author->id,
        ]);

        $result = $this->service->getRelatedOpinions($opinion, 5);

        $this->assertFalse($result->contains('id', $opinion->id));
    }

    public function test_get_related_opinions_respects_limit(): void
    {
        $category = OpinionCategory::first();
        $author = $this->createMember();

        $opinion = Opinion::factory()->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
            'category_id' => $category->id,
            'user_id' => $author->id,
        ]);

        Opinion::factory()->count(10)->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
            'category_id' => $category->id,
        ]);

        $result = $this->service->getRelatedOpinions($opinion, 3);

        $this->assertCount(3, $result);
    }

    public function test_latest_opinions_have_relationships_loaded(): void
    {
        Opinion::factory()->count(3)->create([
            'status' => OpinionStatus::Published,
            'published_at' => now(),
        ]);

        $result = $this->service->getLatestOpinions(12);

        $this->assertTrue($result->first()->relationLoaded('author'));
        $this->assertTrue($result->first()->relationLoaded('category'));
    }
}