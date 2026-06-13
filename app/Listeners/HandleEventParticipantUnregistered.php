<?php

namespace App\Listeners;

use App\Enums\ActivityType;
use App\Events\EventParticipantUnregistered;
use App\Models\Activity;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

class HandleEventParticipantUnregistered
{
    public function handle(EventParticipantUnregistered $event): void
    {
        $eventModel = $event->event;
        $participant = $event->participant;

        Activity::create([
            'user_id' => $participant->id,
            'type' => ActivityType::EventUnregistered,
            'description' => __('Unregistered from event'),
            'subject_type' => get_class($eventModel),
            'subject_id' => $eventModel->id,
            'properties' => [
                'event_id' => $eventModel->id,
                'event_title' => $eventModel->title,
            ],
        ]);

        AuditLog::create([
            'user_id' => $participant->id,
            'event' => 'event_unregistered',
            'auditable_type' => get_class($eventModel),
            'auditable_id' => $eventModel->id,
            'old_values' => ['status' => 'registered'],
            'new_values' => ['status' => 'cancelled'],
            'url' => Request::fullUrl(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }
}
