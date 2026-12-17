<?php

namespace App\Listeners;

use App\Enums\ActivityType;
use App\Events\ResourceDownloaded;
use App\Models\Activity;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

class HandleResourceDownloaded
{
    public function handle(ResourceDownloaded $event): void
    {
        $resource = $event->resource;
        $user = $event->user;

        if (! $user) {
            return;
        }

        Activity::create([
            'user_id' => $user->id,
            'type' => ActivityType::ResourceDownloaded,
            'description' => __('Resource Downloaded'),
            'subject_type' => get_class($resource),
            'subject_id' => $resource->id,
            'properties' => [
                'resource_id' => $resource->id,
                'resource_title' => $resource->title,
            ],
        ]);

        AuditLog::create([
            'user_id' => $user->id,
            'event' => 'resource_downloaded',
            'auditable_type' => get_class($resource),
            'auditable_id' => $resource->id,
            'old_values' => ['download_count' => $resource->getOriginal('download_count') ?? 0],
            'new_values' => ['download_count' => $resource->download_count],
            'url' => Request::fullUrl(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }
}
