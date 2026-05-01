<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        {{--
            SEO HEAD COMPONENT
            Renders: <title>, meta description, canonical, OpenGraph,
                     Twitter Card, JSON-LD structured data.
            Pass $seo (App\Seo\SeoData) from the controller view() call.
            Falls back to site defaults when omitted.
        --}}
        <x-seo-head :seo="$seo ?? null" />

        {{-- Fonts: preconnect first, then stylesheet (reduces render-blocking) --}}
        <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
        <link rel="dns-prefetch" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap"
              rel="stylesheet"
              media="print"
              onload="this.media='all'">
        <noscript>
            <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet">
        </noscript>

        {{-- CSS (critical path) --}}
        @themeVite(['themes/TraderMentor/assets/css/app.css', 'themes/TraderMentor/assets/js/app.js'])
        @php
            $iconPath = app(\App\Core\ThemeManager::class)->getSetting('trader-mentor', 'icon_path', '/favicon.ico');
            $iconUrl  = $iconPath ? \Illuminate\Support\Facades\Storage::disk('public')->url($iconPath) : null;
        @endphp
        @if ($iconUrl ?? false)
            <link rel="icon" href="{{ $iconUrl }}">
        @endif
        <x-analytics-head />

        {{-- FOUC prevention: apply dark class before CSS loads --}}
        <script>(function(){if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark');}})()</script>
    </head>
    <body class="font-sans antialiased bg-white text-gray-900 dark:bg-gray-950 dark:text-gray-100">
        <x-analytics-body />
        <div class="min-h-screen">
            @include('layouts.navigation')

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white border-b border-gray-200 dark:bg-gray-900 dark:border-white/5">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>
    </body>
</html>
