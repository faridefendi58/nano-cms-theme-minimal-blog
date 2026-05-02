<x-app-layout>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        {{-- Header --}}
        <div class="flex items-center justify-between mb-8">
            <h1 class="text-3xl font-bold text-gray-900 dark:text-white">Shop</h1>
            <a href="{{ route('cart.index') }}" class="relative inline-flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-300 hover:text-indigo-600">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <span>Cart</span>
                @if(app(\Plugins\Shop\Services\CartService::class)->count() > 0)
                    <span class="absolute -top-2 -right-2 inline-flex items-center justify-center w-5 h-5 rounded-full bg-indigo-600 text-white text-xs">
                        {{ app(\Plugins\Shop\Services\CartService::class)->count() }}
                    </span>
                @endif
            </a>
        </div>

        {{-- Filters --}}
        <form method="GET" action="{{ route('shop.index') }}" class="flex flex-wrap gap-3 mb-8">
            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search products…"
                class="flex-1 min-w-48 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm"
            >
            <select name="category" class="rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm">
                <option value="">All categories</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->id }}" @selected(request('category') == $cat->id)>{{ $cat->name }}</option>
                @endforeach
            </select>
            <select name="sort" class="rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 px-3 py-2 text-sm shadow-sm">
                <option value="">Sort: Latest</option>
                <option value="price_asc"  @selected(request('sort') === 'price_asc')>Price: Low → High</option>
                <option value="price_desc" @selected(request('sort') === 'price_desc')>Price: High → Low</option>
                <option value="name_asc"   @selected(request('sort') === 'name_asc')>Name: A → Z</option>
            </select>
            <button type="submit" class="px-4 py-2 rounded-lg bg-indigo-600 text-white text-sm font-medium hover:bg-indigo-700">Filter</button>
            @if(request()->hasAny(['search', 'category', 'sort']))
                <a href="{{ route('shop.index') }}" class="px-4 py-2 rounded-lg border border-gray-300 dark:border-gray-600 text-sm text-gray-600 dark:text-gray-400 hover:bg-gray-50 dark:hover:bg-gray-700">Clear</a>
            @endif
        </form>

        @if($products->isEmpty())
            <p class="text-center text-gray-500 dark:text-gray-400 py-20">No products found.</p>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @foreach($products as $product)
                    <a href="{{ route('shop.show', $product->slug) }}" class="group flex flex-col bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden border border-gray-200 dark:border-gray-700 hover:shadow-md transition-shadow">
                        @if($product->cover_image)
                            <img src="{{ Storage::url($product->cover_image) }}" alt="{{ $product->name }}" class="h-48 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                        @else
                            <div class="h-48 bg-gray-100 dark:bg-gray-700 flex items-center justify-center">
                                <svg class="w-12 h-12 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                        <div class="p-4 flex flex-col flex-1">
                            @if($product->category)
                                <span class="text-xs text-indigo-600 dark:text-indigo-400 font-medium uppercase tracking-wide">{{ $product->category->name }}</span>
                            @endif
                            <h2 class="mt-1 text-sm font-semibold text-gray-900 dark:text-white line-clamp-2 flex-1">{{ $product->name }}</h2>
                            <div class="mt-3 flex items-center justify-between">
                                <div>
                                    @if($product->isOnSale())
                                        <span class="text-lg font-bold text-indigo-600">{{ config('shop.currency_symbol') }}{{ number_format((float)$product->sale_price, 2) }}</span>
                                        <span class="ml-1 text-sm line-through text-gray-400">{{ config('shop.currency_symbol') }}{{ number_format($product->price, 2) }}</span>
                                    @else
                                        <span class="text-lg font-bold text-gray-900 dark:text-white">{{ config('shop.currency_symbol') }}{{ number_format($product->price, 2) }}</span>
                                    @endif
                                </div>
                                @if(! $product->isInStock())
                                    <span class="text-xs font-medium text-red-500 bg-red-50 dark:bg-red-900/20 px-2 py-0.5 rounded-full">Out of stock</span>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
