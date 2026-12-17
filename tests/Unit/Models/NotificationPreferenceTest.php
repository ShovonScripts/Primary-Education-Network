<?php

namespace Tests\Unit\Models;

use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Tests\TestCase;

class NotificationPreferenceTest extends TestCase
{
    public function test_can_be_instantiated_via_factory(): void
    {
        $pref = NotificationPreference::factory()->create();
        $this->assertInstanceOf(NotificationPreference::class, $pref);
    }

    public function test_user_relationship_returns_belongs_to(): void
    {
        $pref = NotificationPreference::factory()->create();
        $this->assertInstanceOf(BelongsTo::class, $pref->user());
    }

    public function test_user_relationship_returns_owner_user(): void
    {
        $member = $this->createMember();
        $pref = NotificationPreference::factory()->create(['user_id' => $member->id]);
        $this->assertInstanceOf(User::class, $pref->user);
        $this->assertEquals($member->id, $pref->user->id);
    }

    public function test_boolean_casts_return_booleans(): void
    {
        $pref = NotificationPreference::factory()->create([
            'opinion_approved' => true,
            'opinion_rejected' => false,
        ]);
        $this->assertTrue($pref->opinion_approved);
        $this->assertFalse($pref->opinion_rejected);
    }

    public function test_get_defaults_creates_preferences_with_defaults(): void
    {
        $member = $this->createMember();
        $pref = NotificationPreference::getDefaults($member->id);

        $this->assertTrue($pref->opinion_approved);
        $this->assertTrue($pref->opinion_rejected);
        $this->assertTrue($pref->opinion_published);
        $this->assertTrue($pref->event_registration);
        $this->assertTrue($pref->event_reminder);
        $this->assertTrue($pref->resource_published);
    }

    public function test_get_defaults_returns_existing_preferences(): void
    {
        $member = $this->createMember();
        $existing = NotificationPreference::factory()->create([
            'user_id' => $member->id,
            'opinion_approved' => false,
        ]);

        $pref = NotificationPreference::getDefaults($member->id);
        $this->assertEquals($existing->id, $pref->id);
        $this->assertFalse($pref->opinion_approved);
    }

    public function test_is_allowed_returns_true_for_allowed_type(): void
    {
        $pref = NotificationPreference::factory()->create(['opinion_approved' => true]);
        $this->assertTrue($pref->isAllowed('opinion_approved'));
    }

    public function test_is_allowed_returns_false_for_disallowed_type(): void
    {
        $pref = NotificationPreference::factory()->create(['opinion_rejected' => false]);
        $this->assertFalse($pref->isAllowed('opinion_rejected'));
    }

    public function test_is_allowed_returns_default_true_for_unknown_type(): void
    {
        $pref = NotificationPreference::factory()->create();
        $this->assertTrue($pref->isAllowed('unknown_type'));
    }
}
