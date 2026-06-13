<?php

namespace App\Notifications;

use App\Models\Resource;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class ResourcePublishedNotification extends Notification
{
    use Queueable;

    public function __construct(
        protected Resource $resource,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->resource->title,
            'message' => __('একটি নতুন রিসোর্স প্রকাশিত হয়েছে: :title', ['title' => $this->resource->title]),
            'resource_id' => $this->resource->id,
            'resource_slug' => $this->resource->slug,
            'type' => 'resource_published',
            'url' => route('resources.show', $this->resource),
        ];
    }
}
