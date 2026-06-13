<?php

namespace App\Listeners;

use App\Enums\ActivityType;
use App\Enums\OpinionStatus;
use App\Events\ArticlePublished;
use App\Models\Activity;
use App\Models\AuditLog;
use App\Models\OpinionStatusHistory;
use App\Notifications\ArticlePublishedNotification;
use Illuminate\Support\Facades\Request;

class HandleArticlePublished
{
    public function handle(ArticlePublished $event): void
    {
        $opinion = $event->opinion;
        $editor = $event->editor;

        OpinionStatusHistory::create([
            'opinion_id' => $opinion->id,
            'user_id' => $editor->id,
            'from_status' => OpinionStatus::Approved,
            'to_status' => OpinionStatus::Published,
        ]);

        Activity::create([
            'user_id' => $editor->id,
            'type' => ActivityType::OpinionPublished,
            'description' => __('Opinion Published'),
            'subject_type' => get_class($opinion),
            'subject_id' => $opinion->id,
            'properties' => [
                'opinion_id' => $opinion->id,
                'opinion_title' => $opinion->title,
            ],
        ]);

        AuditLog::create([
            'user_id' => $editor->id,
            'event' => 'opinion_published',
            'auditable_type' => get_class($opinion),
            'auditable_id' => $opinion->id,
            'old_values' => ['status' => OpinionStatus::Approved->value],
            'new_values' => ['status' => OpinionStatus::Published->value],
            'url' => Request::fullUrl(),
            'ip_address' => Request::ip(),
            'user_agent' => Request::userAgent(),
        ]);

        $opinion->author->notify(new ArticlePublishedNotification($opinion));
    }
}
