<?php

namespace Modules\Portfolio\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ProjectRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */

    public function rules(): array
    {
        $userId = Auth::user()->userId;

        return [
            'category_id' => [
                'nullable',
                'integer',
                Rule::exists('project_categories', 'id')
                    ->where('userId', $userId),
            ],

            'thumbnail_id' => [
                'nullable',
                'integer',
                Rule::exists('media', 'id')
                    ->where('userId', $userId),
            ],

            'title' => [
                'required',
                'string',
                'max:200',
            ],

            'short_description' => [
                'nullable',
                'string',
                'max:500',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'project_url' => [
                'nullable',
                'url',
                'max:255',
            ],

            'github_url' => [
                'nullable',
                'url',
                'max:255',
            ],

            'client_name' => [
                'nullable',
                'string',
                'max:255',
            ],

            'project_date' => [
                'nullable',
                'date',
            ],

            'is_featured' => [
                'required',
                'boolean',
            ],

            'status' => [
                'required',
                Rule::in(['draft', 'published', 'archived']),
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            // Project Skills
            'skills' => [
                'nullable',
                'array',
            ],

            'skills.*' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('skills', 'id')
                    ->where('userId', $userId),
            ],

            // Project Images
            'images' => [
                'nullable',
                'array',
            ],

            'images.*.media_id' => [
                'required',
                'integer',
                'distinct',
                Rule::exists('media', 'id')
                    ->where('userId', $userId),
            ],

            'images.*.caption' => [
                'nullable',
                'string',
                'max:255',
            ],

            'images.*.sort_order' => [
                'nullable',
                'integer',
                'min:0',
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
            'title.required' => 'Project title is required.',

            'category_id.exists' => 'Selected category is invalid.',
            'thumbnail_id.exists' => 'Selected thumbnail is invalid.',

            'project_url.url' => 'Please enter a valid project URL.',
            'github_url.url' => 'Please enter a valid GitHub URL.',

            'status.in' => 'Please select a valid project status.',

            'skills.*.exists' => 'One of the selected skills is invalid.',
            'skills.*.distinct' => 'A skill cannot be selected more than once.',

            'images.*.media_id.required' => 'Please select a project image.',
            'images.*.media_id.exists' => 'One of the selected images is invalid.',
            'images.*.media_id.distinct' => 'An image cannot be selected more than once.',
            'images.*.caption.max' => 'Image caption cannot exceed 255 characters.',
        ];
    }

}
