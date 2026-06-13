<?php

namespace Tests\Unit\Services;

use App\Models\NotificationPreference;
use App\Models\Opinion;
use App\Notifications\ArticleApprovedNotification;
use App\Services\NotificationService;
use Illuminate\Notifications\AnonymousNotifiable;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class NotificationServiceTest extends TestCase
{
    private NotificationService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = $this->app->make(NotificationService::class);
    }

    public function test_get_available_types_returns_array(): void
    {
        $types = $this->service->getAvailableTypes();

        $this->assertIsArray($types);
        $this->assertNotEmpty($types);
        $this->assertContains('opinion_approved', $types);
        $this->assertContains('opinion_rejected', $types);
        $this->assertContains('opinion_published', $types);
        $this->assertContains('event_registration', $types);
        $this->assertContains('event_reminder', $types);
        $this->assertContains('resource_published', $types);
    }

    public function test_send_dispatches_notification_to_user(): void
    {
        Notification::fake();

        $member = $this->createMember();
        $opinion = \App\Models\Opinion::factory()->create(['user_id' => $member->id]);

        $this->service->send($member, 'opinion_approved', ['opinion' => $opinion]);

        Notification::assertSentTo($member, ArticleApprovedNotification::class);
    }

    public function test_send_respects_preference_toggles(): void
    {
        Notification::fake();

        $member = $this->createMember();

        $prefs = NotificationPreference::getDefaults($member->id);
        $prefs->update(['opinion_approved' => false]);

        $opinion = \App\Models\Opinion::factory()->create(['user_id' => $member->id]);

        $this->service->send($member, 'opinion_approved', ['opinion' => $opinion]);

        Notification::assertNothingSent();
    }

    public function test_mark_as_read_sets_read_at(): void
    {
        $member = $this->createMember();
        $notification = $member->notifications()->create([
            'id' => \Illuminate\Support\Str::uuid(),
            'type' => ArticleApprovedNotification::class,
            'data' => ['title' => 'Test'],
        ]);

        $this->assertNull($notification->read_at);

        $this->service->markAsRead($member, $notification->id);

        $this->assertNotNull($notification->fresh()->read_at);
    }

    public function test_mark_all_as_read_marks_all_unread(): void
    {
        $member = $this->createMember();

        $member->notifications()->create([
            'id' => \Illuminate\Support\Str::uuid(),
            'type' => ArticleApprovedNotification::class,
            'data' => ['title' => 'Test 1'],
        ]);

        $member->notifications()->create([
            'id' => \Illuminate\Support\Str::uuid(),
            'type' => ArticleApprovedNotification::class,
            'data' => ['title' => 'Test 2'],
        ]);

        $this->assertEquals(2, $this->service->getUnreadCount($member));

        $this->service->markAllAsRead($member);

        $this->assertEquals(0, $member->fresh()->unreadNotifications()->count());
    }

    public function test_get_unread_count_returns_correct_count(): void
    {
        $member = $this->createMember();

        $this->assertEquals(0, $this->service->getUnreadCount($member));

        $member->notifications()->create([
            'id' => \Illuminate\Support\Str::uuid(),
            'type' => ArticleApprovedNotification::class,
            'data' => ['title' => 'Test'],
        ]);

        $this->assertEquals(1, $this->service->getUnreadCount($member));
    }
}
