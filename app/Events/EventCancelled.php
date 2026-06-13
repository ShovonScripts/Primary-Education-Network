<?php

namespace App\Events;

use App\Models\Event;
use App\Models\User;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;

class EventCancelled
{
    use Dispatchable, InteractsWithSockets;

    public function __construct(
        public Event $event,
        public User $editor,
        public string $reason,
    ) {}
}
