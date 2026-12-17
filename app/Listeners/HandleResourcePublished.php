<?php

namespace App\Listeners;

use App\Enums\ActivityType;
use App\Events\ResourcePublished;
use App\Models\Activity;
use App\Models\AuditLog;
use App\Models\User;
use App\Notifications\ResourcePublishedNotification;
use Illuminate\Support\Facades\Request;

class HandleResourcePublished
{
    public function handle(ResourcePublished $event): void
    {
        $resource = $event->resource;
        $editor = $event->editor;

        Activity::create([
            'user_id' => $editor->id,
            'type' => ActivityType::ResourcePublished,
            'description' => __('Resource Published'),
            'subject_type' => get_class($resource),
            'subject_id' => $resource->id,
            'properties' => [
                'resource_id' => $resource->id,
                'resource_title' => $resource->title,
            ],
        ]);

        AuditLog::create([
            'user_id' => $editor->id,
            'event' => 'resource_published',
            'auditable_type' => get_class($resource),
            'auditable_id' => $resource->id,
            'old_values' => ['is_published' => false],
            'new_values' => ['is_published' => true],
            'url' => Request::fullUrl(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);

        $broadcastUsers = User::whereHas('notificationPreferences', fn ($q) => $q->where('resource_published', true))
            ->orWhereDoesntHave('notificationPreferences')
            ->get();

        foreach ($broadcastUsers as $user) {
            $user->notify(new ResourcePublishedNotification($resource));
        }
    }
}
