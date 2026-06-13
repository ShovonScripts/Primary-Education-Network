<?php

namespace Tests\Unit\Models;

use App\Enums\OpinionStatus;
use App\Models\Opinion;
use App\Models\OpinionStatusHistory;
use Tests\TestCase;

class OpinionStatusHistoryTest extends TestCase
{
    public function test_can_be_instantiated_via_factory(): void
    {
        $history = OpinionStatusHistory::factory()->create();
        $this->assertInstanceOf(OpinionStatusHistory::class, $history);
    }

    public function test_from_status_cast_returns_enum_instance(): void
    {
        $history = OpinionStatusHistory::factory()->create([
            'from_status' => OpinionStatus::Pending,
            'to_status' => OpinionStatus::Approved,
        ]);
        $this->assertInstanceOf(OpinionStatus::class, $history->from_status);
    }

    public function test_to_status_cast_returns_enum_instance(): void
    {
        $history = OpinionStatusHistory::factory()->create([
            'from_status' => OpinionStatus::Pending,
            'to_status' => OpinionStatus::Approved,
        ]);
        $this->assertInstanceOf(OpinionStatus::class, $history->to_status);
    }

    public function test_opinion_relationship_returns_belongs_to(): void
    {
        $history = OpinionStatusHistory::factory()->create();
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $history->opinion());
    }

    public function test_opinion_relationship_returns_parent_opinion(): void
    {
        $opinion = \App\Models\Opinion::factory()->create();
        $history = OpinionStatusHistory::factory()->create(['opinion_id' => $opinion->id]);
        $this->assertInstanceOf(Opinion::class, $history->opinion);
        $this->assertEquals($opinion->id, $history->opinion->id);
    }

    public function test_user_relationship_returns_belongs_to(): void
    {
        $history = OpinionStatusHistory::factory()->create();
        $this->assertInstanceOf(\Illuminate\Database\Eloquent\Relations\BelongsTo::class, $history->user());
    }

    public function test_user_relationship_returns_actor_user(): void
    {
        $member = $this->createMember();
        $history = OpinionStatusHistory::factory()->create(['user_id' => $member->id]);
        $this->assertInstanceOf(\App\Models\User::class, $history->user);
        $this->assertEquals($member->id, $history->user->id);
    }
}