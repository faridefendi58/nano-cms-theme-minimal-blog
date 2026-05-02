<?php

namespace Plugins\Shop\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Plugins\Shop\Http\Requests\Admin\StoreProductRequest;
use Plugins\Shop\Http\Requests\Admin\UpdateProductRequest;
use Plugins\Shop\Models\Product;
use Plugins\Shop\Models\ProductCategory;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search   = $request->query('search', '');
        $category = $request->query('category', '');
        $status   = $request->query('status', '');

        $products = Product::query()
            ->with('category')
            ->when(
                $search !== '',
                fn ($q) => $q->where('name', 'like', "%{$search}%")
                             ->orWhere('sku', 'like', "%{$search}%"),
            )
            ->when(
                $category !== '',
                fn ($q) => $q->where('category_id', $category),
            )
            ->when(
                $status === 'active',
                fn ($q) => $q->where('is_active', true),
            )
            ->when(
                $status === 'inactive',
                fn ($q) => $q->where('is_active', false),
            )
            ->latest()
            ->paginate(20)
            ->withQueryString();

        $categories = ProductCategory::orderBy('name')->get();

        /** @phpstan-ignore argument.type */
        return view('shop::admin.products.index', compact('products', 'categories', 'search', 'category', 'status'));
    }

    public function create(): View
    {
        $categories = ProductCategory::orderBy('name')->get();

        /** @phpstan-ignore argument.type */
        return view('shop::admin.products.create', compact('categories'));
    }

    public function store(StoreProductRequest $request): RedirectResponse
    {
        $data = $request->validated();

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $data['cover_image'] = $request->file('cover_image')?->store('shop/products', 'public');
        }

        // Handle digital file upload
        if ($request->hasFile('digital_file')) {
            $data['digital_file'] = $request->file('digital_file')?->store('shop/digital', 'local');
        }

        $data['is_active']   = (bool) ($data['is_active'] ?? false);
        $data['is_featured'] = (bool) ($data['is_featured'] ?? false);

        /** @var Product $product */
        $product = Product::create($data);

        // Handle gallery images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') ?? [] as $index => $image) {
                $path = $image->store('shop/products/gallery', 'public');
                $product->images()->create([
                    'path'       => $path,
                    'sort_order' => $index,
                ]);
            }
        }

        return redirect()
            ->route('admin.shop.products.index')
            ->with('success', "Product '{$product->name}' created successfully.");
    }

    public function edit(Product $product): View
    {
        $product->load('images');
        $categories = ProductCategory::orderBy('name')->get();

        /** @phpstan-ignore argument.type */
        return view('shop::admin.products.edit', compact('product', 'categories'));
    }

    public function update(UpdateProductRequest $request, Product $product): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('cover_image')) {
            // Delete old cover image
            if ($product->cover_image !== null) {
                Storage::disk('public')->delete($product->cover_image);
            }
            $data['cover_image'] = $request->file('cover_image')?->store('shop/products', 'public');
        }

        if ($request->hasFile('digital_file')) {
            if ($product->digital_file !== null) {
                Storage::disk('local')->delete($product->digital_file);
            }
            $data['digital_file'] = $request->file('digital_file')?->store('shop/digital', 'local');
        }

        $data['is_active']   = (bool) ($data['is_active'] ?? false);
        $data['is_featured'] = (bool) ($data['is_featured'] ?? false);

        $product->update($data);

        if ($request->hasFile('images')) {
            $existingCount = $product->images()->count();
            foreach ($request->file('images') ?? [] as $index => $image) {
                $path = $image->store('shop/products/gallery', 'public');
                $product->images()->create([
                    'path'       => $path,
                    'sort_order' => $existingCount + $index,
                ]);
            }
        }

        return redirect()
            ->route('admin.shop.products.index')
            ->with('success', "Product '{$product->name}' updated.");
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->cover_image !== null) {
            Storage::disk('public')->delete($product->cover_image);
        }

        foreach ($product->images as $image) {
            Storage::disk('public')->delete($image->path);
        }

        $product->delete();

        return redirect()
            ->route('admin.shop.products.index')
            ->with('success', 'Product deleted.');
    }

    public function toggle(Product $product): RedirectResponse
    {
        $product->update(['is_active' => ! $product->is_active]);

        $state = $product->is_active ? 'activated' : 'deactivated';

        return back()->with('success', "Product {$state}.");
    }
}
