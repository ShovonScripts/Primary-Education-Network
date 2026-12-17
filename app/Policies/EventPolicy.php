<?php

namespace App\Policies;

use App\Enums\EventStatus;
use App\Models\Event;
use App\Models\User;

class EventPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Event $event): bool
    {
        if ($event->status === EventStatus::Published) {
            return true;
        }

        return $user->id === $event->user_id || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isActive();
    }

    public function update(User $user, Event $event): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id === $event->user_id && $event->status === EventStatus::Draft;
    }

    public function delete(User $user, Event $event): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id === $event->user_id && $event->status === EventStatus::Draft;
    }

    public function publish(User $user, Event $event): bool
    {
        return $user->isAdmin();
    }

    public function cancel(User $user, Event $event): bool
    {
        return $user->isAdmin();
    }

    public function toggleFeature(User $user, Event $event): bool
    {
        return $user->isAdmin();
    }

    public function register(User $user, Event $event): bool
    {
        if (! $user->isActive()) {
            return false;
        }

        if ($event->status !== EventStatus::Published) {
            return false;
        }

        if ($event->registration_deadline && $event->registration_deadline->isPast()) {
            return false;
        }

        if ($event->capacity && $event->current_participants >= $event->capacity) {
            return false;
        }

        return true;
    }
}
