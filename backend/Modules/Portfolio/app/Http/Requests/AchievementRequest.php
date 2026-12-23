<?php

namespace Modules\Portfolio\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AchievementRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $userId = auth()->user()->userId;

        return [
            'title' => [
                'required',
                'string',
                'max:200',
            ],

            'issuer' => [
                'nullable',
                'string',
                'max:200',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'achievement_date' => [
                'nullable',
                'date',
            ],

            'credential_url' => [
                'nullable',
                'url',
                'max:255',
            ],

            'media_id' => [
                'nullable',
                'integer',
                Rule::exists('media', 'id')
                    ->where('userId', $userId),
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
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
            'title.required' => 'Achievement title is required.',
            'media_id.exists' => 'Selected media is invalid.',
            'credential_url.url' => 'Please enter a valid credential URL.',
        ];
    }
}
