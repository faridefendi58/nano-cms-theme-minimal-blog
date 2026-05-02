{{-- MODERN SHOP — HOMEPAGE --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    <meta name="description" content="Discover quality products with fast shipping and hassle-free returns.">
    <script>(function(){var s=localStorage.getItem('theme');var d=s?s==='dark':window.matchMedia('(prefers-color-scheme: dark)').matches;if(d)document.documentElement.classList.add('dark');})()</script>
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800,900&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800,900&display=swap" rel="stylesheet"></noscript>
    @themeVite(['themes/ModernShop/assets/css/app.css', 'themes/ModernShop/assets/js/app.js'])
    <x-analytics-head />
</head>
<body class="font-sans antialiased bg-gray-50 text-slate-900 dark:bg-gray-950 dark:text-slate-100 overflow-x-hidden" x-data>
<x-analytics-body />

@include('layouts.navigation')

@php
    use Plugins\Shop\Models\Product;
    use Plugins\Shop\Models\ProductCategory;
    use Plugins\Shop\Services\CartService;
    $featured   = Product::active()->featured()->with('category')->inRandomOrder()->limit(8)->get();
    $latest     = Product::active()->with('category')->latest()->limit(4)->get();
    $categories = ProductCategory::withCount(['products' => fn ($q) => $q->where('is_active', true)])->having('products_count', '>', 0)->orderBy('name')->limit(6)->get();
    $sym        = config('shop.currency_symbol', '$');
@endphp

{{-- ================================================================
     § 1  HERO
     ================================================================ --}}
<section class="relative min-h-screen flex items-center pt-16 overflow-hidden">

    {{-- Background layers --}}
    <div class="absolute inset-0 bg-gradient-to-br from-gray-50 via-white to-violet-50/40 dark:from-gray-950 dark:via-gray-950 dark:to-violet-950/20"></div>
    <div class="absolute inset-0 bg-grid-light dark:bg-grid-dark pointer-events-none opacity-60"></div>
    <div class="absolute top-1/4 -right-64 w-[800px] h-[800px] bg-violet-400/10 dark:bg-violet-500/8 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 -left-64 w-[600px] h-[600px] bg-fuchsia-400/8 dark:bg-fuchsia-500/6 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-20 lg:py-32">
        <div class="grid lg:grid-cols-12 gap-12 lg:gap-8 items-center">

            {{-- Copy --}}
            <div class="lg:col-span-6">
                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-violet-200 dark:border-violet-500/30 bg-violet-50 dark:bg-violet-500/10 text-violet-700 dark:text-violet-300 text-xs font-bold tracking-widest uppercase mb-7">
                    <span class="w-1.5 h-1.5 rounded-full bg-violet-500 animate-pulse"></span>
                    New arrivals just landed
                </div>

                <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold leading-[1.06] tracking-tight mb-6">
                    Shop what<br>
                    <span class="gradient-text">you love.</span>
                </h1>

                <p class="text-lg text-slate-500 dark:text-slate-400 leading-relaxed max-w-lg mb-10">
                    Curated products, transparent pricing, and a checkout experience that just works. Free shipping on orders above {{ $sym }}{{ number_format((float) config('shop.free_shipping_threshold', 50), 0) }}.
                </p>

                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('shop.index') }}" class="btn-primary-lg">
                        Browse products
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    @if ($categories->isNotEmpty())
                        <a href="{{ route('shop.index', ['category' => $categories->first()->slug]) }}" class="btn-ghost text-base px-7 py-3.5 rounded-2xl">
                            {{ $categories->first()->name }}
                        </a>
                    @endif
                </div>

                {{-- Social proof --}}
                <div class="flex flex-wrap items-center gap-6 mt-12 pt-8 border-t border-gray-200 dark:border-white/5">
                    <div class="text-center">
                        <p class="text-2xl font-extrabold text-slate-900 dark:text-white">{{ number_format(Product::active()->count()) }}+</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Products</p>
                    </div>
                    <div class="w-px h-8 bg-gray-200 dark:bg-white/10"></div>
                    <div class="text-center">
                        <p class="text-2xl font-extrabold text-slate-900 dark:text-white">Free</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Shipping {{ $sym }}{{ number_format((float) config('shop.free_shipping_threshold', 50), 0) }}+</p>
                    </div>
                    <div class="w-px h-8 bg-gray-200 dark:bg-white/10"></div>
                    <div class="text-center">
                        <p class="text-2xl font-extrabold text-slate-900 dark:text-white">30-day</p>
                        <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">Returns</p>
                    </div>
                </div>
            </div>

            {{-- Hero product grid (3 random featured) --}}
            @if ($featured->count() >= 3)
            <div class="lg:col-span-6 grid grid-cols-2 gap-3 lg:gap-4">
                {{-- Large card --}}
                <a href="{{ route('shop.show', $featured[0]->slug) }}"
                   class="product-card col-span-2 sm:col-span-1 row-span-2 group">
                    @if ($featured[0]->cover_image)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($featured[0]->cover_image) }}"
                             alt="{{ $featured[0]->name }}"
                             class="w-full h-60 object-cover group-hover:scale-103 transition-transform duration-500">
                    @else
                        <div class="w-full h-60 bg-gradient-to-br from-violet-100 to-fuchsia-100 dark:from-violet-900/30 dark:to-fuchsia-900/30 flex items-center justify-center">
                            <svg class="w-16 h-16 text-violet-300 dark:text-violet-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    @endif
                    <div class="p-4">
                        @if ($featured[0]->category)
                            <span class="badge-violet">{{ $featured[0]->category->name }}</span>
                        @endif
                        <h3 class="mt-2 font-semibold text-slate-900 dark:text-white line-clamp-2">{{ $featured[0]->name }}</h3>
                        <p class="mt-1 font-bold text-violet-600 dark:text-violet-400">{{ $sym }}{{ number_format($featured[0]->effectivePrice(), 2) }}</p>
                    </div>
                </a>
                {{-- Two small cards --}}
                @foreach ([$featured[1], $featured[2]] as $fp)
                <a href="{{ route('shop.show', $fp->slug) }}" class="product-card group">
                    @if ($fp->cover_image)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($fp->cover_image) }}"
                             alt="{{ $fp->name }}"
                             class="w-full h-32 object-cover group-hover:scale-103 transition-transform duration-500">
                    @else
                        <div class="w-full h-32 bg-gradient-to-br from-violet-50 to-fuchsia-50 dark:from-violet-900/20 dark:to-fuchsia-900/20 flex items-center justify-center">
                            <svg class="w-10 h-10 text-violet-200 dark:text-violet-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    @endif
                    <div class="p-3">
                        <h3 class="font-semibold text-sm text-slate-900 dark:text-white line-clamp-1">{{ $fp->name }}</h3>
                        <p class="mt-0.5 text-sm font-bold text-violet-600 dark:text-violet-400">{{ $sym }}{{ number_format($fp->effectivePrice(), 2) }}</p>
                    </div>
                </a>
                @endforeach
            </div>
            @endif

        </div>
    </div>
</section>


{{-- ================================================================
     § 2  VALUE PROPOSITIONS
     ================================================================ --}}
<section class="bg-white dark:bg-gray-900 border-y border-gray-100 dark:border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-6 lg:gap-8">
            @foreach ([
                ['icon' => 'M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4', 'title' => 'Free Shipping', 'body' => 'On orders over ' . $sym . number_format((float) config('shop.free_shipping_threshold', 50), 0)],
                ['icon' => 'M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15', 'title' => '30-Day Returns', 'body' => 'No questions asked'],
                ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'title' => 'Secure Checkout', 'body' => 'SSL-encrypted payments'],
                ['icon' => 'M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z', 'title' => '24/7 Support', 'body' => 'Here whenever you need us'],
            ] as $prop)
            <div class="flex items-start gap-4">
                <div class="shrink-0 flex items-center justify-center w-10 h-10 rounded-xl bg-violet-100 dark:bg-violet-500/10 text-violet-600 dark:text-violet-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="{{ $prop['icon'] }}"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-slate-900 dark:text-white text-sm">{{ $prop['title'] }}</p>
                    <p class="text-xs text-slate-500 dark:text-slate-400 mt-0.5">{{ $prop['body'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>


{{-- ================================================================
     § 3  CATEGORIES
     ================================================================ --}}
@if ($categories->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="flex items-end justify-between mb-10">
        <div>
            <p class="section-label mb-2">
                <span class="w-6 h-px bg-violet-500 inline-block rounded-full"></span>
                Collections
            </p>
            <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Shop by category</h2>
        </div>
        <a href="{{ route('shop.index') }}" class="hidden sm:inline-flex items-center gap-1.5 text-sm font-semibold text-violet-600 dark:text-violet-400 hover:text-violet-700 dark:hover:text-violet-300 transition-colors">
            View all
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        </a>
    </div>

    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 lg:gap-4">
        @foreach ($categories as $cat)
        <a href="{{ route('shop.index', ['category' => $cat->slug]) }}"
           class="group flex flex-col items-center gap-3 p-4 rounded-2xl border border-gray-100 dark:border-white/5 bg-white dark:bg-gray-900 hover:border-violet-200 dark:hover:border-violet-500/30 hover:shadow-md hover:shadow-violet-500/8 transition-all duration-200 text-center">
            <span class="flex items-center justify-center w-12 h-12 rounded-xl bg-violet-50 dark:bg-violet-500/10 text-violet-500 dark:text-violet-400 group-hover:bg-violet-100 dark:group-hover:bg-violet-500/20 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
            </span>
            <span class="text-sm font-semibold text-slate-700 dark:text-slate-200 group-hover:text-violet-600 dark:group-hover:text-violet-400 transition-colors">{{ $cat->name }}</span>
            <span class="text-xs text-slate-400 dark:text-slate-500">{{ $cat->products_count }} items</span>
        </a>
        @endforeach
    </div>
</section>
@endif


{{-- ================================================================
     § 4  FEATURED PRODUCTS
     ================================================================ --}}
@if ($featured->isNotEmpty())
<section class="bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="flex items-end justify-between mb-10">
            <div>
                <p class="section-label mb-2">
                    <span class="w-6 h-px bg-violet-500 inline-block rounded-full"></span>
                    Featured
                </p>
                <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Hand-picked for you</h2>
            </div>
            <a href="{{ route('shop.index') }}" class="hidden sm:inline-flex items-center gap-1.5 text-sm font-semibold text-violet-600 dark:text-violet-400 hover:text-violet-700 dark:hover:text-violet-300 transition-colors">
                See all
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 lg:gap-6">
            @foreach ($featured as $product)
            <a href="{{ route('shop.show', $product->slug) }}" class="product-card">
                {{-- Image --}}
                <div class="relative overflow-hidden aspect-square">
                    @if ($product->cover_image)
                        <img src="{{ \Illuminate\Support\Facades\Storage::url($product->cover_image) }}"
                             alt="{{ $product->name }}"
                             class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                        <div class="w-full h-full bg-gradient-to-br from-violet-50 to-fuchsia-50 dark:from-violet-900/20 dark:to-fuchsia-900/20 flex items-center justify-center">
                            <svg class="w-12 h-12 text-violet-200 dark:text-violet-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        </div>
                    @endif
                    {{-- Badges --}}
                    <div class="absolute top-2.5 left-2.5 flex flex-col gap-1.5">
                        @if ($product->isOnSale())
                            <span class="badge-red">Sale</span>
                        @endif
                        @if (! $product->isInStock())
                            <span class="badge-amber">Sold out</span>
                        @endif
                    </div>
                </div>

                {{-- Info --}}
                <div class="p-4 flex flex-col flex-1">
                    @if ($product->category)
                        <span class="text-[11px] font-bold uppercase tracking-widest text-violet-500 dark:text-violet-400">{{ $product->category->name }}</span>
                    @endif
                    <h3 class="mt-1 text-sm font-semibold text-slate-900 dark:text-white line-clamp-2 flex-1 leading-snug">{{ $product->name }}</h3>
                    <div class="mt-3 flex items-center justify-between gap-2">
                        <div class="flex items-baseline gap-1.5">
                            <span class="font-bold text-slate-900 dark:text-white">{{ $sym }}{{ number_format($product->effectivePrice(), 2) }}</span>
                            @if ($product->isOnSale())
                                <span class="text-xs line-through text-slate-400">{{ $sym }}{{ number_format((float) $product->price, 2) }}</span>
                            @endif
                        </div>
                        {{-- Quick-add arrow button --}}
                        @if ($product->isInStock())
                        <span class="flex items-center justify-center w-7 h-7 rounded-lg bg-violet-600 text-white opacity-0 group-hover:opacity-100 transition-opacity shrink-0">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        </span>
                        @endif
                    </div>
                </div>
            </a>
            @endforeach
        </div>

        <div class="mt-10 text-center">
            <a href="{{ route('shop.index') }}" class="btn-primary-lg">
                Browse all products
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>
@endif


{{-- ================================================================
     § 5  LATEST ARRIVALS
     ================================================================ --}}
@if ($latest->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="flex items-end justify-between mb-10">
        <div>
            <p class="section-label mb-2">
                <span class="w-6 h-px bg-violet-500 inline-block rounded-full"></span>
                New in
            </p>
            <h2 class="text-3xl font-extrabold text-slate-900 dark:text-white tracking-tight">Just arrived</h2>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 lg:gap-6">
        @foreach ($latest as $product)
        <a href="{{ route('shop.show', $product->slug) }}"
           class="group flex items-center gap-4 p-4 rounded-2xl border border-gray-100 dark:border-white/5 bg-white dark:bg-gray-900 hover:border-violet-200 dark:hover:border-violet-500/30 hover:shadow-md hover:shadow-violet-500/8 transition-all duration-200">
            {{-- Thumbnail --}}
            <div class="shrink-0 w-16 h-16 rounded-xl overflow-hidden">
                @if ($product->cover_image)
                    <img src="{{ \Illuminate\Support\Facades\Storage::url($product->cover_image) }}"
                         alt="{{ $product->name }}"
                         class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                @else
                    <div class="w-full h-full bg-violet-50 dark:bg-violet-900/20 flex items-center justify-center">
                        <svg class="w-7 h-7 text-violet-200 dark:text-violet-800" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                    </div>
                @endif
            </div>
            {{-- Info --}}
            <div class="flex-1 min-w-0">
                <p class="text-sm font-semibold text-slate-900 dark:text-white line-clamp-1 group-hover:text-violet-600 dark:group-hover:text-violet-400 transition-colors">{{ $product->name }}</p>
                @if ($product->category)
                    <p class="text-xs text-slate-400 dark:text-slate-500 mt-0.5">{{ $product->category->name }}</p>
                @endif
                <p class="mt-1.5 font-bold text-sm text-slate-900 dark:text-white">{{ $sym }}{{ number_format($product->effectivePrice(), 2) }}</p>
            </div>
        </a>
        @endforeach
    </div>
</section>
@endif


{{-- ================================================================
     § 6  CTA BANNER
     ================================================================ --}}
<section class="bg-white dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-violet-600 to-fuchsia-600 px-8 py-14 lg:px-16 text-center">
            {{-- Decoration --}}
            <div class="absolute top-0 left-0 w-64 h-64 bg-white/5 rounded-full -translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>
            <div class="absolute bottom-0 right-0 w-80 h-80 bg-white/5 rounded-full translate-x-1/2 translate-y-1/2 pointer-events-none"></div>

            <p class="relative section-label text-violet-200 mb-4 justify-center">Limited time</p>
            <h2 class="relative text-3xl sm:text-4xl font-extrabold text-white mb-4 tracking-tight">
                Free shipping on your first order
            </h2>
            <p class="relative text-lg text-violet-200 mb-8 max-w-xl mx-auto">
                Sign up today and get free shipping on your first purchase, no minimum order required.
            </p>
            <div class="relative flex flex-wrap items-center justify-center gap-3">
                @guest
                    <a href="{{ route('register') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-2xl bg-white text-violet-700 font-bold text-base hover:bg-violet-50 shadow-lg shadow-black/10 transition-colors">
                        Create free account
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                @else
                    <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-2xl bg-white text-violet-700 font-bold text-base hover:bg-violet-50 shadow-lg shadow-black/10 transition-colors">
                        Shop now
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                @endguest
                <a href="{{ route('shop.index') }}" class="inline-flex items-center gap-2 px-7 py-3.5 rounded-2xl border-2 border-white/30 text-white font-semibold text-base hover:bg-white/10 transition-colors">
                    Browse products
                </a>
            </div>
        </div>
    </div>
</section>


{{-- ================================================================
     § 7  FOOTER
     ================================================================ --}}
<footer class="bg-gray-50 dark:bg-gray-950 border-t border-gray-100 dark:border-white/5">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">
            <div class="lg:col-span-2">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 mb-4">
                    <span class="flex items-center justify-center w-9 h-9 rounded-xl bg-violet-600 shadow-lg shadow-violet-500/30">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </span>
                    <span class="font-bold text-lg text-slate-900 dark:text-white">{{ config('app.name') }}</span>
                </a>
                <p class="text-sm text-slate-500 dark:text-slate-400 max-w-xs leading-relaxed">
                    Quality products, fast shipping, and a hassle-free return policy — because you deserve the best.
                </p>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500 mb-4">Shop</p>
                <ul class="space-y-2.5">
                    <li><a href="{{ route('shop.index') }}" class="text-sm text-slate-600 dark:text-slate-400 hover:text-violet-600 dark:hover:text-violet-400 transition-colors">All Products</a></li>
                    <li><a href="{{ route('cart.index') }}" class="text-sm text-slate-600 dark:text-slate-400 hover:text-violet-600 dark:hover:text-violet-400 transition-colors">My Cart</a></li>
                    @auth
                    <li><a href="{{ route('orders.index') }}" class="text-sm text-slate-600 dark:text-slate-400 hover:text-violet-600 dark:hover:text-violet-400 transition-colors">My Orders</a></li>
                    @endauth
                </ul>
            </div>
            <div>
                <p class="text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500 mb-4">Info</p>
                <ul class="space-y-2.5">
                    @foreach (\App\Models\Page::whereIn('slug', ['about','shipping-policy','returns','privacy-policy'])->orderBy('title')->get() as $page)
                        <li><a href="{{ url('/pages/' . $page->slug) }}" class="text-sm text-slate-600 dark:text-slate-400 hover:text-violet-600 dark:hover:text-violet-400 transition-colors">{{ $page->title }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-8 border-t border-gray-200 dark:border-white/5">
            <p class="text-xs text-slate-400 dark:text-slate-600">
                &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
            </p>
            <button @click="$store.theme.toggle()"
                    class="flex items-center gap-2 text-xs text-slate-400 dark:text-slate-500 hover:text-violet-600 dark:hover:text-violet-400 transition-colors"
                    :aria-label="$store.theme.dark ? 'Switch to light mode' : 'Switch to dark mode'">
                <svg x-show="$store.theme.dark" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                <svg x-show="!$store.theme.dark" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                <span x-text="$store.theme.dark ? 'Light mode' : 'Dark mode'"></span>
            </button>
        </div>
    </div>
</footer>

<x-page-progress />
</body>
</html>
