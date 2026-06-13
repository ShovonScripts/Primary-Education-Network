<?php

namespace App\Listeners;

use App\Enums\ActivityType;
use App\Enums\OpinionStatus;
use App\Events\RevisionRequested;
use App\Models\Activity;
use App\Models\AuditLog;
use App\Models\OpinionModerationNote;
use App\Models\OpinionStatusHistory;
use App\Notifications\RevisionRequestedNotification;
use Illuminate\Support\Facades\Request;

class HandleRevisionRequested
{
    public function handle(RevisionRequested $event): void
    {
        $opinion = $event->opinion;
        $editor = $event->editor;

        OpinionStatusHistory::create([
            'opinion_id' => $opinion->id,
            'user_id' => $editor->id,
            'from_status' => OpinionStatus::Pending,
            'to_status' => OpinionStatus::Draft,
            'note' => $event->note,
        ]);

        OpinionModerationNote::create([
            'opinion_id' => $opinion->id,
            'user_id' => $editor->id,
            'type' => 'revision',
            'note' => $event->note,
        ]);

        Activity::create([
            'user_id' => $editor->id,
            'type' => ActivityType::StatusChanged,
            'description' => __('Revision Requested'),
            'subject_type' => get_class($opinion),
            'subject_id' => $opinion->id,
            'properties' => [
                'opinion_id' => $opinion->id,
                'opinion_title' => $opinion->title,
                'note' => $event->note,
            ],
        ]);

        AuditLog::create([
            'user_id' => $editor->id,
            'event' => 'opinion_revision_requested',
            'auditable_type' => get_class($opinion),
            'auditable_id' => $opinion->id,
            'old_values' => ['status' => OpinionStatus::Pending->value],
            'new_values' => ['status' => OpinionStatus::Draft->value],
            'url' => Request::fullUrl(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);

        $opinion->author->notify(new RevisionRequestedNotification($opinion, $event->note));
    }
}
