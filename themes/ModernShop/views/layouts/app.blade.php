<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <x-seo-head :seo="$seo ?? null" />

        {{-- Fonts --}}
        <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
        <link rel="dns-prefetch" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap"
              rel="stylesheet" media="print" onload="this.media='all'">
        <noscript>
            <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet">
        </noscript>

        @themeVite(['themes/ModernShop/assets/css/app.css', 'themes/ModernShop/assets/js/app.js'])

        <x-analytics-head />

        {{-- FOUC prevention: apply dark class before CSS loads --}}
        <script>(function(){var s=localStorage.getItem('theme');var d=s?s==='dark':window.matchMedia('(prefers-color-scheme: dark)').matches;if(d)document.documentElement.classList.add('dark');})()</script>
    </head>
    <body class="font-sans antialiased bg-gray-50 text-slate-900 dark:bg-gray-950 dark:text-slate-100">
        <x-analytics-body />

        <div class="min-h-screen flex flex-col">
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white dark:bg-gray-900 border-b border-gray-100 dark:border-white/5 pt-20 pb-6">
                    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="flex-1 py-20">
                {{ $slot }}
            </main>

            {{-- Footer ── full site footer --}}
            <footer class="bg-white dark:bg-gray-900 border-t border-gray-100 dark:border-white/5">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8 mb-10">

                        {{-- Brand column --}}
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

                        {{-- Shop links --}}
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500 mb-4">Shop</p>
                            <ul class="space-y-2.5">
                                <li><a href="{{ route('shop.index') }}" class="text-sm text-slate-600 dark:text-slate-400 hover:text-violet-600 dark:hover:text-violet-400 transition-colors">All Products</a></li>
                                <li><a href="{{ route('cart.index') }}" class="text-sm text-slate-600 dark:text-slate-400 hover:text-violet-600 dark:hover:text-violet-400 transition-colors">My Cart</a></li>
                                @auth
                                <li><a href="{{ route('checkout.index') }}" class="text-sm text-slate-600 dark:text-slate-400 hover:text-violet-600 dark:hover:text-violet-400 transition-colors">Checkout</a></li>
                                <li><a href="{{ route('orders.index') }}" class="text-sm text-slate-600 dark:text-slate-400 hover:text-violet-600 dark:hover:text-violet-400 transition-colors">My Orders</a></li>
                                @endauth
                            </ul>
                        </div>

                        {{-- Info links --}}
                        <div>
                            <p class="text-xs font-bold uppercase tracking-widest text-slate-400 dark:text-slate-500 mb-4">Info</p>
                            <ul class="space-y-2.5">
                                @foreach (\App\Models\Page::whereIn('slug', ['about','shipping-policy','returns','privacy-policy'])->orderBy('title')->get() as $page)
                                    <li><a href="{{ url('/pages/' . $page->slug) }}" class="text-sm text-slate-600 dark:text-slate-400 hover:text-violet-600 dark:hover:text-violet-400 transition-colors">{{ $page->title }}</a></li>
                                @endforeach
                            </ul>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-8 border-t border-gray-100 dark:border-white/5">
                        <p class="text-xs text-slate-400 dark:text-slate-600">
                            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                        </p>
                        <div class="flex items-center gap-4">
                            {{-- Dark / light toggle --}}
                            <button @click="$store.theme.toggle()"
                                    class="flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 dark:border-white/10 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-white/5 hover:text-violet-600 dark:hover:text-violet-400 transition-all"
                                    :aria-label="$store.theme.dark ? 'Switch to light mode' : 'Switch to dark mode'">
                                <svg x-show="$store.theme.dark" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                <svg x-show="!$store.theme.dark" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                            </button>
                        </div>
                    </div>
                </div>
            </footer>
        </div>

        <x-page-progress />
    </body>
</html>
