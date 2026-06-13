<?php

namespace App\Policies;

use App\Models\Resource;
use App\Models\User;

class ResourcePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Resource $resource): bool
    {
        if ($resource->is_published) {
            return true;
        }

        return $user->id === $resource->user_id || $user->isAdmin();
    }

    public function create(User $user): bool
    {
        return $user->isActive();
    }

    public function update(User $user, Resource $resource): bool
    {
        return $user->isAdmin() || $user->id === $resource->user_id;
    }

    public function delete(User $user, Resource $resource): bool
    {
        return $user->isAdmin() || $user->id === $resource->user_id;
    }

    public function publish(User $user, Resource $resource): bool
    {
        return $user->isAdmin();
    }

    public function toggleFeature(User $user, Resource $resource): bool
    {
        return $user->isAdmin();
    }

    public function download(User $user, Resource $resource): bool
    {
        return $resource->is_published;
    }
}
