<?php

namespace Tests\Unit\Models;

use App\Models\Opinion;
use App\Models\OpinionModerationNote;
use Tests\TestCase;

class OpinionModerationNoteTest extends TestCase
{
    public function test_can_be_instantiated_via_factory(): void
    {
        $note = OpinionModerationNote::factory()->create();
        $this->assertInstanceOf(OpinionModerationNote::class, $note);
    }

    public function test_meta_cast_returns_array(): void
    {
        $note = OpinionModerationNote::factory()->create(['meta' => ['key' => 'value']]);
        $this->assertIsArray($note->meta);
        $this->assertEquals('value', $note->meta['key']);
    }

    public function test_opinion_relationship_returns_belongs_to(): void
    {
        $note = OpinionModerationNote::factory()->create();
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $note->opinion());
    }

    public function test_opinion_relationship_returns_parent_opinion(): void
    {
        $opinion = \App\Models\Opinion::factory()->create();
        $note = OpinionModerationNote::factory()->create(['opinion_id' => $opinion->id]);
        $this->assertInstanceOf(Opinion::class, $note->opinion);
        $this->assertEquals($opinion->id, $note->opinion->id);
    }

    public function test_user_relationship_returns_belongs_to(): void
    {
        $note = OpinionModerationNote::factory()->create();
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $note->user());
    }

    public function test_user_relationship_returns_author_user(): void
    {
        $member = $this->createMember();
        $note = OpinionModerationNote::factory()->create(['user_id' => $member->id]);
        $this->assertInstanceOf(\App\Models\User::class, $note->user);
        $this->assertEquals($member->id, $note->user->id);
    }

    public function test_soft_deletes_excludes_record_from_default_query(): void
    {
        $note = OpinionModerationNote::factory()->create();
        $note->delete();

        $this->assertNotNull($note->deleted_at);
        $this->assertNull(OpinionModerationNote::find($note->id));
    }

    public function test_with_trashed_includes_soft_deleted_record(): void
    {
        $note = OpinionModerationNote::factory()->create();
        $note->delete();

        $found = OpinionModerationNote::withTrashed()->find($note->id);
        $this->assertNotNull($found);
    }
}