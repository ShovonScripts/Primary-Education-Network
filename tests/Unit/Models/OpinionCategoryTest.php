<?php

namespace Tests\Unit\Models;

use App\Models\Opinion;
use App\Models\OpinionCategory;
use Tests\TestCase;

class OpinionCategoryTest extends TestCase
{
    public function test_can_be_instantiated_via_factory(): void
    {
        $cat = OpinionCategory::factory()->create();
        $this->assertInstanceOf(OpinionCategory::class, $cat);
    }

    public function test_is_active_cast_returns_boolean(): void
    {
        $cat = OpinionCategory::factory()->create(['is_active' => true]);
        $this->assertTrue($cat->is_active);
        $this->assertIsBool($cat->is_active);
    }

    public function test_sort_order_cast_returns_integer(): void
    {
        $cat = OpinionCategory::factory()->create(['sort_order' => 5]);
        $this->assertIsInt($cat->sort_order);
        $this->assertEquals(5, $cat->sort_order);
    }

    public function test_opinions_relationship_returns_has_many(): void
    {
        $cat = OpinionCategory::factory()->create();
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\HasMany::class, $cat->opinions());
    }

    public function test_opinions_relationship_returns_opinions_collection(): void
    {
        $cat = OpinionCategory::factory()->create();
        $opinion = \App\Models\Opinion::factory()->create(['category_id' => $cat->id]);
        $this->assertCount(1, $cat->opinions);
        $this->assertInstanceOf(Opinion::class, $cat->opinions->first());
    }

    public function test_published_opinions_relationship_returns_only_published(): void
    {
        $cat = OpinionCategory::factory()->create();
        \App\Models\Opinion::factory()->create(['category_id' => $cat->id, 'status' => \App\Enums\OpinionStatus::Published]);
        \App\Models\Opinion::factory()->create(['category_id' => $cat->id, 'status' => \App\Enums\OpinionStatus::Draft]);

        $this->assertCount(1, $cat->publishedOpinions);
        $this->assertEquals(\App\Enums\OpinionStatus::Published, $cat->publishedOpinions->first()->status);
    }
}