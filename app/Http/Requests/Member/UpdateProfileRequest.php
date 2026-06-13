<?php

namespace App\Http\Requests\Member;

use App\Enums\Designation;
use App\Enums\Gender;
use App\Enums\Specialization;
use Illuminate\Foundation\Http\FormRequest;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'mobile' => ['required', 'string', 'max:20', 'unique:users,mobile,' . $this->user()->id],
            'dob' => ['required', 'date', 'before:today'],
            'gender' => ['required', 'string', 'in:' . implode(',', array_column(Gender::cases(), 'value'))],
            'school' => ['required', 'string', 'max:255'],
            'designation' => ['required', 'string', 'in:' . implode(',', array_column(Designation::cases(), 'value'))],
            'division_id' => ['required', 'exists:divisions,id'],
            'district_id' => ['required', 'exists:districts,id'],
            'upazila_id' => ['required', 'exists:upazilas,id'],
            'bio' => ['nullable', 'string', 'max:500'],
            'specialization' => ['nullable', 'string', 'in:' . implode(',', array_column(Specialization::cases(), 'value'))],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('Enter your name'),
            'mobile.unique' => __('This mobile number is already in use'),
            'dob.required' => __('Enter your date of birth'),
            'gender.required' => __('Select Gender'),
            'school.required' => __('Enter your school name'),
            'designation.required' => __('Select Designation'),
            'division_id.required' => __('Select Category'),
            'district_id.required' => __('Select District'),
            'upazila_id.required' => __('Select Upazila'),
            'photo.image' => __('Only image files can be uploaded'),
            'photo.max' => __('Image size must be less than 5MB'),
        ];
    }
}
