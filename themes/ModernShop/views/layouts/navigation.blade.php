@php
    /** @var \Plugins\Shop\Services\CartService $cart */
    $cart      = app(\Plugins\Shop\Services\CartService::class);
    $cartCount = $cart->count();
@endphp

<nav x-data="{ open: false, scrolled: false }"
     x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 24 })"
     :class="scrolled ? 'nav-scrolled' : 'bg-transparent'"
     class="fixed top-0 inset-x-0 z-50 transition-all duration-300">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-18">

            {{-- ── Brand ── --}}
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 group shrink-0">
                <span class="flex items-center justify-center w-8 h-8 rounded-xl bg-violet-600 shadow-md shadow-violet-500/30 group-hover:shadow-violet-500/50 transition-shadow">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                </span>
                <span class="font-bold text-slate-900 dark:text-white text-base tracking-tight">{{ config('app.name') }}</span>
            </a>

            {{-- ── Desktop links ── --}}
            <div class="hidden lg:flex lg:items-center lg:gap-0.5">
                <a href="{{ url('/') }}"
                   class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->is('/') ? 'text-violet-600 dark:text-violet-400 bg-violet-50 dark:bg-violet-500/10' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-white/5' }}">
                    Home
                </a>
                <a href="{{ route('shop.index') }}"
                   class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('shop.*') ? 'text-violet-600 dark:text-violet-400 bg-violet-50 dark:bg-violet-500/10' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-white/5' }}">
                    Shop
                </a>
                @auth
                    <a href="{{ route('orders.index') }}"
                       class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('orders.*') ? 'text-violet-600 dark:text-violet-400 bg-violet-50 dark:bg-violet-500/10' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-white/5' }}">
                        My Orders
                    </a>
                @endauth
            </div>

            {{-- ── Right: dark toggle + cart + auth ── --}}
            <div class="hidden lg:flex lg:items-center lg:gap-2">

                {{-- Dark / light toggle --}}
                <button @click="$store.theme.toggle()"
                        class="flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 dark:border-white/10 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-white/5 hover:text-violet-600 dark:hover:text-violet-400 transition-all"
                        :aria-label="$store.theme.dark ? 'Switch to light mode' : 'Switch to dark mode'">
                    <svg x-show="$store.theme.dark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                    <svg x-show="!$store.theme.dark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/></svg>
                </button>

                {{-- Cart icon with badge --}}
                <a href="{{ route('cart.index') }}"
                   class="relative flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 dark:border-white/10 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-white/5 hover:text-violet-600 dark:hover:text-violet-400 transition-all"
                   aria-label="Cart">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    @if ($cartCount > 0)
                        <span class="absolute -top-1.5 -right-1.5 flex items-center justify-center w-4.5 h-4.5 rounded-full bg-violet-600 text-white text-[10px] font-bold leading-none">
                            {{ $cartCount > 9 ? '9+' : $cartCount }}
                        </span>
                    @endif
                </a>

                {{-- Auth ── --}}
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-white/10 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-white/5 hover:border-slate-300 dark:hover:border-white/20 transition">
                                <span class="flex items-center justify-center w-6 h-6 rounded-full bg-violet-600 text-white text-xs font-bold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                            <x-dropdown-link :href="route('orders.index')">{{ __('My Orders') }}</x-dropdown-link>
                            @if (Auth::user()->isAdmin())
                                <x-dropdown-link :href="route('admin.dashboard')">{{ __('Admin Panel') }}</x-dropdown-link>
                            @endif
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                                 onclick="event.preventDefault(); this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost text-sm">Sign in</a>
                    <a href="{{ route('register') }}" class="btn-primary text-sm">Get started</a>
                @endauth
            </div>

            {{-- ── Mobile: cart + hamburger ── --}}
            <div class="flex lg:hidden items-center gap-2">
                {{-- Mobile cart --}}
                <a href="{{ route('cart.index') }}"
                   class="relative flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 dark:border-white/10 text-slate-500 dark:text-slate-400"
                   aria-label="Cart">
                    <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.75">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                    </svg>
                    @if ($cartCount > 0)
                        <span class="absolute -top-1.5 -right-1.5 flex items-center justify-center w-4.5 h-4.5 rounded-full bg-violet-600 text-white text-[10px] font-bold leading-none">
                            {{ $cartCount > 9 ? '9+' : $cartCount }}
                        </span>
                    @endif
                </a>

                {{-- Hamburger --}}
                <button @click="open = !open"
                        class="flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 dark:border-white/10 text-slate-500 dark:text-slate-400"
                        aria-label="Toggle menu">
                    <svg x-show="!open" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    <svg x-show="open" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
        </div>
    </div>

    {{-- ── Mobile drawer ── --}}
    <div x-show="open"
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="lg:hidden bg-white dark:bg-gray-950 border-b border-slate-200 dark:border-white/5 px-4 pb-4">
        <div class="flex flex-col gap-0.5 pt-2">
            <a href="{{ url('/') }}" @click="open = false"
               class="px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->is('/') ? 'text-violet-600 dark:text-violet-400 bg-violet-50 dark:bg-violet-500/10' : 'text-slate-600 dark:text-slate-300' }}">Home</a>
            <a href="{{ route('shop.index') }}" @click="open = false"
               class="px-3 py-2.5 rounded-lg text-sm font-medium {{ request()->routeIs('shop.*') ? 'text-violet-600 dark:text-violet-400 bg-violet-50 dark:bg-violet-500/10' : 'text-slate-600 dark:text-slate-300' }}">Shop</a>
            @auth
                <a href="{{ route('orders.index') }}" @click="open = false"
                   class="px-3 py-2.5 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300">My Orders</a>
                @if (Auth::user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" @click="open = false"
                       class="px-3 py-2.5 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300">Admin Panel</a>
                @endif
                <form method="POST" action="{{ route('logout') }}" class="mt-1">
                    @csrf
                    <button type="submit" class="w-full text-left px-3 py-2.5 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300">Log Out</button>
                </form>
            @else
                <div class="flex gap-2 mt-2">
                    <a href="{{ route('login') }}" @click="open = false" class="flex-1 btn-ghost justify-center">Sign in</a>
                    <a href="{{ route('register') }}" @click="open = false" class="flex-1 btn-primary justify-center">Get started</a>
                </div>
            @endauth
        </div>
    </div>
</nav>
