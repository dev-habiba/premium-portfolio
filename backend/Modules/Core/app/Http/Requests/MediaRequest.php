<?php

namespace Modules\Core\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MediaRequest extends FormRequest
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
                'exists:media_categories,id',
            ],

            'file' => [
                $this->isMethod('POST') ? 'required' : 'nullable',
                'file',
                'max:20480',
            ],

            'alt_text' => [
                'nullable',
                'string',
                'max:255',
            ],

            'caption' => [
                'nullable',
                'string',
            ],

            'is_public' => [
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
            'category_id.exists' => 'Selected media category does not exist.',
            'file.required' => 'Please select a file to upload.',
            'file.file' => 'Uploaded file is invalid.',
            'file.max' => 'File size must not exceed 20 MB.',
            'is_public.required' => 'Please select media visibility.',
        ];
    }
    
}
