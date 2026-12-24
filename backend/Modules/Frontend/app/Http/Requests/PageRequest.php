<?php

namespace Modules\Frontend\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PageRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $userId = auth()->user()->userId;
        $id = $this->route('page');

        return [
            'title' => ['required', 'string', 'max:200'],

            'slug' => [
                'nullable',
                'string',
                'max:220',
                Rule::unique('pages', 'slug')
                    ->where('userId', $userId)
                    ->ignore($id),
            ],

            'template' => ['nullable', 'string', 'max:100'],
            'content' => ['nullable', 'string'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string'],

            'status' => [
                'required',
                Rule::in(['draft', 'published', 'archived']),
            ],

            'sort_order' => ['nullable', 'integer', 'min:0'],
            'published_at' => ['nullable', 'date'],

            'page_sections' => ['nullable', 'array'],

            'page_sections.*.id' => ['nullable', 'integer'],

            'page_sections.*.section_key' => [
                'required',
                'string',
                'max:150',
                'distinct',
            ],

            'page_sections.*.title' => [
                'nullable',
                'string',
                'max:200',
            ],

            'page_sections.*.content' => [
                'nullable',
                'array',
            ],

            'page_sections.*.settings' => [
                'nullable',
                'array',
            ],

            'page_sections.*.is_active' => [
                'required',
                'boolean',
            ],

            'page_sections.*.sort_order' => [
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
            'title.required' => 'Page title is required.',
            'slug.unique' => 'This page slug already exists.',
            'page_sections.*.section_key.required' =>
                'Section key is required.',
            'page_sections.*.section_key.distinct' =>
                'Section keys must be unique.',
        ];
    }
}
