<?php

namespace App\Notifications;

use App\Models\Event;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class EventCancelledNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Event $event,
        public string $reason,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => __('Event Cancelled'),
            'message' => __("ইভেন্ট ':title' বাতিল করা হয়েছে। কারণ: :reason", [
                'title' => $this->event->title,
                'reason' => $this->reason,
            ]),
            'event_id' => $this->event->id,
            'type' => 'event_cancelled',
            'url' => route('events.show', $this->event),
        ];
    }
}
