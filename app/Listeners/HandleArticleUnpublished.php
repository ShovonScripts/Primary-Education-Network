<?php

namespace App\Listeners;

use App\Enums\ActivityType;
use App\Enums\OpinionStatus;
use App\Events\ArticleUnpublished;
use App\Models\Activity;
use App\Models\AuditLog;
use App\Models\OpinionStatusHistory;
use Illuminate\Support\Facades\Request;

class HandleArticleUnpublished
{
    public function handle(ArticleUnpublished $event): void
    {
        $opinion = $event->opinion;
        $editor = $event->editor;

        OpinionStatusHistory::create([
            'opinion_id' => $opinion->id,
            'user_id' => $editor->id,
            'from_status' => OpinionStatus::Published,
            'to_status' => OpinionStatus::Approved,
        ]);

        Activity::create([
            'user_id' => $editor->id,
            'type' => ActivityType::StatusChanged,
            'description' => __('Opinion has been unpublished'),
            'subject_type' => get_class($opinion),
            'subject_id' => $opinion->id,
            'properties' => [
                'opinion_id' => $opinion->id,
                'opinion_title' => $opinion->title,
            ],
        ]);

        AuditLog::create([
            'user_id' => $editor->id,
            'event' => 'opinion_unpublished',
            'auditable_type' => get_class($opinion),
            'auditable_id' => $opinion->id,
            'old_values' => ['status' => OpinionStatus::Published->value],
            'new_values' => ['status' => OpinionStatus::Approved->value],
            'url' => Request::fullUrl(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);
    }
}
