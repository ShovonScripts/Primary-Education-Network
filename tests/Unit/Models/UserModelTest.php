<?php

namespace Tests\Unit\Models;

use App\Enums\UserStatus;
use App\Models\NotificationPreference;
use App\Models\User;
use Tests\TestCase;

class UserModelTest extends TestCase
{
    public function test_user_has_fillable_attributes(): void
    {
        $user = $this->createMember();
        $this->assertNotEmpty($user->name);
        $this->assertNotEmpty($user->email);
    }

    public function test_user_casts_are_correct(): void
    {
        $user = $this->createMember();
        $this->assertIsString($user->status->value);
        $this->assertInstanceOf(UserStatus::class, $user->status);
    }

    public function test_user_is_admin_checks_role(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();

        $this->assertTrue($admin->isAdmin());
        $this->assertFalse($member->isAdmin());
    }

    public function test_user_is_active_checks_status(): void
    {
        $active = $this->createMember();
        $pending = $this->createPendingMember();

        $this->assertTrue($active->isActive());
        $this->assertFalse($pending->isActive());
    }

    public function test_user_has_role(): void
    {
        $admin = $this->createAdmin();
        $member = $this->createMember();

        $this->assertTrue($admin->hasRole('admin'));
        $this->assertTrue($member->hasRole('member'));
        $this->assertFalse($member->hasRole('admin'));
    }

    public function test_user_assign_role(): void
    {
        $user = $this->createMember();
        $this->assertFalse($user->hasRole('admin'));

        $user->assignRole('admin');
        $this->assertTrue($user->fresh()->hasRole('admin'));
    }

    public function test_user_has_opinions_relationship(): void
    {
        $member = $this->createMember();
        $this->assertCount(0, $member->opinions);
    }

    public function test_user_has_events_relationship(): void
    {
        $member = $this->createMember();
        $this->assertCount(0, $member->events);
    }

    public function test_user_has_resources_relationship(): void
    {
        $member = $this->createMember();
        $this->assertCount(0, $member->resources);
    }

    public function test_user_has_notification_preferences(): void
    {
        $member = $this->createMember();
        $prefs = NotificationPreference::getDefaults($member->id);

        $this->assertTrue($prefs->opinion_approved);
        $this->assertTrue($prefs->resource_published);
    }

    public function test_user_soft_deletes(): void
    {
        $member = $this->createMember();
        $member->delete();

        $this->assertNotNull($member->deleted_at);
        $this->assertNull(User::find($member->id));
    }
}
