<?php

namespace App\Http\Requests\Admin;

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
            'site_name'        => ['required', 'string', 'max:100'],
            'site_description' => ['nullable', 'string', 'max:255'],
            'admin_email'      => ['required', 'email', 'max:255'],
            'contact_email'    => ['nullable', 'email', 'max:255'],
            'items_per_page'   => ['required', 'integer', 'min:1', 'max:200'],
            'footer_text'      => ['nullable', 'string', 'max:255'],
            'active_theme'     => ['required', 'string', 'max:100'],
        ];
    }
}
