<?php

namespace App\Services;

use App\Models\User;

class ProfileCompletionService
{
    protected array $requiredFields = [
        'name', 'email', 'mobile', 'dob', 'gender',
    ];

    protected array $profileFields = [
        'school', 'designation', 'division_id', 'district_id', 'upazila_id',
    ];

    protected array $optionalFields = [
        'bio', 'specialization', 'photo',
    ];

    public function calculate(User $user): int
    {
        $total = 0;
        $filled = 0;

        $weights = [
            'required' => 40,
            'profile' => 35,
            'optional' => 15,
            'verification' => 10,
        ];

        foreach ($this->requiredFields as $field) {
            $total += $weights['required'] / count($this->requiredFields);
            if (! empty($user->$field)) {
                $filled += $weights['required'] / count($this->requiredFields);
            }
        }

        foreach ($this->profileFields as $field) {
            $total += $weights['profile'] / count($this->profileFields);
            if (! empty($user->$field)) {
                $filled += $weights['profile'] / count($this->profileFields);
            }
        }

        foreach ($this->optionalFields as $field) {
            $total += $weights['optional'] / count($this->optionalFields);
            if (! empty($user->$field)) {
                $filled += $weights['optional'] / count($this->optionalFields);
            }
        }

        if ($user->hasVerifiedEmail()) {
            $filled += $weights['verification'];
        }
        $total += $weights['verification'];

        return (int) round(($filled / $total) * 100);
    }

    public function getMissingFields(User $user): array
    {
        $missing = [];

        foreach ($this->requiredFields as $field) {
            if (empty($user->$field)) {
                $missing[] = $field;
            }
        }

        foreach ($this->profileFields as $field) {
            if (empty($user->$field)) {
                $missing[] = $field;
            }
        }

        return $missing;
    }
}
