<?php

namespace Modules\Core\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MenuRequest extends FormRequest
{
    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $userId = $this->user()->userId;

        return [
            'title' => [
                'required',
                'string',
                'max:150',
            ],

            'icon' => [
                'nullable',
                'string',
                'max:150',
            ],

            'url' => [
                'nullable',
                'string',
                'max:500',
            ],

            'route' => [
                'nullable',
                'string',
                'max:150',
            ],

            'params' => [
                'nullable',
                'array',
            ],

            'parent_id' => [
                'nullable',
                'integer',
                Rule::exists('menus', 'id')
                    ->where('userId', $userId)
                    ->whereNull('parent_id')
                    ->where('id', '!=', $this->route('id')),
            ],

            'sort_order' => [
                'nullable',
                'integer',
                'min:0',
            ],

            'permission' => [
                'nullable',
                'string',
                'max:150',
            ],

            'roles' => [
                'nullable',
                'array',
            ],

            'roles.*' => [
                'string',
                'max:100',
            ],

            'is_active' => [
                'boolean',
            ],

            'is_hidden' => [
                'boolean',
            ],

            'module' => [
                'nullable',
                'string',
                'max:100',
            ],

            'target' => [
                'required',
                Rule::in(['_self', '_blank']),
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
            'title.required' => 'Menu title is required.',
            'parent_id.exists' => 'Selected parent menu is invalid.',
            'target.in' => 'Invalid link target selected.',
        ];
    }
}
