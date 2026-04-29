<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Admin · {{ config('app.name') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @themeVite(['themes/trader-mentor/assets/css/app.css', 'themes/trader-mentor/assets/js/app.js'])
    @stack('head')
</head>
<body class="font-sans antialiased bg-gray-100">

<div
    x-data="adminLayout()"
    class="flex h-screen overflow-hidden"
>
    {{-- ------------------------------------------------------------------ --}}
    {{-- Sidebar                                                             --}}
    {{-- ------------------------------------------------------------------ --}}
    <aside
        :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-40 flex w-64 flex-col bg-gray-900 transition-transform duration-200 lg:static lg:translate-x-0"
    >
        {{-- Logo --}}
        <div class="flex h-16 shrink-0 items-center px-6 border-b border-gray-800">
            <a href="{{ route('admin.dashboard') }}" class="text-lg font-bold text-white tracking-wide">
                ⚡ Admin
            </a>
        </div>

        {{-- Nav --}}
        <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-6">

            {{-- Overview --}}
            <div>
                <p class="mb-1 px-3 text-xs font-semibold uppercase tracking-widest text-gray-600">Overview</p>
                <x-admin.nav-item :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')" icon="chart">
                    Dashboard
                </x-admin.nav-item>
            </div>

            {{-- Content --}}
            @if (app(\App\Core\PluginManager::class)->active()->contains(fn ($p) => $p->slug() === 'blog'))
            <div>
                <p class="mb-1 px-3 text-xs font-semibold uppercase tracking-widest text-gray-600">Content</p>
                <x-admin.nav-item :href="route('admin.articles.index')" :active="request()->routeIs('admin.articles.*')" icon="article">
                    Articles
                </x-admin.nav-item>
                <x-admin.nav-item :href="route('admin.categories.index')" :active="request()->routeIs('admin.categories.*')" icon="folder">
                    Categories
                </x-admin.nav-item>
                <x-admin.nav-item :href="route('admin.tags.index')" :active="request()->routeIs('admin.tags.*')" icon="tag">
                    Tags
                </x-admin.nav-item>
            </div>
            @endif

            {{-- Members --}}
            @if (Auth::user()->isAdmin())
            <div>
                <p class="mb-1 px-3 text-xs font-semibold uppercase tracking-widest text-gray-600">Members</p>
                <x-admin.nav-item :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')" icon="users">
                    Users
                </x-admin.nav-item>
                @if (app(\App\Core\PluginManager::class)->active()->contains(fn ($p) => $p->slug() === 'membership'))
                <x-admin.nav-item :href="route('admin.payments.index')" :active="request()->routeIs('admin.payments.*')" icon="payment">
                    Payments
                </x-admin.nav-item>
                @endif
            </div>

            {{-- Configuration --}}
            @if (app(\App\Core\PluginManager::class)->active()->contains(fn ($p) => $p->slug() === 'membership'))
            <div>
                <p class="mb-1 px-3 text-xs font-semibold uppercase tracking-widest text-gray-600">Configuration</p>
                <x-admin.nav-item :href="route('admin.plans.index')" :active="request()->routeIs('admin.plans.*')" icon="plan">
                    Plans
                </x-admin.nav-item>
            </div>
            @endif

            {{-- Platform --}}
            <div>
                <p class="mb-1 px-3 text-xs font-semibold uppercase tracking-widest text-gray-600">Platform</p>
                <x-admin.nav-item :href="route('admin.plugins.index')" :active="request()->routeIs('admin.plugins.*')" icon="plugin">
                    Plugins
                </x-admin.nav-item>
                <x-admin.nav-item :href="route('admin.themes.index')" :active="request()->routeIs('admin.themes.*')" icon="theme">
                    Themes
                </x-admin.nav-item>
                <x-admin.nav-item :href="route('admin.settings.index')" :active="request()->routeIs('admin.settings.*')" icon="settings">
                    Settings
                </x-admin.nav-item>
            </div>
            @endif

        </nav>

        {{-- User footer --}}
        <div class="shrink-0 border-t border-gray-800 px-4 py-4">
            <div class="flex items-center gap-3">
                <div class="flex h-8 w-8 items-center justify-center rounded-full bg-indigo-500 text-sm font-bold text-white">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </div>
                <div class="flex-1 min-w-0">
                    <p class="truncate text-sm font-medium text-white">{{ Auth::user()->name }}</p>
                    <p class="truncate text-xs text-gray-400">{{ Auth::user()->email }}</p>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}" class="mt-3">
                @csrf
                <button type="submit"
                        class="w-full rounded-lg px-3 py-2 text-left text-sm text-gray-400 hover:bg-gray-800 hover:text-white transition">
                    Sign out
                </button>
            </form>
        </div>
    </aside>

    {{-- Mobile overlay --}}
    <div
        x-show="sidebarOpen"
        @click="sidebarOpen = false"
        class="fixed inset-0 z-30 bg-black/50 lg:hidden"
        x-transition.opacity
    ></div>

    {{-- ------------------------------------------------------------------ --}}
    {{-- Main content                                                        --}}
    {{-- ------------------------------------------------------------------ --}}
    <div class="flex flex-1 flex-col overflow-hidden">

        {{-- Topbar --}}
        <header class="flex h-16 shrink-0 items-center justify-between border-b border-gray-200 bg-white px-4 sm:px-6">
            {{-- Mobile burger --}}
            <button
                @click="sidebarOpen = !sidebarOpen"
                class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 lg:hidden"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
            </button>

            {{-- Page title slot --}}
            <h1 class="text-base font-semibold text-gray-800">
                {{ $title ?? 'Admin Panel' }}
            </h1>

            {{-- Right: notifications placeholder + user dropdown --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}"
                   class="hidden rounded-lg px-3 py-1.5 text-xs font-medium text-gray-500 hover:bg-gray-100 sm:block">
                    ← Back to site
                </a>

                {{-- User dropdown --}}
                <div x-data="{ open: false }" class="relative">
                    <button
                        @click="open = !open"
                        @keydown.escape="open = false"
                        class="flex items-center gap-2 rounded-lg px-2 py-1.5 text-sm text-gray-700 hover:bg-gray-100"
                    >
                        <span class="hidden sm:block">{{ Auth::user()->name }}</span>
                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>

                    <div
                        x-show="open"
                        @click.outside="open = false"
                        x-transition
                        class="absolute right-0 mt-1 w-44 rounded-xl bg-white py-1 shadow-lg ring-1 ring-black/5 z-50"
                    >
                        <a href="{{ route('profile.edit') }}"
                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Profile</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="block w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-gray-50">
                                Sign out
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </header>

        {{-- Flash messages --}}
        <div class="px-6 pt-4 space-y-2">
            @foreach (['success' => 'green', 'error' => 'red', 'info' => 'blue'] as $type => $color)
                @if (session($type))
                    <div class="rounded-lg bg-{{ $color }}-50 px-4 py-3 text-sm text-{{ $color }}-800">
                        {{ session($type) }}
                    </div>
                @endif
            @endforeach
        </div>

        {{-- Page content --}}
        <main class="flex-1 overflow-y-auto p-6">
            {{ $slot }}
        </main>
    </div>
</div>

<script>
    function adminLayout() {
        return {
            sidebarOpen: false,
        };
    }
</script>
@stack('scripts')
</body>
</html>
