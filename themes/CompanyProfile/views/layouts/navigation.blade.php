@php
    $themeManager = app(\App\Core\ThemeManager::class);
    $logoPath     = $themeManager->getSetting('company-profile', 'logo_path');
    $logoUrl      = $logoPath ? \Illuminate\Support\Facades\Storage::disk('public')->url($logoPath) : null;
    $rawItems     = $themeManager->getSetting('company-profile', 'nav_items', []);
    $customItems  = is_array($rawItems) ? $rawItems : [];
@endphp

<nav x-data="{ open: false, scrolled: false }"
     x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 24 })"
     :class="scrolled ? 'nav-scrolled' : 'bg-transparent'"
     class="fixed top-0 inset-x-0 z-50 transition-all duration-300">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 lg:h-18">

            {{-- ── Brand ── --}}
            <a href="{{ url('/') }}" class="flex items-center gap-2.5 group shrink-0">
                @if ($logoUrl)
                    <img src="{{ $logoUrl }}" alt="{{ config('app.name') }}" class="h-8 w-auto object-contain">
                @else
                    <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-blue-600 shadow-md shadow-blue-500/30 group-hover:shadow-blue-500/50 transition-shadow">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>
                        </svg>
                    </span>
                    <span class="font-bold text-slate-900 dark:text-white text-base tracking-tight">{{ config('app.name') }}</span>
                @endif
            </a>

            {{-- ── Desktop links ── --}}
            <div class="hidden lg:flex lg:items-center lg:gap-1">
                <a href="{{ url('/') }}"
                   class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->is('/') ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-500/10' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-white/5' }}">
                    Home
                </a>

                <a href="{{ url('/#services') }}"
                   class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-white/5 transition-colors">
                    Services
                </a>

                <a href="{{ url('/#about') }}"
                   class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-white/5 transition-colors">
                    About
                </a>

                @foreach (app(\App\Core\PluginManager::class)->active() as $plugin)
                    @foreach ($plugin->navMenu() as $item)
                        @if (empty($item['authOnly']))
                            <a href="{{ route($item['route']) }}"
                               class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs($item['pattern']) ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-500/10' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-white/5' }}">
                                {{ $item['label'] }}
                            </a>
                        @else
                            @auth
                            <a href="{{ route($item['route']) }}"
                               class="px-3.5 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs($item['pattern']) ? 'text-blue-600 dark:text-blue-400 bg-blue-50 dark:bg-blue-500/10' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-white/5' }}">
                                {{ $item['label'] }}
                            </a>
                            @endauth
                        @endif
                    @endforeach
                @endforeach

                @foreach ($customItems as $navItem)
                    <a href="{{ $navItem['url'] }}"
                       {{ !empty($navItem['open_new_tab']) ? 'target=_blank rel=noopener' : '' }}
                       class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-white/5 transition-colors">
                        {{ $navItem['label'] }}
                    </a>
                @endforeach

                <a href="{{ url('/#contact') }}"
                   class="px-3.5 py-2 rounded-lg text-sm font-medium text-slate-600 hover:text-slate-900 hover:bg-slate-100 dark:text-slate-300 dark:hover:text-white dark:hover:bg-white/5 transition-colors">
                    Contact
                </a>
            </div>

            {{-- ── Right: dark toggle + auth ── --}}
            <div class="hidden lg:flex lg:items-center lg:gap-2">

                {{-- Dark / light toggle --}}
                <button @click="$store.theme.toggle()"
                        class="flex items-center justify-center w-9 h-9 rounded-lg border border-slate-200 dark:border-white/10 text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-white/5 hover:text-slate-900 dark:hover:text-white transition-all"
                        :aria-label="$store.theme.dark ? 'Switch to light mode' : 'Switch to dark mode'">
                    <svg x-show="$store.theme.dark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <svg x-show="!$store.theme.dark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>

                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="flex items-center gap-2 px-3 py-1.5 rounded-lg border border-slate-200 dark:border-white/10 text-sm font-medium text-slate-700 dark:text-slate-200 hover:bg-slate-50 dark:hover:bg-white/5 hover:border-slate-300 dark:hover:border-white/20 transition">
                                <span class="flex items-center justify-center w-6 h-6 rounded-full bg-blue-600 text-white text-xs font-bold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 text-slate-400" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            @if (Route::has('dashboard'))
                                <x-dropdown-link :href="route('dashboard')">{{ __('Dashboard') }}</x-dropdown-link>
                            @endif
                            <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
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
                    <a href="{{ route('login') }}"
                       class="px-4 py-2 text-sm font-medium text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white transition-colors">
                        Log in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 rounded-lg text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 shadow-md shadow-blue-500/20 hover:shadow-blue-500/30 transition-all">
                            Get Started
                        </a>
                    @endif
                @endauth
            </div>

            {{-- ── Mobile hamburger ── --}}
            <button @click="open = !open"
                    class="lg:hidden p-2 rounded-lg text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-white/10 transition-colors">
                <svg x-show="!open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    {{-- ── Mobile menu drawer ── --}}
    <div x-show="open"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         class="lg:hidden border-t border-slate-100 dark:border-white/5 bg-white dark:bg-gray-950 shadow-lg px-4 pt-3 pb-5 space-y-1">

        <a href="{{ url('/') }}" @click="open = false"
           class="block px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5 transition-colors">
            Home
        </a>
        <a href="{{ url('/#services') }}" @click="open = false"
           class="block px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5 transition-colors">
            Services
        </a>
        <a href="{{ url('/#about') }}" @click="open = false"
           class="block px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5 transition-colors">
            About
        </a>

        @foreach (app(\App\Core\PluginManager::class)->active() as $plugin)
            @foreach ($plugin->navMenu() as $item)
                @if (empty($item['authOnly']))
                    <a href="{{ route($item['route']) }}" @click="open = false"
                       class="block px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5 transition-colors">
                        {{ $item['label'] }}
                    </a>
                @endif
            @endforeach
        @endforeach

        @foreach ($customItems as $navItem)
            <a href="{{ $navItem['url'] }}" @click="open = false"
               {{ !empty($navItem['open_new_tab']) ? 'target=_blank rel=noopener' : '' }}
               class="block px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5 transition-colors">
                {{ $navItem['label'] }}
            </a>
        @endforeach

        <a href="{{ url('/#contact') }}" @click="open = false"
           class="block px-3 py-2.5 rounded-lg text-sm font-medium text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5 transition-colors">
            Contact
        </a>

        <div class="pt-3 mt-3 border-t border-slate-100 dark:border-white/5 flex items-center justify-between gap-3">
            {{-- Theme toggle --}}
            <button @click="$store.theme.toggle()"
                    class="flex items-center gap-2 px-3 py-2 rounded-lg text-sm font-medium text-slate-500 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-white/5 transition-colors">
                <svg x-show="$store.theme.dark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <svg x-show="!$store.theme.dark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
                <span x-text="$store.theme.dark ? 'Light Mode' : 'Dark Mode'"></span>
            </button>

            @auth
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="px-4 py-2 rounded-lg text-sm font-medium text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors">
                        Log Out
                    </button>
                </form>
            @else
                <div class="flex items-center gap-2">
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg text-sm font-medium text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-white/5 transition-colors">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 transition-colors">Get Started</a>
                    @endif
                </div>
            @endauth
        </div>
    </div>
</nav>
