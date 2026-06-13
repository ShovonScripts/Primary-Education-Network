<?php

namespace App\Listeners;

use App\Enums\ActivityType;
use App\Events\UserApproved;
use App\Events\UserRejected;
use App\Events\UserRegistered;
use App\Events\UserSuspended;
use App\Models\Activity;

class LogUserActivity
{
    public function handle(UserRegistered|UserApproved|UserRejected|UserSuspended $event): void
    {
        $type = match ($event::class) {
            UserRegistered::class => ActivityType::UserRegistered,
            UserApproved::class => ActivityType::OpinionApproved,
            UserRejected::class => ActivityType::OpinionRejected,
            UserSuspended::class => ActivityType::StatusChanged,
            default => ActivityType::Updated,
        };

        $performer = match ($event::class) {
            UserRegistered::class => $event->user,
            UserApproved::class => $event->approvedBy,
            UserRejected::class => $event->rejectedBy,
            UserSuspended::class => $event->suspendedBy,
        };

        Activity::create([
            'user_id' => $performer->id,
            'type' => $type->value,
            'description' => $this->getDescription($event),
            'subject_type' => $event->user->getMorphClass(),
            'subject_id' => $event->user->id,
        ]);
    }

    private function getDescription(UserRegistered|UserApproved|UserRejected|UserSuspended $event): string
    {
        return match ($event::class) {
            UserRegistered::class => __(':name নিবন্ধিত হয়েছেন', ['name' => $event->user->name]),
            UserApproved::class => __(':name অনুমোদিত হয়েছেন', ['name' => $event->user->name]),
            UserRejected::class => __(':name প্রত্যাখ্যান হয়েছেন: :reason', [
                'name' => $event->user->name,
                'reason' => $event->reason ?? '',
            ]),
            UserSuspended::class => __(':name স্থগিত হয়েছেন: :reason', [
                'name' => $event->user->name,
                'reason' => $event->reason ?? '',
            ]),
        };
    }

    public function subscribe( $events): void
    {
        $events->listen(
            [UserRegistered::class, UserApproved::class, UserRejected::class, UserSuspended::class],
            self::class
        );
    }
}
