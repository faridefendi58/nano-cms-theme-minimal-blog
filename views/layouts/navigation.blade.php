<nav class="sticky top-0 z-50 bg-white/80 dark:bg-gray-950/80 backdrop-blur-xl border-b border-gray-100 dark:border-white/5 transition-colors"
     x-data="{ open: false, searchOpen: false }">
    @php
        $themeManager = app(\App\Core\ThemeManager::class);
        $logoPath    = $themeManager->getSetting('minimal-blog', 'logo_path');
        $logoUrl     = $logoPath ? \Illuminate\Support\Facades\Storage::disk('public')->url($logoPath) : null;
        $customItems = $themeManager->getSetting('minimal-blog', 'nav_items') ?? [];
        $customItems = is_array($customItems) ? $customItems : (json_decode($customItems, true) ?: []);
    @endphp
    <div class="max-w-5xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between">

        {{-- Brand --}}
        <a href="{{ url('/') }}"
           class="shrink-0 hover:opacity-80 transition-opacity">
            @if ($logoUrl)
                <img src="{{ $logoUrl }}" alt="{{ config('app.name') }}" class="h-8 w-auto object-contain">
            @else
                <span class="font-extrabold text-lg bg-gradient-to-r from-violet-600 to-fuchsia-500 bg-clip-text text-transparent">
                    {{ config('app.name') }}
                </span>
            @endif
        </a>

        {{-- Desktop links --}}
        <div class="hidden md:flex items-center gap-1">
            <a href="{{ url('/') }}"
               class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->is('/') ? 'text-violet-600 dark:text-violet-400 bg-violet-50 dark:bg-violet-500/10' : 'text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 hover:bg-gray-100 dark:hover:bg-white/5' }}">
                Home
            </a>
            @if (Route::has('articles.index'))
                <a href="{{ route('articles.index') }}"
                   class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->routeIs('articles.*') ? 'text-violet-600 dark:text-violet-400 bg-violet-50 dark:bg-violet-500/10' : 'text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 hover:bg-gray-100 dark:hover:bg-white/5' }}">
                    Articles
                </a>
            @endif

            {{-- Custom nav items from admin --}}
            @foreach ($customItems as $navItem)
                <a href="{{ $navItem['url'] }}"
                   @if (!empty($navItem['open_new_tab'])) target="_blank" rel="noopener noreferrer" @endif
                   class="px-3 py-2 rounded-lg text-sm font-medium transition-colors {{ request()->is(ltrim($navItem['url'], '/')) ? 'text-violet-600 dark:text-violet-400 bg-violet-50 dark:bg-violet-500/10' : 'text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 hover:bg-gray-100 dark:hover:bg-white/5' }}">
                    {{ $navItem['label'] }}
                </a>
            @endforeach

            {{-- Search toggle --}}
            @if (Route::has('articles.search'))
                <button @click="searchOpen = !searchOpen"
                        :aria-expanded="searchOpen"
                        aria-label="Search articles"
                        class="p-2 rounded-lg text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-white/5 transition-colors">
                    <svg x-show="!searchOpen" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/></svg>
                    <svg x-show="searchOpen" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            @endif

            <div class="w-px h-5 bg-gray-200 dark:bg-white/10 mx-2"></div>

            {{-- Dark mode toggle --}}
            <button @click="$store.theme.toggle()"
                    class="p-2 rounded-lg text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 hover:bg-gray-100 dark:hover:bg-white/5 transition-colors"
                    :aria-label="$store.theme.dark ? 'Switch to light mode' : 'Switch to dark mode'">
                <svg x-show="$store.theme.dark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <svg x-show="!$store.theme.dark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
            </button>

            @auth
                @if (Route::has('dashboard'))
                <a href="{{ route('dashboard') }}"
                   class="ml-1 px-3 py-2 rounded-lg text-sm font-semibold text-violet-600 dark:text-violet-400 hover:bg-violet-50 dark:hover:bg-violet-500/10 transition-colors">
                    Dashboard
                </a>
                @endif
            @else
                <a href="{{ route('login') }}"
                   class="px-3 py-2 rounded-lg text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-gray-900 dark:hover:text-gray-100 transition-colors">
                    Log in
                </a>
                @if (Route::has('register'))
                    <a href="{{ route('register') }}"
                       class="ml-1 px-4 py-2 rounded-full text-sm font-semibold text-white bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:opacity-90 transition-opacity shadow-md shadow-violet-500/25">
                        Sign up
                    </a>
                @endif
            @endauth
        </div>

        {{-- Mobile toggle --}}
        <div class="flex items-center gap-2 md:hidden">
            @if (Route::has('articles.search'))
                <button @click="searchOpen = !searchOpen"
                        aria-label="Search articles"
                        class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-white/10 transition-colors">
                    <svg x-show="!searchOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/></svg>
                    <svg x-show="searchOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            @endif
            <button @click="open = !open"
                    class="p-2 rounded-lg text-gray-500 hover:bg-gray-100 dark:hover:bg-white/10 transition-colors"
                    aria-label="Toggle menu">
                <svg x-show="!open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

    {{-- Inline search panel (desktop + mobile) --}}
    @if (Route::has('articles.search'))
        <div x-show="searchOpen"
             x-transition:enter="transition ease-out duration-150"
             x-transition:enter-start="opacity-0 -translate-y-1"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-100"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-1"
             class="border-t border-gray-100 dark:border-white/5 bg-white/95 dark:bg-gray-950/95 backdrop-blur-xl px-4 py-3">
            <form method="GET" action="{{ route('articles.search') }}" role="search"
                  class="max-w-5xl mx-auto flex gap-2">
                <label for="nav-search-mb" class="sr-only">Search articles</label>
                <input id="nav-search-mb"
                       type="search"
                       name="q"
                       value="{{ request('q') }}"
                       placeholder="Search articles…"
                       x-init="$watch('searchOpen', v => v && $nextTick(() => $el.focus()))"
                       class="flex-1 rounded-lg border border-gray-200 dark:border-white/10 bg-white dark:bg-gray-900 px-4 py-2 text-sm text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-violet-400/40 transition">
                <button type="submit"
                        class="px-4 py-2 rounded-lg text-sm font-semibold text-white bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:opacity-90 transition-opacity shadow-sm">
                    Search
                </button>
            </form>
        </div>
    @endif

    {{-- Mobile menu --}}
    <div x-show="open"
         x-transition:enter="transition ease-out duration-150"
         x-transition:enter-start="opacity-0 -translate-y-1"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-100"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-1"
         class="md:hidden border-t border-gray-100 dark:border-white/5 bg-white dark:bg-gray-950 px-4 pt-3 pb-4 space-y-1">
        <a href="{{ url('/') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-white/5 transition-colors">Home</a>
        @if (Route::has('articles.index'))
            <a href="{{ route('articles.index') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-white/5 transition-colors">Articles</a>
        @endif
        @foreach ($customItems as $navItem)
            <a href="{{ $navItem['url'] }}"
               @if (!empty($navItem['open_new_tab'])) target="_blank" rel="noopener noreferrer" @endif
               class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-white/5 transition-colors">
                {{ $navItem['label'] }}
            </a>
        @endforeach
        @auth
            @if (Route::has('dashboard'))
                <a href="{{ route('dashboard') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-violet-600 hover:bg-violet-50 dark:hover:bg-violet-500/10 transition-colors">Dashboard</a>
            @endif
        @else
            <a href="{{ route('login') }}" class="block px-3 py-2 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-white/5 transition-colors">Log in</a>
            @if (Route::has('register'))
                <a href="{{ route('register') }}" class="block px-3 py-2 rounded-lg text-sm font-semibold text-violet-600 hover:bg-violet-50 transition-colors">Sign up free →</a>
            @endif
        @endauth
        <div class="pt-2 border-t border-gray-100 dark:border-white/5">
            <button @click="$store.theme.toggle()"
                    class="flex items-center gap-2 px-3 py-2 w-full rounded-lg text-sm text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-white/5 transition-colors">
                <svg x-show="$store.theme.dark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                </svg>
                <svg x-show="!$store.theme.dark" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
                <span x-text="$store.theme.dark ? 'Light mode' : 'Dark mode'"></span>
            </button>
        </div>
    </div>
</nav>
