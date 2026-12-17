<?php

namespace App\Listeners;

use App\Events\UserRegistered;

class SendEmailVerificationHandler
{
    public function handle(UserRegistered $event): void
    {
        if (! $event->user->hasVerifiedEmail()) {
            $event->user->sendEmailVerificationNotification();
        }
    }
}
