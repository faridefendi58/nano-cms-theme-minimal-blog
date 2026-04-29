<?php

namespace Plugins\Blog\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Plugins\Blog\Models\Article;

class StoreArticleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null && $this->user()->can('create', Article::class);
    }

    /**
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'title'           => ['required', 'string', 'max:255'],
            'content'         => ['required', 'string'],
            'excerpt'         => ['nullable', 'string', 'max:500'],
            'is_premium'      => ['required', 'boolean'],
            'status'          => ['required', 'in:draft,published'],
            'published_at'    => ['nullable', 'date'],
            'category_id'     => ['nullable', 'integer', 'exists:categories,id'],
            'tags'            => ['nullable', 'array'],
            'tags.*'          => ['integer', 'exists:tags,id'],
            'cover_image'     => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'seo_title'       => ['nullable', 'string', 'max:70'],
            'seo_description' => ['nullable', 'string', 'max:160'],
        ];
    }
}
