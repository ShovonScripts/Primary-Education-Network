<?php

namespace App\Actions;

use App\Enums\UserStatus;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class CreateUserAction
{
    public function execute(array $data): User
    {
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'mobile' => $data['mobile'] ?? null,
            'dob' => $data['dob'] ?? null,
            'gender' => $data['gender'] ?? null,
            'school' => $data['school'] ?? null,
            'designation' => $data['designation'] ?? null,
            'bio' => $data['bio'] ?? null,
            'specialization' => $data['specialization'] ?? null,
            'division_id' => $data['division_id'] ?? null,
            'district_id' => $data['district_id'] ?? null,
            'upazila_id' => $data['upazila_id'] ?? null,
            'status' => UserStatus::Pending->value,
        ]);

        return $user;
    }
}
