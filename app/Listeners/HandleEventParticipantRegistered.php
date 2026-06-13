<?php

namespace App\Listeners;

use App\Enums\ActivityType;
use App\Events\EventParticipantRegistered;
use App\Models\Activity;
use App\Models\AuditLog;
use App\Notifications\RegistrationConfirmationNotification;
use Illuminate\Support\Facades\Request;

class HandleEventParticipantRegistered
{
    public function handle(EventParticipantRegistered $event): void
    {
        $eventModel = $event->event;
        $participant = $event->participant;

        Activity::create([
            'user_id' => $participant->id,
            'type' => ActivityType::EventRegistered,
            'description' => __('Registered for event'),
            'subject_type' => get_class($eventModel),
            'subject_id' => $eventModel->id,
            'properties' => [
                'event_id' => $eventModel->id,
                'event_title' => $eventModel->title,
            ],
        ]);

        AuditLog::create([
            'user_id' => $participant->id,
            'event' => 'event_registered',
            'auditable_type' => get_class($eventModel),
            'auditable_id' => $eventModel->id,
            'old_values' => [],
            'new_values' => ['event_id' => $eventModel->id, 'user_id' => $participant->id],
            'url' => Request::fullUrl(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);

        $participant->notify(new RegistrationConfirmationNotification($eventModel));
    }
}
