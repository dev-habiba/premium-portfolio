<?php

namespace Modules\Portfolio\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ServiceRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $userId = auth()->user()->userId;

        // Get route parameter for update
        $id = $this->route('service') ?? $this->route('id');

        return [
            'title' => [
                'required',
                'string',
                'max:200',
            ],

            'slug' => [
                'nullable',
                'string',
                'max:220',
                Rule::unique('services', 'slug')
                    ->where('userId', $userId)
                    ->ignore($id),
            ],

            'icon' => [
                'nullable',
                'string',
                'max:255',
            ],

            'image_id' => [
                'nullable',
                'integer',
                Rule::exists('media', 'id')
                    ->where('userId', $userId),
            ],

            'short_description' => [
                'nullable',
                'string',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'price' => [
                'nullable',
                'string',
                'max:255',
            ],

            'duration' => [
                'nullable',
                'string',
                'max:255',
            ],

            'is_featured' => [
                'required',
                'boolean',
            ],

            'is_active' => [
                'required',
                'boolean',
            ],

            'sort_order' => [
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
            'title.required' => 'Service title is required.',
            'slug.unique' => 'This service slug already exists.',
            'image_id.exists' => 'Selected image is invalid.',
        ];
    }
}
