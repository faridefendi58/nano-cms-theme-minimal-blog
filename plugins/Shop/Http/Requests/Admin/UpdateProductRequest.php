<?php

namespace Plugins\Shop\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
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
        $product   = $this->route('product');
        $productId = $product instanceof \Plugins\Shop\Models\Product ? $product->id : 0;

        return [
            'category_id'       => ['nullable', 'exists:product_categories,id'],
            'name'              => ['required', 'string', 'max:200'],
            'slug'              => ['required', 'string', 'max:200', Rule::unique('products', 'slug')->ignore($productId)],
            'description'       => ['required', 'string'],
            'short_description' => ['nullable', 'string', 'max:500'],
            'type'              => ['required', Rule::in(['physical', 'digital'])],
            'price'             => ['required', 'numeric', 'min:0'],
            'sale_price'        => ['nullable', 'numeric', 'min:0'],
            'sku'               => ['nullable', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($productId)],
            'stock'             => ['nullable', 'integer', 'min:0'],
            'weight'            => ['nullable', 'numeric', 'min:0'],
            'is_active'         => ['boolean'],
            'is_featured'       => ['boolean'],
            'cover_image'       => ['nullable', 'image', 'max:2048'],
            'digital_file'      => ['nullable', 'file', 'max:51200'],
            'seo_title'         => ['nullable', 'string', 'max:70'],
            'seo_description'   => ['nullable', 'string', 'max:300'],
            'images'            => ['nullable', 'array', 'max:10'],
            'images.*'          => ['image', 'max:2048'],
        ];
    }
}
