<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateMenuRequest extends FormRequest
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
            'items'                => ['nullable', 'array', 'max:50'],
            'items.*.label'        => ['required', 'string', 'max:60'],
            'items.*.url'          => ['required', 'string', 'max:500'],
            'items.*.open_new_tab' => ['nullable', 'boolean'],
        ];
    }
}
