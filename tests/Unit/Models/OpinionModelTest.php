<?php

namespace Tests\Unit\Models;

use App\Models\Opinion;
use Tests\TestCase;

class OpinionModelTest extends TestCase
{
    public function test_factory_creates_valid_opinion(): void
    {
        $opinion = Opinion::factory()->create();
        $this->assertNotNull($opinion->title);
        $this->assertNotNull($opinion->slug);
        $this->assertNotNull($opinion->author);
        $this->assertNotNull($opinion->category);
    }

    public function test_published_scope(): void
    {
        Opinion::factory()->count(3)->published()->create();
        Opinion::factory()->draft()->create();

        $this->assertEquals(3, Opinion::published()->count());
    }

    public function test_draft_scope(): void
    {
        Opinion::factory()->count(2)->draft()->create();
        Opinion::factory()->published()->create();

        $this->assertEquals(2, Opinion::draft()->count());
    }

    public function test_featured_scope(): void
    {
        Opinion::factory()->count(2)->featured()->create();
        Opinion::factory()->count(3)->published()->create();

        $this->assertEquals(2, Opinion::featured()->count());
    }

    public function test_opinion_auto_slugs(): void
    {
        $opinion = Opinion::factory()->create(['title' => 'Test Opinion Title']);
        $this->assertStringStartsWith('test-opinion-title', $opinion->slug);
    }

    public function test_opinion_belongs_to_author(): void
    {
        $opinion = Opinion::factory()->create();
        $this->assertNotNull($opinion->author);
        $this->assertTrue($opinion->author()->exists());
    }

    public function test_opinion_belongs_to_category(): void
    {
        $opinion = Opinion::factory()->create();
        $this->assertNotNull($opinion->category);
    }

    public function test_opinion_has_status_history(): void
    {
        $opinion = Opinion::factory()->create();
        $this->assertCount(0, $opinion->statusHistories);
    }
}
