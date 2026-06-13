<?php

namespace App\Notifications;

use App\Models\Opinion;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class RevisionRequestedNotification extends Notification
{
    use Queueable;

    public function __construct(
        public Opinion $opinion,
        public string $note,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => __('Revision Required'),
            'message' => __("আপনার মতামত ':title'-এ পুনর্বিবেচনা প্রয়োজন", ['title' => $this->opinion->title]),
            'note' => $this->note,
            'opinion_id' => $this->opinion->id,
            'type' => 'opinion_revision',
            'url' => route('member.opinions.edit', $this->opinion),
        ];
    }
}
