<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteIdentityRequest extends FormRequest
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
            'site_logo'   => ['nullable', 'image', 'max:2048', 'mimes:jpg,jpeg,png,webp,svg'],
            'site_icon'   => ['nullable', 'file',  'max:512',  'mimes:ico,png,jpg,jpeg,webp'],
            'remove_logo' => ['nullable', 'boolean'],
            'remove_icon' => ['nullable', 'boolean'],
        ];
    }

    /** @return array<string, string> */
    public function messages(): array
    {
        return [
            'site_logo.image' => 'The logo must be an image file.',
            'site_logo.max'   => 'The logo may not be larger than 2 MB.',
            'site_icon.max'   => 'The favicon may not be larger than 512 KB.',
        ];
    }
}
