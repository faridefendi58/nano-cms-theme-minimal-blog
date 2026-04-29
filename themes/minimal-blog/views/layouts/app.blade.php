<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <x-seo-head :seo="$seo ?? null" />
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">
    @themeVite(['themes/minimal-blog/assets/css/app.css', 'themes/minimal-blog/assets/js/app.js'])
</head>
<body class="font-sans antialiased bg-white text-gray-900">

    <header class="border-b border-gray-100">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 h-14 flex items-center justify-between">
            <a href="{{ url('/') }}" class="text-base font-bold tracking-tight text-gray-900 hover:text-indigo-600 transition-colors">
                {{ config('app.name') }}
            </a>

            <nav class="flex items-center gap-5 text-sm">
                <a href="{{ url('/') }}"
                   class="{{ request()->is('/') ? 'text-indigo-600 font-medium' : 'text-gray-500 hover:text-gray-900 transition-colors' }}">
                    Home
                </a>
                <a href="{{ route('articles.index') }}"
                   class="{{ request()->routeIs('articles.*') ? 'text-indigo-600 font-medium' : 'text-gray-500 hover:text-gray-900 transition-colors' }}">
                    Articles
                </a>
                @auth
                    <a href="{{ route('dashboard') }}"
                       class="text-sm font-medium text-indigo-600 hover:text-indigo-700 transition-colors">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="text-gray-500 hover:text-gray-900 transition-colors">
                        Log in
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                           class="rounded-md bg-indigo-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-indigo-700 transition-colors">
                            Sign up
                        </a>
                    @endif
                @endauth
            </nav>
        </div>
    </header>

    @isset($header)
        <div class="border-b border-gray-100 bg-gray-50">
            <div class="max-w-3xl mx-auto px-4 sm:px-6 py-8">
                {{ $header }}
            </div>
        </div>
    @endisset

    <main class="max-w-3xl mx-auto px-4 sm:px-6 py-10">
        {{ $slot }}
    </main>

    <footer class="border-t border-gray-100 mt-16">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 py-6 text-center text-sm text-gray-400">
            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
        </div>
    </footer>

</body>
</html>
