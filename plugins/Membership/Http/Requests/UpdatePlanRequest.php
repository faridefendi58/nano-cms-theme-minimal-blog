<?php

namespace Plugins\Membership\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePlanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name'                 => ['required', 'string', 'max:100'],
            'slug'                 => [
                'required',
                'string',
                'max:100',
                Rule::unique('plans', 'slug')->ignore($this->route('plan')),
            ],
            'description'          => ['nullable', 'string', 'max:1000'],
            'price'                => ['required', 'numeric', 'min:0', 'max:9999.99'],
            'duration_days'        => ['required', 'integer', 'min:1', 'max:3650'],
            'is_active'            => ['required', 'boolean'],
            'sort_order'           => ['required', 'integer', 'min:0', 'max:9999'],
            'features'             => ['nullable', 'array'],
            'payment_instructions' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
