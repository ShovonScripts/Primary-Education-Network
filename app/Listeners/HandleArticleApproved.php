<?php

namespace App\Listeners;

use App\Enums\ActivityType;
use App\Enums\OpinionStatus;
use App\Events\ArticleApproved;
use App\Models\Activity;
use App\Models\AuditLog;
use App\Models\OpinionStatusHistory;
use App\Notifications\ArticleApprovedNotification;
use Illuminate\Support\Facades\Request;

class HandleArticleApproved
{
    public function handle(ArticleApproved $event): void
    {
        $opinion = $event->opinion;
        $editor = $event->editor;

        OpinionStatusHistory::create([
            'opinion_id' => $opinion->id,
            'user_id' => $editor->id,
            'from_status' => OpinionStatus::Pending,
            'to_status' => OpinionStatus::Approved,
            'note' => $event->note,
        ]);

        Activity::create([
            'user_id' => $editor->id,
            'type' => ActivityType::OpinionApproved,
            'description' => __('Opinion Approved'),
            'subject_type' => get_class($opinion),
            'subject_id' => $opinion->id,
            'properties' => [
                'opinion_id' => $opinion->id,
                'opinion_title' => $opinion->title,
            ],
        ]);

        AuditLog::create([
            'user_id' => $editor->id,
            'event' => 'opinion_approved',
            'auditable_type' => get_class($opinion),
            'auditable_id' => $opinion->id,
            'old_values' => ['status' => OpinionStatus::Pending->value],
            'new_values' => ['status' => OpinionStatus::Approved->value],
            'url' => Request::fullUrl(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);

        $opinion->author->notify(new ArticleApprovedNotification($opinion));
    }
}
