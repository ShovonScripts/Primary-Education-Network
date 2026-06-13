<?php

namespace App\Http\Requests\Resource;

use App\Enums\ResourceType;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreResourceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'category_id' => ['nullable', 'integer', 'exists:resource_categories,id'],
            'author' => ['nullable', 'string', 'max:255'],
            'tags' => ['nullable', 'string'],
            'thumbnail' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
            'is_featured' => ['nullable', 'boolean'],
            'is_published' => ['nullable', 'boolean'],
        ];

        $resourceType = $this->input('resource_type');

        if ($resourceType === 'video') {
            $rules['file_url'] = ['required', 'url', 'max:500'];
        } else {
            $rules['file'] = ['required', 'file', 'mimes:pdf,doc,docx,ppt,pptx,xls,xlsx,zip', 'max:51200'];
        }

        $rules['resource_type'] = ['required', 'string', Rule::in(collect(ResourceType::cases())->pluck('value')->toArray())];

        return $rules;
    }

    public function attributes(): array
    {
        return [
            'title' => __('Title'),
            'description' => __('Description'),
            'category_id' => __('Division'),
            'resource_type' => __('Resource Type'),
            'file' => __('File'),
            'file_url' => __('Video Link'),
            'thumbnail' => __('Thumbnail'),
            'author' => __('Author'),
            'tags' => __('Tags'),
        ];
    }

    public function messages(): array
    {
        return [
            'title.required' => __('Title is required'),
            'file.required' => __('File is required'),
            'file.max' => __('File size must be less than 50MB'),
            'file_url.required' => __('Video link is required'),
            'file_url.url' => __('Enter a valid URL'),
            'resource_type.required' => __('Select Resource Type'),
            'resource_type.in' => __('Resource type is not valid'),
            'category_id.exists' => __('Selected category is not valid'),
        ];
    }
}
