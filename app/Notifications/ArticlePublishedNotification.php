<?php

namespace App\Notifications;

use App\Models\Opinion;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ArticlePublishedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Opinion $opinion,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => __('Opinion Published'),
            'message' => __("আপনার মতামত ':title' প্রকাশিত হয়েছে!", ['title' => $this->opinion->title]),
            'opinion_id' => $this->opinion->id,
            'type' => 'opinion_published',
            'url' => route('opinions.show', $this->opinion->id),
        ];
    }
}
