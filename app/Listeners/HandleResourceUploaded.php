<?php

namespace App\Listeners;

use App\Enums\ActivityType;
use App\Events\ResourceUploaded;
use App\Models\Activity;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Request;

class HandleResourceUploaded
{
    public function handle(ResourceUploaded $event): void
    {
        $resource = $event->resource;
        $uploader = $event->uploader;

        Activity::create([
            'user_id' => $uploader->id,
            'type' => ActivityType::ResourceUploaded,
            'description' => __('Resource Uploaded'),
            'subject_type' => get_class($resource),
            'subject_id' => $resource->id,
            'properties' => [
                'resource_id' => $resource->id,
                'resource_title' => $resource->title,
            ],
        ]);

        AuditLog::create([
            'user_id' => $uploader->id,
            'event' => 'resource_uploaded',
            'auditable_type' => get_class($resource),
            'auditable_id' => $resource->id,
            'old_values' => [],
            'new_values' => [
                'title' => $resource->title,
                'resource_type' => $resource->resource_type->value,
            ],
            'url' => Request::fullUrl(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }
}
