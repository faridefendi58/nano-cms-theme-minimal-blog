<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdateArticleRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        /** @var \App\Models\Article $article */
        $article = $this->route('article');

        return $this->user() !== null && $this->user()->can('update', $article);
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'        => ['required', 'string', 'max:255'],
            'content'      => ['required', 'string'],
            'excerpt'      => ['nullable', 'string', 'max:500'],
            'is_premium'   => ['required', 'boolean'],
            'status'       => ['required', 'in:draft,published'],
            'published_at' => ['nullable', 'date'],
            'category_id'  => ['nullable', 'integer', 'exists:categories,id'],
            'tags'              => ['nullable', 'array'],
            'tags.*'            => ['integer', 'exists:tags,id'],
            'cover_image'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_cover_image' => ['sometimes', 'boolean'],
            'seo_title'         => ['nullable', 'string', 'max:70'],
            'seo_description'   => ['nullable', 'string', 'max:160'],
        ];
    }
}
