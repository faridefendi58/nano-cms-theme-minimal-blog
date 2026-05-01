<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->isAdmin();
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        /** @var \App\Models\User $target */
        $target = $this->route('user');

        return [
            'name'              => ['required', 'string', 'max:255'],
            'email'             => ['required', 'email', 'max:255', 'unique:users,email,' . $target->id],
            'password'          => ['nullable', 'string', 'min:8', 'confirmed'],
            'role'              => ['required', 'in:guest,member,author,admin'],
            'membership_status' => ['required', 'in:inactive,active'],
        ];
    }
}
