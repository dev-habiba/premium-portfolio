<?php

namespace Modules\Portfolio\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class ExperienceRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'company_name' => ['required', 'string', 'max:200'],
            'position' => ['required', 'string', 'max:200'],

            'employment_type' => [
                'nullable',
                'string',
                'max:50',
                Rule::in([
                    'Full-time',
                    'Part-time',
                    'Contract',
                    'Internship',
                    'Freelance',
                    'Remote',
                ]),
            ],

            'location' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => [
                'nullable',
                'date',
                'after_or_equal:start_date',
                'required_if:is_current,false',
            ],

            'is_current' => ['required', 'boolean'],
            'description' => ['nullable', 'string'],

            'sort_order' => ['nullable', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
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
            'company_name.required' => 'Company name is required.',
            'position.required' => 'Job position is required.',
            'end_date.after_or_equal' => 'End date must be after or equal to start date.',
            'end_date.required_if' => 'End date is required when this is not a current job.',
        ];
    }
}
