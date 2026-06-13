<?php

namespace App\Notifications;

use App\Models\Opinion;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ArticleApprovedNotification extends Notification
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
            'title' => __('Opinion Approved'),
            'message' => __("আপনার মতামত ':title' অনুমোদিত হয়েছে", ['title' => $this->opinion->title]),
            'opinion_id' => $this->opinion->id,
            'type' => 'opinion_approved',
            'url' => route('member.opinions.preview', $this->opinion),
        ];
    }
}
