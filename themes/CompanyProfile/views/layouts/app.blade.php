<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <x-seo-head :seo="$seo ?? null" />

        {{-- Fonts --}}
        <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
        <link rel="dns-prefetch" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap"
              rel="stylesheet"
              media="print"
              onload="this.media='all'">
        <noscript>
            <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">
        </noscript>

        @themeVite(['themes/CompanyProfile/assets/css/app.css', 'themes/CompanyProfile/assets/js/app.js'])

        @php
            $iconPath = app(\App\Core\ThemeManager::class)->getSetting('company-profile', 'icon_path');
            $iconUrl  = $iconPath ? \Illuminate\Support\Facades\Storage::disk('public')->url($iconPath) : null;
        @endphp
        @if ($iconUrl)
            <link rel="icon" href="{{ $iconUrl }}">
        @endif

        <x-analytics-head />

        {{-- FOUC prevention: apply dark class before CSS loads --}}
        <script>(function(){if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark');}})()</script>
    </head>
    <body class="font-sans antialiased bg-white text-slate-900 dark:bg-gray-950 dark:text-slate-100">
        <x-analytics-body />

        <div class="min-h-screen flex flex-col">
            @include('layouts.navigation')

            @isset($header)
                <header class="bg-white border-b border-slate-200 dark:bg-gray-900 dark:border-white/5 pt-20 pb-8">
                    <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <main class="flex-1">
                {{ $slot }}
            </main>

            {{-- Minimal footer for inner pages --}}
            <footer class="bg-white dark:bg-gray-950 border-t border-slate-100 dark:border-white/5 py-6">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                    <p class="text-center text-xs text-slate-400 dark:text-slate-600">
                        &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                    </p>
                </div>
            </footer>
        </div>
    <x-page-progress />
    </body>
</html>
