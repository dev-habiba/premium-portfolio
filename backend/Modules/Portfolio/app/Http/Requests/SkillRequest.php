<?php

namespace Modules\Portfolio\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class SkillRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:150'],

            'category' => ['nullable', 'string', 'max:100'],

            'icon' => ['nullable', 'string', 'max:255'],

            'proficiency' => [
                'nullable',
                'integer',
                'min:0',
                'max:100',
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'is_featured' => [
                'required',
                'boolean',
            ],

            'is_active' => [
                'required',
                'boolean',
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
            'name.required' => 'Skill name is required.',
            'proficiency.max' => 'Proficiency cannot exceed 100.',
            'proficiency.min' => 'Proficiency cannot be less than 0.',
        ];
    }
}
