<?php

namespace App\Http\Requests\Opinion;

use App\Models\OpinionCategory;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreOpinionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'content' => ['required', 'string', 'min:50'],
            'summary' => ['nullable', 'string', 'max:500'],
            'category_id' => ['required', 'integer', 'exists:opinion_categories,id'],
            'featured_image' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,webp', 'max:5120', 'dimensions:min_width=400,min_height=200'],
        ];
    }

    public function attributes(): array
    {
        return [
            'title' => __('Title'),
            'content' => __('Opinion Content'),
            'summary' => __('Summary'),
            'category_id' => __('Division'),
            'featured_image' => __('Cover Image'),
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => __('Title is required'),
            'content.required' => __('Opinion content is required'),
            'content.min' => __('Opinion must be at least 50 characters'),
            'category_id.required' => __('Select Category'),
            'category_id.exists' => __('Selected category is not valid'),
            'featured_image.image' => __('File must be an image'),
            'featured_image.max' => __('Image size must be less than 5MB'),
        ];
    }
}
