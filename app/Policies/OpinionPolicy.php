<?php

namespace App\Policies;

use App\Enums\OpinionStatus;
use App\Models\Opinion;
use App\Models\User;

class OpinionPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Opinion $opinion): bool
    {
        if ($opinion->status === OpinionStatus::Published) {
            return true;
        }

        return $user->id === $opinion->user_id || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isActive();
    }

    public function update(User $user, Opinion $opinion): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id === $opinion->user_id
            && $opinion->status === OpinionStatus::Draft;
    }

    public function delete(User $user, Opinion $opinion): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        return $user->id === $opinion->user_id
            && $opinion->status === OpinionStatus::Draft;
    }

    public function submitForReview(User $user, Opinion $opinion): bool
    {
        return $user->id === $opinion->user_id
            && $opinion->status === OpinionStatus::Draft;
    }

    public function approve(User $user, Opinion $opinion): bool
    {
        return $user->isAdmin() && $opinion->status === OpinionStatus::Pending;
    }

    public function reject(User $user, Opinion $opinion): bool
    {
        return $user->isAdmin() && $opinion->status === OpinionStatus::Pending;
    }

    public function requestRevision(User $user, Opinion $opinion): bool
    {
        return $user->isAdmin() && $opinion->status === OpinionStatus::Pending;
    }

    public function publish(User $user, Opinion $opinion): bool
    {
        return $user->isAdmin() && $opinion->status === OpinionStatus::Approved;
    }

    public function unpublish(User $user, Opinion $opinion): bool
    {
        return $user->isAdmin() && $opinion->status === OpinionStatus::Published;
    }

    public function toggleFeature(User $user, Opinion $opinion): bool
    {
        return $user->isAdmin() && $opinion->status === OpinionStatus::Published;
    }

    public function schedule(User $user, Opinion $opinion): bool
    {
        return $user->isAdmin()
            && in_array($opinion->status, [OpinionStatus::Pending, OpinionStatus::Approved, OpinionStatus::Published]);
    }
}
