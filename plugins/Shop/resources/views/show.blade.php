<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <nav class="text-sm mb-6 text-gray-500 dark:text-gray-400">
            <a href="{{ route('shop.index') }}" class="hover:text-indigo-600">Shop</a>
            @if($product->category)
                <span class="mx-2">/</span>
                <a href="{{ route('shop.index', ['category' => $product->category_id]) }}" class="hover:text-indigo-600">{{ $product->category->name }}</a>
            @endif
            <span class="mx-2">/</span>
            <span class="text-gray-900 dark:text-white">{{ $product->name }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">

            {{-- Gallery --}}
            <div x-data="{ active: '{{ $product->cover_image ? Storage::url($product->cover_image) : '' }}' }">
                <div class="aspect-square rounded-xl overflow-hidden bg-gray-100 dark:bg-gray-800 mb-3">
                    @if($product->cover_image)
                        <img :src="active" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                        <div class="w-full h-full flex items-center justify-center">
                            <svg class="w-20 h-20 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                    @endif
                </div>
                @if($product->images->isNotEmpty())
                    <div class="flex gap-2 flex-wrap">
                        @if($product->cover_image)
                            <button @click="active = '{{ Storage::url($product->cover_image) }}'" class="w-16 h-16 rounded-lg overflow-hidden border-2 border-transparent focus:outline-none" :class="{ 'border-indigo-500': active === '{{ Storage::url($product->cover_image) }}' }">
                                <img src="{{ Storage::url($product->cover_image) }}" alt="" class="w-full h-full object-cover">
                            </button>
                        @endif
                        @foreach($product->images as $img)
                            <button @click="active = '{{ Storage::url($img->path) }}'" class="w-16 h-16 rounded-lg overflow-hidden border-2 border-transparent focus:outline-none" :class="{ 'border-indigo-500': active === '{{ Storage::url($img->path) }}' }">
                                <img src="{{ Storage::url($img->path) }}" alt="" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Product info --}}
            <div>
                @if($product->category)
                    <span class="text-xs font-medium uppercase tracking-wide text-indigo-600 dark:text-indigo-400">{{ $product->category->name }}</span>
                @endif
                <h1 class="mt-1 text-3xl font-bold text-gray-900 dark:text-white">{{ $product->name }}</h1>

                <div class="mt-4 flex items-baseline gap-3">
                    @if($product->isOnSale())
                        <span class="text-3xl font-extrabold text-indigo-600">{{ config('shop.currency_symbol') }}{{ number_format((float)$product->sale_price, 2) }}</span>
                        <span class="text-xl line-through text-gray-400">{{ config('shop.currency_symbol') }}{{ number_format($product->price, 2) }}</span>
                    @else
                        <span class="text-3xl font-extrabold text-gray-900 dark:text-white">{{ config('shop.currency_symbol') }}{{ number_format($product->price, 2) }}</span>
                    @endif
                </div>

                @if($product->short_description)
                    <p class="mt-4 text-gray-600 dark:text-gray-400">{{ $product->short_description }}</p>
                @endif

                <div class="mt-3 flex items-center gap-2 text-sm">
                    @if($product->isInStock())
                        <span class="inline-flex items-center gap-1 text-green-600">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                            In stock{{ $product->stock !== null ? " ({$product->stock} available)" : '' }}
                        </span>
                    @else
                        <span class="text-red-500 font-medium">Out of stock</span>
                    @endif
                </div>

                @if($product->isInStock())
                    <form method="POST" action="{{ route('cart.add', $product->id) }}" class="mt-6 flex items-center gap-3">
                        @csrf
                        <div class="flex items-center border border-gray-300 dark:border-gray-600 rounded-lg overflow-hidden">
                            <label for="quantity" class="sr-only">Quantity</label>
                            <input type="number" id="quantity" name="quantity" value="1" min="1" {{ $product->stock !== null ? 'max='.$product->stock : '' }}
                                class="w-16 text-center py-2 bg-white dark:bg-gray-800 border-0 focus:ring-0 text-sm">
                        </div>
                        <button type="submit" class="flex-1 px-6 py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg transition">
                            Add to Cart
                        </button>
                    </form>
                @endif

                @if($product->sku)
                    <p class="mt-4 text-xs text-gray-400">SKU: {{ $product->sku }}</p>
                @endif
            </div>
        </div>

        {{-- Description --}}
        @if($product->description)
            <div class="mt-12 prose dark:prose-invert max-w-none">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4">Description</h2>
                {!! nl2br(e($product->description)) !!}
            </div>
        @endif

        {{-- Related products --}}
        @if($related->isNotEmpty())
            <div class="mt-16">
                <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-6">You might also like</h2>
                <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach($related as $rel)
                        <a href="{{ route('shop.show', $rel->slug) }}" class="group flex flex-col bg-white dark:bg-gray-800 rounded-xl shadow-sm overflow-hidden border border-gray-200 dark:border-gray-700 hover:shadow-md transition">
                            @if($rel->cover_image)
                                <img src="{{ Storage::url($rel->cover_image) }}" alt="{{ $rel->name }}" class="h-36 w-full object-cover group-hover:scale-105 transition-transform duration-300">
                            @else
                                <div class="h-36 bg-gray-100 dark:bg-gray-700"></div>
                            @endif
                            <div class="p-3 flex-1">
                                <h3 class="text-sm font-medium text-gray-900 dark:text-white line-clamp-2">{{ $rel->name }}</h3>
                                <p class="mt-1 text-sm font-semibold text-indigo-600">{{ config('shop.currency_symbol') }}{{ number_format($rel->effectivePrice(), 2) }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
