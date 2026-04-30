<?php

namespace Plugins\Analytics\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'enabled' => ['nullable', 'boolean'],
            'ga4_id'  => ['nullable', 'string', 'max:30', 'regex:/^(G-[A-Z0-9]+)?$/'],
            'gtm_id'  => ['nullable', 'string', 'max:20', 'regex:/^(GTM-[A-Z0-9]+)?$/'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'ga4_id.regex' => 'GA4 Measurement ID must be in the format G-XXXXXXXXXX.',
            'gtm_id.regex' => 'GTM Container ID must be in the format GTM-XXXXXXX.',
        ];
    }
}
