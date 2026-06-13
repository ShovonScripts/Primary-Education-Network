<?php

namespace Tests\Feature\Member;

use App\Models\NotificationPreference;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Str;
use Tests\TestCase;

class NotificationControllerTest extends TestCase
{
    // Index tests
    public function test_authenticated_member_can_access_notifications_index(): void
    {
        $member = $this->loginAsMember();

        $response = $this->get(route('member.notifications'));

        $response->assertStatus(200);
        $response->assertViewIs('member.notifications.index');
    }

    public function test_guest_is_redirected_to_login_for_index(): void
    {
        $response = $this->get(route('member.notifications'));

        $response->assertRedirect(route('login'));
    }

    public function test_notifications_index_shows_user_notifications(): void
    {
        $member = $this->loginAsMember();
        
        $member->notify(new \App\Notifications\TestNotification('Test notification'));

        $response = $this->get(route('member.notifications'));

        $response->assertStatus(200);
        $response->assertViewHas('notifications');
        $response->assertViewHas('unreadCount');
        $response->assertViewHas('preferences');
    }

    public function test_notifications_index_shows_unread_count(): void
    {
        $member = $this->loginAsMember();
        
        $member->notify(new \App\Notifications\TestNotification('Test notification'));

        $response = $this->get(route('member.notifications'));

        $response->assertStatus(200);
        $response->assertViewHas('unreadCount');
    }

    // Read tests
    public function test_member_can_mark_notification_as_read(): void
    {
        $member = $this->loginAsMember();
        $notificationId = (string) Str::uuid();
        
        \DB::table('notifications')->insert([
            'id' => $notificationId,
            'type' => 'test_notification',
            'notifiable_type' => User::class,
            'notifiable_id' => $member->id,
            'data' => json_encode(['message' => 'Test notification']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->post(route('member.notifications.read', $notificationId));

        $response->assertRedirect();
        $this->assertNotNull(\DB::table('notifications')->where('id', $notificationId)->first()->read_at);
    }

    public function test_member_can_mark_notification_as_read_json(): void
    {
        $member = $this->loginAsMember();
        $notificationId = (string) Str::uuid();
        
        \DB::table('notifications')->insert([
            'id' => $notificationId,
            'type' => 'test_notification',
            'notifiable_type' => User::class,
            'notifiable_id' => $member->id,
            'data' => json_encode(['message' => 'Test notification']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->postJson(route('member.notifications.read', $notificationId));

        $response->assertJson(['success' => true]);
        $this->assertNotNull(\DB::table('notifications')->where('id', $notificationId)->first()->read_at);
    }

    public function test_member_can_mark_all_notifications_as_read(): void
    {
        $member = $this->loginAsMember();
        
        \DB::table('notifications')->insert([
            'id' => (string) Str::uuid(),
            'type' => 'test_notification',
            'notifiable_type' => User::class,
            'notifiable_id' => $member->id,
            'data' => json_encode(['message' => 'Test 1']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        \DB::table('notifications')->insert([
            'id' => (string) Str::uuid(),
            'type' => 'test_notification',
            'notifiable_type' => User::class,
            'notifiable_id' => $member->id,
            'data' => json_encode(['message' => 'Test 2']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->post(route('member.notifications.read-all'));

        $response->assertRedirect();
        $this->assertEquals(0, \DB::table('notifications')->where('notifiable_id', $member->id)->whereNull('read_at')->count());
    }

    public function test_member_can_mark_all_notifications_as_read_json(): void
    {
        $member = $this->loginAsMember();
        
        \DB::table('notifications')->insert([
            'id' => (string) Str::uuid(),
            'type' => 'test_notification',
            'notifiable_type' => User::class,
            'notifiable_id' => $member->id,
            'data' => json_encode(['message' => 'Test 1']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->postJson(route('member.notifications.read-all'));

        $response->assertJson(['success' => true]);
    }

    public function test_member_cannot_mark_other_users_notification_as_read(): void
    {
        $member = $this->loginAsMember();
        $otherUser = User::factory()->create();
        $notificationId = (string) Str::uuid();
        
        \DB::table('notifications')->insert([
            'id' => $notificationId,
            'type' => 'test_notification',
            'notifiable_type' => User::class,
            'notifiable_id' => $otherUser->id,
            'data' => json_encode(['message' => 'Other user notification']),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $response = $this->post(route('member.notifications.read', $notificationId));

        $response->assertRedirect();
    }

    // Preferences tests
    public function test_authenticated_member_can_access_preferences(): void
    {
        $this->loginAsMember();

        $response = $this->get(route('member.notifications.preferences'));

        $response->assertStatus(200);
        $response->assertViewIs('member.notifications.preferences');
    }

    public function test_guest_is_redirected_to_login_for_preferences(): void
    {
        $response = $this->get(route('member.notifications.preferences'));

        $response->assertRedirect(route('login'));
    }

    public function test_preferences_shows_default_preferences(): void
    {
        $member = $this->loginAsMember();

        $response = $this->get(route('member.notifications.preferences'));

        $response->assertStatus(200);
        $response->assertViewHas('preferences');
    }

    // Update preferences tests
    public function test_member_can_update_preferences(): void
    {
        $member = $this->loginAsMember();

        $response = $this->post(route('member.notifications.preferences.update'), [
            'opinion_approved' => true,
            'opinion_rejected' => false,
            'opinion_published' => true,
            'event_registration' => true,
            'event_reminder' => false,
            'resource_published' => true,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('notification_preferences', [
            'user_id' => $member->id,
            'opinion_approved' => true,
            'opinion_rejected' => false,
        ]);
    }

    public function test_update_preferences_validates_boolean_fields(): void
    {
        $this->loginAsMember();

        $response = $this->post(route('member.notifications.preferences.update'), [
            'opinion_approved' => 'not_a_boolean',
        ]);

        $response->assertSessionHasErrors(['opinion_approved']);
    }

    public function test_update_preferences_creates_preferences_if_not_exists(): void
    {
        $member = $this->loginAsMember();

        $response = $this->post(route('member.notifications.preferences.update'), [
            'opinion_approved' => true,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('notification_preferences', [
            'user_id' => $member->id,
        ]);
    }

    public function test_update_preferences_updates_existing_preferences(): void
    {
        $member = $this->loginAsMember();
        
        NotificationPreference::create([
            'user_id' => $member->id,
            'opinion_approved' => false,
            'opinion_rejected' => false,
            'opinion_published' => false,
            'event_registration' => false,
            'event_reminder' => false,
            'resource_published' => false,
        ]);

        $response = $this->post(route('member.notifications.preferences.update'), [
            'opinion_approved' => true,
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('notification_preferences', [
            'user_id' => $member->id,
            'opinion_approved' => true,
        ]);
    }

    public function test_update_preferences_with_flash_message(): void
    {
        $this->loginAsMember();

        $response = $this->post(route('member.notifications.preferences.update'), [
            'opinion_approved' => true,
        ]);

        $response->assertSessionHas('success');
    }

    public function test_guest_cannot_update_preferences(): void
    {
        $response = $this->post(route('member.notifications.preferences.update'), [
            'opinion_approved' => true,
        ]);

        $response->assertRedirect(route('login'));
    }
}