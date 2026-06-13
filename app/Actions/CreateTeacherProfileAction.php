<?php

namespace App\Actions;

use App\Models\TeacherProfile;
use App\Models\User;

class CreateTeacherProfileAction
{
    public function execute(User $user, array $data = []): TeacherProfile
    {
        return TeacherProfile::create([
            'user_id' => $user->id,
            'employee_id' => $data['employee_id'] ?? null,
            'qualifications' => $data['qualifications'] ?? null,
            'experience_years' => $data['experience_years'] ?? null,
            'social_links' => $data['social_links'] ?? null,
            'is_public' => $data['is_public'] ?? true,
        ]);
    }
}
