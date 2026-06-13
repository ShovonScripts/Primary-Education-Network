<?php

namespace App\Services;

use App\Actions\AssignRoleAction;
use App\Actions\CreateTeacherProfileAction;
use App\Actions\CreateUserAction;
use App\Events\UserRegistered;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class RegistrationService
{
    public function __construct(
        private CreateUserAction $createUser,
        private CreateTeacherProfileAction $createProfile,
        private AssignRoleAction $assignRole,
    ) {}

    public function register(array $data): User
    {
        return DB::transaction(function () use ($data) {
            $user = $this->createUser->execute($data);

            $this->createProfile->execute($user, [
                'experience_years' => $data['experience_years'] ?? null,
                'qualifications' => $data['qualifications'] ?? null,
            ]);

            $this->assignRole->execute($user, 'member');

            if ($data['photo'] ?? false) {
                $user->update([
                    'photo' => $data['photo']->store('photos', 'public'),
                ]);
            }

            UserRegistered::dispatch($user);

            return $user;
        });
    }
}
