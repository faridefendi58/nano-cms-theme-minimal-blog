@php
    $themeManager = app(\App\Core\ThemeManager::class);
    $logoPath     = $themeManager->getSetting('trader-mentor', 'logo_path');
    $logoUrl      = $logoPath ? \Illuminate\Support\Facades\Storage::disk('public')->url($logoPath) : null;
    $rawItems     = $themeManager->getSetting('trader-mentor', 'nav_items', []);
    $customItems  = is_array($rawItems) ? $rawItems : [];
@endphp
<nav x-data="{ open: false, scrolled: false }"
     x-init="window.addEventListener('scroll', () => { scrolled = window.scrollY > 20 })"
     :class="scrolled ? 'nav-scrolled' : ''"
     class="fixed top-0 inset-x-0 z-50 transition-all duration-300">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            {{-- Logo + primary links --}}
            <div class="flex items-center">
                <div class="shrink-0 flex items-center">
                    <a href="{{ url('/') }}" class="flex items-center gap-2 group">
                        @if ($logoUrl)
                            <img src="{{ $logoUrl }}" alt="{{ config('app.name') }}" class="h-8 w-auto object-contain">
                        @else
                            <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-gradient-to-br from-amber-400 to-orange-500 shadow-lg shadow-amber-500/30 group-hover:shadow-amber-500/50 transition-shadow">
                                <svg class="w-4 h-4 text-gray-950" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M3 17l4-8 4 4 4-6 4 10H3z"/>
                                </svg>
                            </span>
                            <span class="font-bold text-gray-900 dark:text-white text-lg tracking-tight">TraderMentor</span>
                        @endif
                    </a>
                </div>

                <div class="hidden sm:flex sm:items-center sm:ms-10 space-x-1">
                    <a href="{{ url('/') }}"
                       class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->is('/') ? 'text-amber-500 dark:text-amber-400' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100 dark:text-gray-300 dark:hover:text-white dark:hover:bg-white/5' }}">
                        Home
                    </a>
                    @foreach ($customItems as $navItem)
                        <a href="{{ $navItem['url'] }}"
                           {{ !empty($navItem['open_new_tab']) ? 'target=_blank rel=noopener' : '' }}
                           class="px-4 py-2 rounded-lg text-sm font-medium text-gray-600 hover:text-gray-900 hover:bg-gray-100 dark:text-gray-300 dark:hover:text-white dark:hover:bg-white/5 transition-colors">
                            {{ $navItem['label'] }}
                        </a>
                    @endforeach
                    @foreach (app(\App\Core\PluginManager::class)->active() as $plugin)
                        @foreach ($plugin->navMenu() as $item)
                            @if (empty($item['authOnly']))
                            <a href="{{ route($item['route']) }}"
                               class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs($item['pattern']) ? 'text-amber-500 dark:text-amber-400' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100 dark:text-gray-300 dark:hover:text-white dark:hover:bg-white/5' }}">
                                {{ $item['label'] }}
                            </a>
                            @else
                                @auth
                                <a href="{{ route($item['route']) }}"
                                   class="px-4 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs($item['pattern']) ? 'text-amber-500 dark:text-amber-400' : 'text-gray-600 hover:text-gray-900 hover:bg-gray-100 dark:text-gray-300 dark:hover:text-white dark:hover:bg-white/5' }}">
                                    {{ $item['label'] }}
                                </a>
                                @endauth
                            @endif
                        @endforeach
                    @endforeach
                </div>
            </div>

            {{-- Right side: theme toggle + auth --}}
            <div class="hidden sm:flex sm:items-center sm:gap-2">

                {{-- Dark / Light toggle --}}
                <button
                    @click="$store.theme.toggle()"
                    class="flex items-center justify-center w-9 h-9 rounded-lg border border-gray-200 dark:border-white/10 text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5 hover:text-gray-900 dark:hover:text-gray-100 transition-all"
                    title="Toggle theme"
                >
                    {{-- Sun: click to switch to light mode (shown in dark) --}}
                    <svg class="w-4 h-4 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    {{-- Moon: click to switch to dark mode (shown in light) --}}
                    <svg class="w-4 h-4 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>

                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="flex items-center gap-2 px-3 py-1.5 rounded-lg border border-gray-200 dark:border-white/10 text-sm font-medium text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-white/5 hover:border-gray-300 dark:hover:border-white/20 focus:outline-none transition">
                                <span class="flex items-center justify-center w-6 h-6 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 text-gray-950 text-xs font-bold">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                                <span>{{ Auth::user()->name }}</span>
                                <svg class="w-4 h-4 text-gray-400 dark:text-gray-500" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </button>
                        </x-slot>
                        <x-slot name="content">
                            @if (Route::has('dashboard'))
                                <x-dropdown-link :href="route('dashboard')">{{ __('Dashboard') }}</x-dropdown-link>
                            @endif
                            <x-dropdown-link :href="route('profile.edit')">{{ __('Profile') }}</x-dropdown-link>
                            @if(Auth::user()->isAdmin())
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
                       class="px-4 py-2 text-sm font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white transition-colors">
                        Log in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="px-4 py-2 text-sm font-semibold text-gray-950 bg-gradient-to-r from-amber-400 to-orange-500 rounded-lg hover:from-amber-300 hover:to-orange-400 shadow-lg shadow-amber-500/20 transition-all">
                            Get Started
                        </a>
                    @endif
                @endauth
            </div>

            {{-- Mobile: theme toggle + hamburger --}}
            <div class="-me-2 flex items-center gap-1 sm:hidden">
                {{-- Dark / Light toggle (mobile) --}}
                <button
                    @click="$store.theme.toggle()"
                    class="inline-flex items-center justify-center w-9 h-9 rounded-md text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/10 transition"
                >
                    <svg class="w-5 h-5 hidden dark:block" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <svg class="w-5 h-5 block dark:hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>

                {{-- Hamburger --}}
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/10 focus:outline-none transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div :class="{'block': open, 'hidden': ! open}"
         class="hidden sm:hidden bg-white/95 dark:bg-gray-950/95 backdrop-blur border-t border-gray-200 dark:border-white/5">
        <div class="pt-2 pb-3 space-y-1 px-4">
            <a href="{{ url('/') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5 transition-colors">Home</a>
            @foreach ($customItems as $navItem)
                <a href="{{ $navItem['url'] }}"
                   {{ !empty($navItem['open_new_tab']) ? 'target=_blank rel=noopener' : '' }}
                   class="block px-3 py-2 rounded-lg text-base font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5 transition-colors">
                    {{ $navItem['label'] }}
                </a>
            @endforeach
            @foreach (app(\App\Core\PluginManager::class)->active() as $plugin)
                @foreach ($plugin->navMenu() as $item)
                    @if (empty($item['authOnly']))
                    <a href="{{ route($item['route']) }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5 transition-colors">{{ $item['label'] }}</a>
                    @else
                        @auth
                        <a href="{{ route($item['route']) }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5 transition-colors">{{ $item['label'] }}</a>
                        @endauth
                    @endif
                @endforeach
            @endforeach
        </div>

        <div class="pt-4 pb-3 border-t border-gray-200 dark:border-white/5">
            @auth
                <div class="px-4 mb-3">
                    <div class="font-semibold text-gray-900 dark:text-white">{{ Auth::user()->name }}</div>
                    <div class="text-sm text-gray-500 dark:text-gray-400">{{ Auth::user()->email }}</div>
                </div>
                <div class="space-y-1 px-4">
                    <x-responsive-nav-link :href="route('profile.edit')">{{ __('Profile') }}</x-responsive-nav-link>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @else
                <div class="space-y-1 px-4">
                    <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg text-base font-medium text-gray-600 dark:text-gray-300 hover:text-gray-900 dark:hover:text-white hover:bg-gray-100 dark:hover:bg-white/5 transition-colors">Log in</a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}" class="block px-3 py-2 rounded-lg text-base font-semibold text-gray-950 bg-gradient-to-r from-amber-400 to-orange-500 text-center">Get Started</a>
                    @endif
                </div>
            @endauth
        </div>
    </div>
</nav>
