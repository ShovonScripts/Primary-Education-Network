<?php

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RegistrationConfirmationNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Event $event,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => __('Event Registration Confirmed'),
            'message' => __("আপনি ':title' ইভেন্টে নিবন্ধিত হয়েছেন!", ['title' => $this->event->title]),
            'event_id' => $this->event->id,
            'type' => 'event_registered',
            'url' => route('events.show', $this->event),
        ];
    }
}
