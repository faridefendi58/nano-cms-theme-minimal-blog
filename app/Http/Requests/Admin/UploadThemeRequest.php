<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UploadThemeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, list<string>>
     */
    public function rules(): array
    {
        return [
            'theme_zip' => [
                'required',
                'file',
                'mimes:zip',
                'max:20480', // 20 MB
            ],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'theme_zip.required' => 'Please select a ZIP file to upload.',
            'theme_zip.mimes'    => 'The uploaded file must be a ZIP archive (.zip).',
            'theme_zip.max'      => 'The theme ZIP must not exceed 20 MB.',
        ];
    }
}
