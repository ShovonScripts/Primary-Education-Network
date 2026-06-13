<?php

namespace App\Events;

use App\Models\Event;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;

class EventParticipantRegistered
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(
        public Event $event,
        public User $participant,
    ) {}
}
