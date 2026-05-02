<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo-head :seo="$seo ?? null" />
    <script>(function(){if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark');}})()</script>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.bunny.net/css?family=plus-jakarta-sans:400,500,600,700,800&display=swap" rel="stylesheet"></noscript>
    @themeVite(['themes/MinimalBlog/assets/css/app.css', 'themes/MinimalBlog/assets/js/app.js'])
    @php
        $iconPath = app(\App\Core\ThemeManager::class)->getSetting('minimal-blog', 'icon_path', '/favicon.ico');
        $iconUrl  = $iconPath ? \Illuminate\Support\Facades\Storage::disk('public')->url($iconPath) : null;
    @endphp
    @if ($iconUrl)
        <link rel="icon" href="{{ $iconUrl }}">
    @endif
    <x-analytics-head />
</head>
<body class="font-sans antialiased bg-gray-50 dark:bg-gray-950 text-gray-900 dark:text-gray-100" x-data>
    <x-analytics-body />

    @include('layouts.navigation')

    @isset($header)
        <div class="bg-gradient-to-br from-violet-600 via-purple-600 to-fuchsia-600 text-white">
            <div class="max-w-5xl mx-auto px-4 sm:px-6 py-12">
                {{ $header }}
            </div>
        </div>
    @endisset

    <main class="max-w-5xl mx-auto px-4 sm:px-6 py-10">
        {{ $slot }}
    </main>

    <footer class="mt-16">
        <div class="h-px bg-gradient-to-r from-violet-500 via-fuchsia-500 to-pink-500"></div>
        <div class="max-w-5xl mx-auto px-4 sm:px-6 py-8">
            <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                <a href="{{ url('/') }}"
                   class="font-extrabold text-base bg-gradient-to-r from-violet-600 to-fuchsia-500 bg-clip-text text-transparent">
                    {{ config('app.name') }}
                </a>
                <nav class="flex items-center gap-6 text-sm text-gray-400">
                    @if (Route::has('articles.index'))
                        <a href="{{ route('articles.index') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition-colors">Articles</a>
                    @endif
                    @guest
                        <a href="{{ route('login') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition-colors">Log in</a>
                    @endguest
                </nav>
                <p class="text-xs text-gray-400">&copy; {{ date('Y') }} {{ config('app.name') }}</p>
            </div>
        </div>
    </footer>

</body>
</html>
