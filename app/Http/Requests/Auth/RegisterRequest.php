<?php

namespace App\Http\Requests\Auth;

use App\Enums\Designation;
use App\Enums\Gender;
use App\Enums\Specialization;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::defaults()],
            'mobile' => ['required', 'string', 'max:20', 'unique:users,mobile'],
            'dob' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'string', 'in:' . implode(',', array_column(Gender::cases(), 'value'))],
            'school' => ['required', 'string', 'max:255'],
            'designation' => ['required', 'string', 'in:' . implode(',', array_column(Designation::cases(), 'value'))],
            'division_id' => ['required', 'exists:divisions,id'],
            'district_id' => ['required', 'exists:districts,id'],
            'upazila_id' => ['required', 'exists:upazilas,id'],
            'bio' => ['nullable', 'string', 'max:500'],
            'specialization' => ['nullable', 'string', 'in:' . implode(',', array_column(Specialization::cases(), 'value'))],
            'photo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:2048'],
            'agree' => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('Enter your name'),
            'email.required' => __('Enter your email'),
            'email.unique' => __('This email is already registered'),
            'password.required' => __('Enter your password'),
            'password.confirmed' => __('Passwords do not match'),
            'mobile.required' => __('Enter your mobile number'),
            'mobile.unique' => __('This mobile number is already registered'),
            'dob.required' => __('Enter your date of birth'),
            'gender.required' => __('Select Gender'),
            'school.required' => __('Enter your school name'),
            'designation.required' => __('Select Designation'),
            'division_id.required' => __('Select Division'),
            'district_id.required' => __('Select District'),
            'upazila_id.required' => __('Select Upazila'),
            'photo.image' => __('Only image files can be uploaded'),
            'photo.max' => __('Image size must be less than 2MB'),
            'agree.accepted' => __('Accept the terms and conditions'),
        ];
    }
}
