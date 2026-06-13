<?php

namespace App\Listeners;

use App\Enums\ActivityType;
use App\Enums\OpinionStatus;
use App\Events\OpinionSubmitted;
use App\Models\Activity;
use App\Models\OpinionStatusHistory;

class HandleOpinionSubmitted
{
    public function handle(OpinionSubmitted $event): void
    {
        $opinion = $event->opinion;
        $user = $event->user;

        OpinionStatusHistory::create([
            'opinion_id' => $opinion->id,
            'user_id' => $user->id,
            'from_status' => OpinionStatus::Draft,
            'to_status' => OpinionStatus::Pending,
            'note' => $event->note,
        ]);

        Activity::create([
            'user_id' => $user->id,
            'type' => ActivityType::OpinionSubmitted,
            'description' => __('Opinion Submitted'),
            'subject_type' => OpinionStatusHistory::class,
            'subject_id' => $opinion->id,
            'properties' => [
                'opinion_id' => $opinion->id,
                'opinion_title' => $opinion->title,
            ],
        ]);
    }
}
