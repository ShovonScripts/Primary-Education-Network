<?php

namespace App\Services;

use App\Models\NotificationPreference;
use App\Models\User;
use App\Notifications\ArticleApprovedNotification;
use App\Notifications\ArticlePublishedNotification;
use App\Notifications\ArticleRejectedNotification;
use App\Notifications\EventReminderNotification;
use App\Notifications\RegistrationConfirmationNotification;
use App\Notifications\ResourcePublishedNotification;

class NotificationService
{
    protected array $typeMap = [
        'opinion_approved' => [
            'notification' => ArticleApprovedNotification::class,
            'preference' => 'opinion_approved',
        ],
        'opinion_rejected' => [
            'notification' => ArticleRejectedNotification::class,
            'preference' => 'opinion_rejected',
        ],
        'opinion_published' => [
            'notification' => ArticlePublishedNotification::class,
            'preference' => 'opinion_published',
        ],
        'event_registration' => [
            'notification' => RegistrationConfirmationNotification::class,
            'preference' => 'event_registration',
        ],
        'event_reminder' => [
            'notification' => EventReminderNotification::class,
            'preference' => 'event_reminder',
        ],
        'resource_published' => [
            'notification' => ResourcePublishedNotification::class,
            'preference' => 'resource_published',
        ],
    ];

    public function send(User $user, string $type, array $data): void
    {
        $config = $this->typeMap[$type] ?? null;

        if (! $config) {
            return;
        }

        $prefs = NotificationPreference::getDefaults($user->id);

        if (! $prefs->isAllowed($config['preference'])) {
            return;
        }

        $notificationClass = $config['notification'];
        $user->notify(new $notificationClass(...$data));
    }

    public function getAvailableTypes(): array
    {
        return array_keys($this->typeMap);
    }

    public function markAsRead(User $user, string $notificationId): void
    {
        $user->notifications()
            ->where('id', $notificationId)
            ->update(['read_at' => now()]);
    }

    public function markAllAsRead(User $user): void
    {
        $user->unreadNotifications()->update(['read_at' => now()]);
    }

    public function getUnreadCount(User $user): int
    {
        return $user->unreadNotifications()->count();
    }
}
