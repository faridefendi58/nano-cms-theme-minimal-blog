<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'TraderMentor') }}</title>
    <script>(function(){if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark');}})()</script>
    @themeVite(['themes/trader-mentor/assets/css/app.css', 'themes/trader-mentor/assets/js/app.js'])
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900&display=swap" rel="stylesheet"/>
</head>
<body class="h-full bg-white dark:bg-gray-950 antialiased" x-data>

<div class="min-h-screen flex flex-col lg:flex-row">

    {{-- ── LEFT PANEL (hidden on mobile) ── --}}
    <div class="hidden lg:flex lg:w-1/2 xl:w-5/12 relative bg-gray-950 flex-col justify-between p-10 overflow-hidden">
        {{-- Decorative background --}}
        <div class="absolute inset-0 bg-gradient-to-br from-gray-950 via-gray-900 to-gray-950"></div>
        <div class="absolute inset-0 bg-grid-dark opacity-[0.04]"></div>
        {{-- Amber orbs --}}
        <div class="absolute top-0 right-0 w-96 h-96 bg-amber-500/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/2"></div>
        <div class="absolute bottom-0 left-0 w-80 h-80 bg-orange-500/10 rounded-full blur-3xl translate-y-1/2 -translate-x-1/2"></div>

        {{-- Logo --}}
        <div class="relative z-10">
            <a href="{{ url('/') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center shadow-lg shadow-amber-500/30">
                    <svg class="w-5 h-5 text-gray-950" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
                <span class="text-lg font-extrabold text-white tracking-tight">{{ config('app.name', 'TraderMentor') }}</span>
            </a>
        </div>

        {{-- Hero copy --}}
        <div class="relative z-10 flex-1 flex flex-col justify-center py-12">
            <div class="inline-flex items-center gap-2 bg-amber-500/10 border border-amber-500/20 text-amber-400 text-xs font-semibold px-3 py-1.5 rounded-full mb-6 w-fit">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-400 animate-pulse"></span>
                Trusted by 10,000+ traders
            </div>
            <h2 class="text-4xl xl:text-5xl font-extrabold text-white leading-tight tracking-tight mb-5">
                Trade smarter.<br>
                <span class="bg-gradient-to-r from-amber-400 to-orange-500 bg-clip-text text-transparent">Profit more.</span>
            </h2>
            <p class="text-gray-400 text-lg leading-relaxed mb-10 max-w-sm">
                Join our community of professional traders and access proven strategies, live market analysis, and expert mentorship.
            </p>

            {{-- Feature bullets --}}
            <ul class="space-y-4">
                @foreach([
                    ['icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'title' => 'Expert Market Analysis', 'desc' => 'Daily signals and in-depth breakdowns'],
                    ['icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'title' => 'Premium Trading Articles', 'desc' => 'Strategies from professional traders'],
                    ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'title' => 'Active Community', 'desc' => 'Learn and grow with fellow traders'],
                ] as $feature)
                    <li class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-amber-500/10 border border-amber-500/20 flex items-center justify-center flex-shrink-0 mt-0.5">
                            <svg class="w-4 h-4 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $feature['icon'] }}"/>
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-white">{{ $feature['title'] }}</div>
                            <div class="text-xs text-gray-500">{{ $feature['desc'] }}</div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Bottom testimonial --}}
        <div class="relative z-10 p-5 rounded-2xl bg-white/5 border border-white/10">
            <div class="flex text-amber-400 text-sm mb-2">★★★★★</div>
            <p class="text-gray-300 text-sm leading-relaxed">"The strategies here transformed my trading. Consistent 3:1 R/R on every setup."</p>
            <div class="mt-3 flex items-center gap-2">
                <div class="w-7 h-7 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-xs font-bold text-gray-950">J</div>
                <div>
                    <div class="text-xs font-semibold text-white">James K.</div>
                    <div class="text-xs text-gray-500">Forex Trader, 3 years</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── RIGHT PANEL (form) ── --}}
    <div class="flex-1 flex flex-col">
        {{-- Top bar --}}
        <div class="flex items-center justify-between px-6 sm:px-10 pt-6">
            {{-- Mobile logo --}}
            <a href="{{ url('/') }}" class="flex items-center gap-2 lg:hidden">
                <div class="w-8 h-8 rounded-lg bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center">
                    <svg class="w-4 h-4 text-gray-950" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
                <span class="text-sm font-extrabold text-gray-900 dark:text-white">{{ config('app.name', 'TraderMentor') }}</span>
            </a>
            <div class="hidden lg:block"></div>

            {{-- Theme toggle --}}
            <button @click="$store.theme.toggle()"
                    class="p-2 rounded-lg text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800 transition-colors"
                    :title="$store.theme.dark ? 'Switch to light mode' : 'Switch to dark mode'">
                {{-- Sun (shown in dark mode) --}}
                <svg class="hidden dark:block w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707M17.657 17.657l-.707-.707M6.343 6.343l-.707-.707M12 8a4 4 0 100 8 4 4 0 000-8z"/>
                </svg>
                {{-- Moon (shown in light mode) --}}
                <svg class="block dark:hidden w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                </svg>
            </button>
        </div>

        {{-- Form slot --}}
        <div class="flex-1 flex items-center justify-center px-6 sm:px-10 py-10">
            <div class="w-full max-w-md">
                {{ $slot }}
            </div>
        </div>

        {{-- Footer --}}
        <div class="px-6 sm:px-10 pb-6 text-center text-xs text-gray-400 dark:text-gray-600">
            &copy; {{ date('Y') }} {{ config('app.name', 'TraderMentor') }}. All rights reserved.
        </div>
    </div>

</div>
</body>
</html>
