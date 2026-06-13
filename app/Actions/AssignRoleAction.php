<?php

namespace App\Actions;

use App\Models\Role;
use App\Models\User;

class AssignRoleAction
{
    public function execute(User $user, string|array $roles): void
    {
        $roleNames = is_array($roles) ? $roles : [$roles];

        foreach ($roleNames as $name) {
            $role = Role::where('name', $name)->first();
            if ($role) {
                $user->roles()->syncWithoutDetaching([$role->id]);
            }
        }
    }
}
