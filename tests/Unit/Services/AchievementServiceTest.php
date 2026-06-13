<?php

namespace Tests\Unit\Services;

use App\Enums\OpinionStatus;
use App\Models\Opinion;
use App\Models\User;
use App\Services\AchievementService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AchievementServiceTest extends TestCase
{
    use RefreshDatabase;

    protected AchievementService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new AchievementService();
    }

    public function test_returns_empty_achievements_for_new_user(): void
    {
        $user = $this->createMember();

        $achievements = $this->service->forUser($user);

        $this->assertIsArray($achievements);
        $this->assertCount(5, $achievements);

        // First achievement should be locked (no published opinions)
        $this->assertFalse($achievements[0]['earned']);
        $this->assertTrue($achievements[0]['locked']);
        $this->assertNull($achievements[0]['date']);
    }

    public function test_returns_first_achievement_when_user_has_published_opinion(): void
    {
        $user = $this->createMember();

        Opinion::factory()->create([
            'user_id' => $user->id,
            'status' => OpinionStatus::Published,
            'published_at' => now(),
        ]);

        $achievements = $this->service->forUser($user);

        $this->assertTrue($achievements[0]['earned']);
        $this->assertFalse($achievements[0]['locked']);
        $this->assertNotNull($achievements[0]['date']);
    }

    public function test_returns_second_achievement_when_user_has_three_published_opinions(): void
    {
        $user = $this->createMember();

        for ($i = 0; $i < 3; $i++) {
            Opinion::factory()->create([
                'user_id' => $user->id,
                'status' => OpinionStatus::Published,
                'published_at' => now()->addMinutes($i),
            ]);
        }

        $achievements = $this->service->forUser($user);

        $this->assertTrue($achievements[1]['earned']);
        $this->assertFalse($achievements[1]['locked']);
    }

    public function test_returns_third_achievement_when_user_has_five_published_opinions(): void
    {
        $user = $this->createMember();

        for ($i = 0; $i < 5; $i++) {
            Opinion::factory()->create([
                'user_id' => $user->id,
                'status' => OpinionStatus::Published,
                'published_at' => now()->addMinutes($i),
            ]);
        }

        $achievements = $this->service->forUser($user);

        $this->assertTrue($achievements[2]['earned']);
        $this->assertFalse($achievements[2]['locked']);
    }

    public function test_returns_fourth_achievement_when_user_has_ten_published_opinions(): void
    {
        $user = $this->createMember();

        for ($i = 0; $i < 10; $i++) {
            Opinion::factory()->create([
                'user_id' => $user->id,
                'status' => OpinionStatus::Published,
                'published_at' => now()->addMinutes($i),
            ]);
        }

        $achievements = $this->service->forUser($user);

        $this->assertTrue($achievements[3]['earned']);
        $this->assertFalse($achievements[3]['locked']);
    }

    public function test_active_member_achievement_is_locked_for_new_account(): void
    {
        $user = $this->createMember();

        $achievements = $this->service->forUser($user);

        // Account age is 0 days, so active member achievement should be locked
        $this->assertFalse($achievements[4]['earned']);
        $this->assertTrue($achievements[4]['locked']);
    }

    public function test_draft_opinions_do_not_count_towards_achievements(): void
    {
        $user = $this->createMember();

        Opinion::factory()->create([
            'user_id' => $user->id,
            'status' => OpinionStatus::Draft,
            'published_at' => null,
        ]);

        $achievements = $this->service->forUser($user);

        // First achievement should still be locked since no published opinions
        $this->assertFalse($achievements[0]['earned']);
    }

    public function test_pending_opinions_do_not_count_towards_achievements(): void
    {
        $user = $this->createMember();

        Opinion::factory()->create([
            'user_id' => $user->id,
            'status' => OpinionStatus::Pending,
            'submitted_at' => now(),
        ]);

        $achievements = $this->service->forUser($user);

        $this->assertFalse($achievements[0]['earned']);
    }

    public function test_achievements_contain_required_keys(): void
    {
        $user = $this->createMember();

        $achievements = $this->service->forUser($user);

        foreach ($achievements as $achievement) {
            $this->assertArrayHasKey('icon', $achievement);
            $this->assertArrayHasKey('title', $achievement);
            $this->assertArrayHasKey('description', $achievement);
            $this->assertArrayHasKey('earned', $achievement);
            $this->assertArrayHasKey('date', $achievement);
            $this->assertArrayHasKey('locked', $achievement);
        }
    }

    public function test_icons_are_svg_strings(): void
    {
        $user = $this->createMember();

        $achievements = $this->service->forUser($user);

        foreach ($achievements as $achievement) {
            $this->assertStringStartsWith('<svg', $achievement['icon']);
            $this->assertStringContainsString('</svg>', $achievement['icon']);
        }
    }
}