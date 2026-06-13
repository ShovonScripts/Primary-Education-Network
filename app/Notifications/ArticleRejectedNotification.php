<?php

namespace App\Notifications;

use App\Models\Opinion;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ArticleRejectedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Opinion $opinion,
        public string $reason,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => __('Opinion Rejected'),
            'message' => __("আপনার মতামত ':title' প্রত্যাখ্যাত হয়েছে", ['title' => $this->opinion->title]),
            'reason' => $this->reason,
            'opinion_id' => $this->opinion->id,
            'type' => 'opinion_rejected',
            'url' => route('member.opinions.preview', $this->opinion),
        ];
    }
}
