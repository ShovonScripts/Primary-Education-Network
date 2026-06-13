<?php

namespace App\Listeners;

use App\Enums\ActivityType;
use App\Enums\EventStatus;
use App\Events\EventCancelled;
use App\Models\Activity;
use App\Models\AuditLog;
use App\Notifications\EventCancelledNotification;
use Illuminate\Support\Facades\Request;

class HandleEventCancelled
{
    public function handle(EventCancelled $event): void
    {
        $eventModel = $event->event;
        $editor = $event->editor;

        Activity::create([
            'user_id' => $editor->id,
            'type' => ActivityType::EventCancelled,
            'description' => __('Event Cancelled'),
            'subject_type' => get_class($eventModel),
            'subject_id' => $eventModel->id,
            'properties' => [
                'event_id' => $eventModel->id,
                'event_title' => $eventModel->title,
                'reason' => $event->reason,
            ],
        ]);

        AuditLog::create([
            'user_id' => $editor->id,
            'event' => 'event_cancelled',
            'auditable_type' => get_class($eventModel),
            'auditable_id' => $eventModel->id,
            'old_values' => ['status' => $eventModel->getOriginal('status')?->value ?? EventStatus::Published->value],
            'new_values' => ['status' => EventStatus::Cancelled->value, 'reason' => $event->reason],
            'url' => Request::fullUrl(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);

        $eventModel->organizer->notify(new EventCancelledNotification($eventModel, $event->reason));
    }
}
