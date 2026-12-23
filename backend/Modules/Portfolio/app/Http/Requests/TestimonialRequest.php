<?php

namespace Modules\Portfolio\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class TestimonialRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $userId = auth()->user()->userId;

        $id = $this->route('testimonial') ?? $this->route('id');

        return [
            'client_name' => [
                'required',
                'string',
                'max:200',
            ],

            'client_position' => [
                'nullable',
                'string',
                'max:200',
            ],

            'company_name' => [
                'nullable',
                'string',
                'max:200',
            ],

            'client_image_id' => [
                'nullable',
                'integer',
                Rule::exists('media', 'id')
                    ->where('userId', $userId),
            ],

            'content' => [
                'required',
                'string',
            ],

            'rating' => [
                'nullable',
                'integer',
                'between:1,5',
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
            'client_name.required' => 'Client name is required.',
            'content.required' => 'Testimonial content is required.',
            'client_image_id.exists' => 'Selected client image is invalid.',
            'rating.between' => 'Rating must be between 1 and 5.',
        ];
    }
}
