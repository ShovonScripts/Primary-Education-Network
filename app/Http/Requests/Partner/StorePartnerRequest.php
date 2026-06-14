<?php

namespace App\Http\Requests\Partner;

use Illuminate\Foundation\Http\FormRequest;

class StorePartnerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg,webp', 'max:2048'],
            'url' => ['nullable', 'string', 'url', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['nullable', 'boolean'],
        ];
    }

    public function attributes(): array
    {
        return [
            'name' => __('Name'),
            'logo' => __('Logo'),
            'url' => __('Website URL'),
            'sort_order' => __('Sort Order'),
            'is_active' => __('Active'),
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => __('Partner name is required'),
            'logo.image' => __('Logo must be an image file'),
            'url.url' => __('Website URL must be a valid URL'),
        ];
    }
}
