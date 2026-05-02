<?php

namespace Plugins\Shop\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Plugins\Shop\Models\Product;
use Plugins\Shop\Models\ProductCategory;

class ShopController extends Controller
{
    public function index(Request $request): View
    {
        $query = Product::query()
            ->with('category')
            ->active()
            ->orderByDesc('is_featured')
            ->orderBy('name');

        if ($request->filled('category')) {
            $query->whereHas(
                'category',
                fn ($q) => $q->where('slug', $request->query('category')),
            );
        }

        if ($request->filled('search')) {
            $search = $request->query('search', '');
            $query->where(fn ($q) => $q
                ->where('name', 'like', "%{$search}%")
                ->orWhere('short_description', 'like', "%{$search}%"));
        }

        if ($request->query('sort') === 'price_asc') {
            $query->reorder()->orderByRaw('COALESCE(sale_price, price) ASC');
        } elseif ($request->query('sort') === 'price_desc') {
            $query->reorder()->orderByRaw('COALESCE(sale_price, price) DESC');
        }

        $products   = $query->paginate((int) config('shop.per_page', 12))->withQueryString();
        $categories = ProductCategory::orderBy('name')->get();

        return view('shop::index', compact('products', 'categories'));
    }

    public function show(Request $request, Product $product): View
    {
        // Inactive products are invisible to the public storefront.
        // Return 404 rather than 403 to avoid revealing the product exists.
        if (! $product->is_active && (! $request->user() || ! $request->user()->isAdmin())) {
            abort(404);
        }

        $product->load('images', 'category');

        $related = Product::active()
            ->where('id', '!=', $product->id)
            ->when(
                $product->category_id !== null,
                fn ($q) => $q->where('category_id', $product->category_id),
            )
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('shop::show', compact('product', 'related'));
    }
}
