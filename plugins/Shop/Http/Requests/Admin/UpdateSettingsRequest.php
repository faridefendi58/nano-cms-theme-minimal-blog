<?php

namespace Plugins\Shop\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'per_page'               => ['required', 'integer', 'min:1', 'max:100'],
            'currency'               => ['required', 'string', 'max:3'],
            'currency_symbol'        => ['required', 'string', 'max:5'],
            'guest_checkout'         => ['sometimes', 'boolean'],
            'free_shipping_threshold'=> ['nullable', 'numeric', 'min:0'],
            'shipping_rate'          => ['required', 'numeric', 'min:0'],
        ];
    }
}
