<?php

namespace App\Listeners;

use App\Enums\ActivityType;
use App\Enums\EventStatus;
use App\Events\EventPublished;
use App\Models\Activity;
use App\Models\AuditLog;
use App\Notifications\EventPublishedNotification;
use Illuminate\Support\Facades\Request;

class HandleEventPublished
{
    public function handle(EventPublished $event): void
    {
        $eventModel = $event->event;
        $editor = $event->editor;

        Activity::create([
            'user_id' => $editor->id,
            'type' => ActivityType::EventPublished,
            'description' => __('Event Published'),
            'subject_type' => get_class($eventModel),
            'subject_id' => $eventModel->id,
            'properties' => [
                'event_id' => $eventModel->id,
                'event_title' => $eventModel->title,
            ],
        ]);

        AuditLog::create([
            'user_id' => $editor->id,
            'event' => 'event_published',
            'auditable_type' => get_class($eventModel),
            'auditable_id' => $eventModel->id,
            'old_values' => ['status' => EventStatus::Draft->value],
            'new_values' => ['status' => EventStatus::Published->value],
            'url' => Request::fullUrl(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);

        $eventModel->organizer->notify(new EventPublishedNotification($eventModel));
    }
}
