<x-layouts.admin title="Products">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-bold text-gray-900">Products</h1>
        <a href="{{ route('admin.shop.products.create') }}" class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-medium rounded-lg transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
            New Product
        </a>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-green-700 text-sm">{{ session('success') }}</div>
    @endif

    {{-- Filters --}}
    <form method="GET" class="flex flex-wrap gap-3 mb-6">
        <input type="text" name="search" value="{{ $search }}" placeholder="Search…" class="flex-1 min-w-48 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm">
        <select name="category" class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm">
            <option value="">All categories</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" @selected($category == $cat->id)>{{ $cat->name }}</option>
            @endforeach
        </select>
        <select name="status" class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm">
            <option value="">All status</option>
            <option value="active"   @selected($status === 'active')>Active</option>
            <option value="inactive" @selected($status === 'inactive')>Inactive</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-900 text-white rounded-lg text-sm font-medium">Filter</button>
    </form>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wide">
                <tr>
                    <th class="px-4 py-3 text-left" colspan="2">Product</th>
                    <th class="px-4 py-3 text-left hidden md:table-cell">Category</th>
                    <th class="px-4 py-3 text-right">Price</th>
                    <th class="px-4 py-3 text-center">Stock</th>
                    <th class="px-4 py-3 text-center">Status</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($products as $product)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 w-12">
                            @if($product->cover_image)
                                <img src="{{ Storage::url($product->cover_image) }}" class="w-10 h-10 rounded-lg object-cover">
                            @else
                                <div class="w-10 h-10 rounded-lg bg-gray-100"></div>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <p class="font-medium text-gray-900">{{ $product->name }}</p>
                            @if($product->sku)
                                <p class="text-xs text-gray-400">SKU: {{ $product->sku }}</p>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-gray-500 hidden md:table-cell">{{ $product->category?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-right font-medium text-gray-900">
                            @if($product->isOnSale())
                                <span class="text-indigo-600">{{ config('shop.currency_symbol') }}{{ number_format((float)$product->sale_price, 2) }}</span>
                                <span class="text-xs line-through text-gray-400 ml-1">{{ config('shop.currency_symbol') }}{{ number_format($product->price, 2) }}</span>
                            @else
                                {{ config('shop.currency_symbol') }}{{ number_format($product->price, 2) }}
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            @if($product->stock === null)
                                <span class="text-xs text-gray-400">∞</span>
                            @elseif($product->stock === 0)
                                <span class="text-xs text-red-500 font-medium">0</span>
                            @else
                                <span class="text-xs text-gray-600">{{ $product->stock }}</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-center">
                            <form method="POST" action="{{ route('admin.shop.products.toggle', $product) }}">
                                @csrf @method('PATCH')
                                <button type="submit" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium cursor-pointer transition
                                    {{ $product->is_active ? 'bg-green-100 text-green-700 hover:bg-red-100 hover:text-red-600' : 'bg-gray-100 text-gray-500 hover:bg-green-100 hover:text-green-600' }}">
                                    {{ $product->is_active ? 'Active' : 'Inactive' }}
                                </button>
                            </form>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('admin.shop.products.edit', $product) }}" class="text-xs text-indigo-600 hover:underline">Edit</a>
                                <form method="POST" action="{{ route('admin.shop.products.destroy', $product) }}" onsubmit="return confirm('Delete this product?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-xs text-red-500 hover:text-red-700">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-12 text-center text-gray-400">No products found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $products->links() }}</div>
</x-layouts.admin>
