<?php

namespace App\Listeners;

use App\Enums\ActivityType;
use App\Enums\OpinionStatus;
use App\Events\ArticleRejected;
use App\Models\Activity;
use App\Models\AuditLog;
use App\Models\OpinionStatusHistory;
use App\Notifications\ArticleRejectedNotification;
use Illuminate\Support\Facades\Request;

class HandleArticleRejected
{
    public function handle(ArticleRejected $event): void
    {
        $opinion = $event->opinion;
        $editor = $event->editor;

        OpinionStatusHistory::create([
            'opinion_id' => $opinion->id,
            'user_id' => $editor->id,
            'from_status' => OpinionStatus::Pending,
            'to_status' => OpinionStatus::Rejected,
            'note' => $event->reason,
        ]);

        Activity::create([
            'user_id' => $editor->id,
            'type' => ActivityType::OpinionRejected,
            'description' => __('Opinion Rejected'),
            'subject_type' => get_class($opinion),
            'subject_id' => $opinion->id,
            'properties' => [
                'opinion_id' => $opinion->id,
                'opinion_title' => $opinion->title,
                'reason' => $event->reason,
            ],
        ]);

        AuditLog::create([
            'user_id' => $editor->id,
            'event' => 'opinion_rejected',
            'auditable_type' => get_class($opinion),
            'auditable_id' => $opinion->id,
            'old_values' => ['status' => OpinionStatus::Pending->value],
            'new_values' => ['status' => OpinionStatus::Rejected->value],
            'url' => Request::fullUrl(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);

        $opinion->author->notify(new ArticleRejectedNotification($opinion, $event->reason));
    }
}
