<?php

namespace Modules\Frontend\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class BlogPostRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'category_id' => [
                'nullable',
                'integer',
                'exists:blog_categories,id',
            ],

            'thumbnail_id' => [
                'nullable',
                'integer',
                'exists:media,id',
            ],

            'title' => [
                'required',
                'string',
                'max:220',
            ],

            'slug' => [
                'nullable',
                'string',
                'max:240',
            ],

            'excerpt' => [
                'nullable',
                'string',
                'max:500',
            ],

            'content' => [
                'required',
                'string',
            ],

            'meta_title' => [
                'nullable',
                'string',
                'max:255',
            ],

            'meta_description' => [
                'nullable',
                'string',
            ],

            'status' => [
                'required',
                'in:draft,published,archived',
            ],

            'is_featured' => [
                'required',
                'boolean',
            ],

            'sort_order' => [
                'required',
                'integer',
                'min:0',
            ],

            'published_at' => [
                'nullable',
                'date',
            ],

            'tags' => [
                'nullable',
                'array',
            ],

            'tags.*' => [
                'required',
                'integer',
                'distinct',
                'exists:tags,id',
            ],
        ];
    }

    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Post title is required.',
            'title.max' => 'Post title cannot exceed 220 characters.',
            'content.required' => 'Post content is required.',
            'status.required' => 'Please select post status.',
            'status.in' => 'Invalid post status.',
            'tags.*.exists' => 'One or more selected tags are invalid.',
            'category_id.exists' => 'Selected category is invalid.',
            'thumbnail_id.exists' => 'Selected thumbnail is invalid.',
        ];
    }
}
