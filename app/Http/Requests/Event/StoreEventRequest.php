<?php

namespace App\Http\Requests\Event;

use Illuminate\Foundation\Http\FormRequest;

class StoreEventRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string', 'min:50'],
            'banner' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120'],
            'location' => ['required', 'string', 'max:255'],
            'event_type' => ['required', 'string', 'in:online,offline'],
            'event_category' => ['nullable', 'string', 'max:100'],
            'start_date' => ['required', 'date', 'after:now'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'registration_deadline' => ['nullable', 'date', 'before_or_equal:start_date'],
            'capacity' => ['nullable', 'integer', 'min:1'],
            'allow_registration' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => __('Title'),
            'description' => __('Description'),
            'banner' => __('Banner'),
            'location' => __('Location'),
            'event_type' => __('Event Type'),
            'event_category' => __('Division'),
            'start_date' => __('Start Date'),
            'end_date' => __('End Date'),
            'registration_deadline' => __('Registration End Date'),
            'capacity' => __('Maximum Participants'),
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => __('Title is required'),
            'description.required' => __('Description is required'),
            'description.min' => __('Description must be at least 50 characters'),
            'location.required' => __('Location is required'),
            'event_type.required' => __('Select Event Type'),
            'event_type.in' => __('Event type must be online or offline'),
            'start_date.required' => __('Start date is required'),
            'start_date.after' => __('Start date must be after the current time'),
            'end_date.required' => __('End date is required'),
            'end_date.after' => __('End date must be after start date'),
            'registration_deadline.before_or_equal' => __('Registration end date must be on or after the start date'),
            'capacity.integer' => __('Maximum participants must be a number'),
            'allow_registration.boolean' => __('Registration setting must be true or false'),
        ];
    }
}
