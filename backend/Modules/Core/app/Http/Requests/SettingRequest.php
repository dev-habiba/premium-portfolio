<?php

namespace Modules\Core\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettingRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $userId = $this->user()->userId;

        // Get ID from route parameters.
        $routeParameters = $this->route()->parameters();

        $id = $routeParameters['id']
            ?? (array_values($routeParameters)[0] ?? null);

        return [
            'group_name' => [
                'required',
                'string',
                'max:100',
            ],

            'setting_key' => [
                'required',
                'string',
                'max:150',
                Rule::unique('settings', 'setting_key')
                    ->where('userId', $userId)
                    ->where('group_name', $this->input('group_name'))
                    ->ignore($id),
            ],

            'setting_value' => [
                'nullable',
            ],

            'image' => [
                Rule::requiredIf(
                    fn () => $this->isMethod('POST')
                        && $this->input('type') === 'image'
                ),
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp,svg',
                'max:5120',
            ],

            'type' => [
                'required',
                'string',
                'in:string,text,number,boolean,json,array,email,url,image',
            ],

            'label' => [
                'nullable',
                'string',
                'max:150',
            ],

            'description' => [
                'nullable',
                'string',
            ],

            'is_public' => [
                'sometimes',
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

    /**
     * Custom validation messages.
     */
    public function messages(): array
    {
        return [
            'group_name.required' => 'Group name is required.',
            'setting_key.required' => 'Setting key is required.',
            'setting_key.unique' => 'This setting key already exists in this group.',
            'type.required' => 'Setting type is required.',
            'type.in' => 'Invalid setting type selected.',
            'image.required' => 'Please upload an image.',
            'image.image' => 'The uploaded file must be an image.',
            'image.mimes' => 'Only JPG, JPEG, PNG, WEBP and SVG images are allowed.',
            'image.max' => 'Image size cannot exceed 5MB.',
        ];
    }
}
