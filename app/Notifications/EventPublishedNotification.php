<?php

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class EventPublishedNotification extends Notification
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
            'title' => __('Event Published'),
            'message' => __("আপনার ইভেন্ট ':title' প্রকাশিত হয়েছে!", ['title' => $this->event->title]),
            'event_id' => $this->event->id,
            'type' => 'event_published',
            'url' => route('events.show', $this->event),
        ];
    }
}
