<?php

namespace App\Listeners;

use App\Enums\ActivityType;
use App\Enums\EventStatus;
use App\Events\EventCreated;
use App\Models\Activity;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

class HandleEventCreated
{
    public function handle(EventCreated $event): void
    {
        $eventModel = $event->event;
        $creator = $event->creator;

        Activity::create([
            'user_id' => $creator->id,
            'type' => ActivityType::EventCreated,
            'description' => __('Event Created'),
            'subject_type' => get_class($eventModel),
            'subject_id' => $eventModel->id,
            'properties' => [
                'event_id' => $eventModel->id,
                'event_title' => $eventModel->title,
            ],
        ]);

        AuditLog::create([
            'user_id' => $creator->id,
            'event' => 'event_created',
            'auditable_type' => get_class($eventModel),
            'auditable_id' => $eventModel->id,
            'old_values' => [],
            'new_values' => [
                'title' => $eventModel->title,
                'status' => EventStatus::Draft->value,
            ],
            'url' => Request::fullUrl(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }
}
