<?php

namespace Plugins\Shop\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Plugins\Shop\Models\ProductCategory;

class ProductCategoryController extends Controller
{
    public function index(): View
    {
        $categories = ProductCategory::withCount('products')->orderBy('name')->get();

        /** @phpstan-ignore argument.type */
        return view('shop::admin.categories.index', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:100'],
            'slug'        => ['required', 'string', 'max:100', 'unique:product_categories,slug'],
            'description' => ['nullable', 'string', 'max:500'],
        ]);

        ProductCategory::create($data);

        return back()->with('success', 'Category created.');
    }

    public function destroy(ProductCategory $category): RedirectResponse
    {
        if ($category->products()->exists()) {
            return back()->with('error', 'Cannot delete a category that has products. Re-assign or delete the products first.');
        }

        $category->delete();

        return back()->with('success', 'Category deleted.');
    }
}
