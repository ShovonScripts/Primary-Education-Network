<?php

namespace App\Http\Requests\Admin;

use App\Enums\Designation;
use App\Enums\Gender;
use App\Enums\Specialization;
use App\Enums\UserStatus;
use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        $userId = $this->route('user')->id;

        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $userId],
            'mobile' => ['required', 'string', 'max:20', 'unique:users,mobile,' . $userId],
            'dob' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'string', 'in:' . implode(',', array_column(Gender::cases(), 'value'))],
            'school' => ['required', 'string', 'max:255'],
            'designation' => ['required', 'string', 'in:' . implode(',', array_column(Designation::cases(), 'value'))],
            'specialization' => ['nullable', 'string', 'in:' . implode(',', array_column(Specialization::cases(), 'value'))],
            'bio' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'status' => ['required', 'string', 'in:' . implode(',', array_column(UserStatus::cases(), 'value'))],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('Enter your name'),
            'email.required' => __('Enter your email'),
            'email.unique' => __('This email is already in use'),
            'mobile.required' => __('Enter your mobile number'),
            'mobile.unique' => __('This mobile number is already in use'),
            'dob.required' => __('Enter your date of birth'),
            'gender.required' => __('Select Gender'),
            'school.required' => __('Enter your school name'),
            'designation.required' => __('Select Designation'),
            'photo.image' => __('Only image files can be uploaded'),
            'photo.max' => __('Image size must be less than 5MB'),
            'status.required' => __('Select Status'),
        ];
    }
}
