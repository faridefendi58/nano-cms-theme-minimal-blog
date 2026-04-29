{{-- Custom About page for trader-mentor theme.
     This file (page-about.blade.php) takes priority over the DB "About Us" page entry.
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>About Us · {{ config('app.name') }}</title>
    <meta name="description" content="Learn about {{ config('app.name') }} — who we are, what we do, and why we are passionate about helping traders succeed.">
    <script>(function(){if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark');}})()</script>
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet"></noscript>
    @themeVite(['themes/trader-mentor/assets/css/app.css', 'themes/trader-mentor/assets/js/app.js'])
</head>
<body class="font-sans antialiased bg-white text-gray-900 dark:bg-gray-950 dark:text-gray-100 overflow-x-hidden">

@include('layouts.navigation')

{{-- =========================================================
     HERO
     ========================================================= --}}
<section class="relative min-h-[60vh] flex items-center pt-16 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-slate-50 via-white to-slate-100 dark:from-gray-950 dark:via-gray-900 dark:to-gray-950"></div>
    <div class="absolute top-1/4 -left-32 w-96 h-96 bg-amber-400/8 dark:bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/3 -right-32 w-80 h-80 bg-orange-400/8 dark:bg-orange-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute inset-0 bg-grid-light dark:bg-grid-dark pointer-events-none"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-amber-500/30 bg-amber-500/5 text-amber-600 dark:text-amber-400 text-xs font-semibold tracking-wider uppercase mb-6">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 dark:bg-amber-400 animate-pulse"></span>
                Our Story
            </div>
            <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold leading-tight tracking-tight mb-6">
                About
                <span class="relative inline-block">
                    <span class="relative z-10 bg-gradient-to-r from-amber-500 to-orange-500 dark:from-amber-400 dark:to-orange-500 bg-clip-text text-transparent">
                        {{ config('app.name') }}
                    </span>
                    <span class="absolute -bottom-1 left-0 right-0 h-0.5 bg-gradient-to-r from-amber-500 to-orange-500 opacity-40 rounded-full"></span>
                </span>
            </h1>
            <p class="text-xl text-gray-500 dark:text-gray-400 leading-relaxed max-w-2xl">
                We help traders of all levels cut through the noise, build real edge, and trade with
                the confidence that comes from genuine knowledge.
            </p>
        </div>
    </div>
</section>

{{-- =========================================================
     STATS STRIP
     ========================================================= --}}
<section class="border-y border-gray-100 dark:border-white/5 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <dl class="grid grid-cols-2 gap-8 sm:grid-cols-4">
            @foreach([
                ['10+',   'Years Experience'],
                ['2K+',   'Active Members'],
                ['500+',  'Articles Published'],
                ['100%',  'Practitioner-written'],
            ] as [$num, $label])
                <div class="text-center">
                    <dt class="text-3xl font-extrabold bg-gradient-to-r from-amber-500 to-orange-500 dark:from-amber-400 dark:to-orange-500 bg-clip-text text-transparent">{{ $num }}</dt>
                    <dd class="mt-1 text-sm text-gray-500 dark:text-gray-400 font-medium">{{ $label }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>

{{-- =========================================================
     MISSION
     ========================================================= --}}
<section class="py-24 relative overflow-hidden bg-white dark:bg-gray-950">
    <div class="absolute top-0 right-0 w-96 h-96 bg-amber-400/5 dark:bg-amber-500/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid gap-16 lg:grid-cols-2 items-center">
            <div>
                <span class="text-amber-600 dark:text-amber-400 text-sm font-semibold tracking-wider uppercase">Who we are</span>
                <h2 class="mt-3 text-4xl font-extrabold text-gray-900 dark:text-white mb-5">Our Mission</h2>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed mb-4">
                    {{ config('app.name') }} was founded on a simple belief: every serious trader deserves access to
                    professional-grade education without the gatekeeping and hype that plagues the industry.
                </p>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed mb-4">
                    We publish in-depth articles, market analysis, and strategy breakdowns written by
                    practitioners — people who trade their own capital every day.
                </p>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    Whether you are just starting out or refining an existing edge, you will find
                    content here that respects your intelligence and your time.
                </p>
            </div>
            <div class="grid grid-cols-2 gap-4">
                @foreach([
                    ['icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z', 'label' => 'Market Analysis'],
                    ['icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253', 'label' => 'Premium Strategies'],
                    ['icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z', 'label' => 'Community'],
                    ['icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z', 'label' => 'Risk Management'],
                ] as $card)
                <div class="group flex flex-col gap-3 p-5 rounded-2xl border border-gray-100 bg-gray-50 hover:bg-white hover:border-amber-200 hover:shadow-md dark:border-white/5 dark:bg-gray-900 dark:hover:bg-gray-800 dark:hover:border-amber-500/20 transition-all duration-200">
                    <div class="flex items-center justify-center w-10 h-10 rounded-xl bg-amber-50 border border-amber-100 dark:bg-amber-500/10 dark:border-amber-500/10">
                        <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $card['icon'] }}"/>
                        </svg>
                    </div>
                    <p class="text-sm font-semibold text-gray-700 dark:text-gray-300">{{ $card['label'] }}</p>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     VALUES
     ========================================================= --}}
<section class="py-24 border-t border-gray-100 dark:border-white/5 bg-gray-50 dark:bg-gradient-to-b dark:from-transparent dark:to-gray-900/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-amber-600 dark:text-amber-400 text-sm font-semibold tracking-wider uppercase">What we stand for</span>
            <h2 class="mt-3 text-4xl font-extrabold text-gray-900 dark:text-white">Our Values</h2>
            <p class="mt-4 text-gray-500 dark:text-gray-400 max-w-xl mx-auto">The principles that guide every piece of content we publish.</p>
        </div>
        <div class="grid gap-6 sm:grid-cols-3">
            @foreach([
                [
                    'icon'  => 'M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z',
                    'title' => 'Honesty',
                    'desc'  => 'No pump-and-dump signals. No guaranteed-profits nonsense. We tell you what works, what doesn\'t, and why.',
                    'badge' => 'Integrity',
                ],
                [
                    'icon'  => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                    'title' => 'Education First',
                    'desc'  => 'Understanding why a trade works is more valuable than the trade itself. We prioritise depth over breadth.',
                    'badge' => 'Knowledge',
                ],
                [
                    'icon'  => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z',
                    'title' => 'Community',
                    'desc'  => 'Trading is lonely. We are building a community of serious, respectful traders who help each other grow.',
                    'badge' => 'Together',
                ],
            ] as $value)
            <div class="group relative flex flex-col gap-4 p-6 rounded-2xl border border-gray-100 bg-gray-50 hover:bg-white hover:border-amber-200 hover:shadow-lg dark:border-white/5 dark:bg-gray-900 dark:hover:bg-gray-800 dark:hover:border-amber-500/20 transition-all duration-200 hover:-translate-y-0.5 dark:hover:shadow-black/20">
                <div class="flex items-start justify-between">
                    <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-amber-50 border border-amber-100 group-hover:border-amber-200 dark:bg-gradient-to-br dark:from-amber-400/20 dark:to-orange-500/10 dark:border-amber-500/10 dark:group-hover:border-amber-500/30 transition-colors">
                        <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $value['icon'] }}"/>
                        </svg>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 dark:bg-amber-500/10 dark:border-amber-500/20 dark:text-amber-400 text-xs font-semibold">{{ $value['badge'] }}</span>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-900 dark:text-white text-lg mb-2">{{ $value['title'] }}</h3>
                    <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed">{{ $value['desc'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- =========================================================
     CTA
     ========================================================= --}}
<section class="py-24 border-t border-gray-100 dark:border-white/5 bg-gray-50 dark:bg-transparent">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="relative rounded-3xl overflow-hidden">
            <div class="absolute inset-0 bg-gradient-to-br from-amber-500 via-orange-500 to-orange-600"></div>
            <div class="absolute inset-0 bg-[linear-gradient(rgba(0,0,0,0.15)_1px,transparent_1px),linear-gradient(90deg,rgba(0,0,0,0.15)_1px,transparent_1px)] bg-[size:32px_32px]"></div>
            <div class="absolute top-0 right-0 w-64 h-64 bg-white/10 rounded-full blur-3xl -translate-y-1/2 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-48 h-48 bg-black/10 rounded-full blur-2xl translate-y-1/2 -translate-x-1/4"></div>

            <div class="relative z-10 flex flex-col lg:flex-row items-center justify-between gap-10 px-8 py-16 sm:px-16">
                <div class="text-center lg:text-left">
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-white mb-4">Ready to level up?</h2>
                    <p class="text-orange-100 text-lg max-w-lg">
                        Start with our free articles or unlock the full library with a premium membership.
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row items-center gap-4 flex-shrink-0">
                    @auth
                        @if (Route::has('articles.index'))
                        <a href="{{ route('articles.index') }}"
                           class="inline-flex items-center gap-2 px-8 py-4 rounded-xl font-bold text-amber-600 bg-white hover:bg-orange-50 shadow-xl shadow-black/20 transition-all duration-200 text-base whitespace-nowrap">
                            Browse Articles
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        @endif
                    @else
                        <a href="{{ route('register') }}"
                           class="inline-flex items-center gap-2 px-8 py-4 rounded-xl font-bold text-amber-600 bg-white hover:bg-orange-50 shadow-xl shadow-black/20 transition-all duration-200 text-base whitespace-nowrap">
                            Join Now
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                        @if (Route::has('articles.index'))
                        <a href="{{ route('articles.index') }}"
                           class="inline-flex items-center gap-2 px-8 py-4 rounded-xl font-bold text-white border-2 border-white/40 hover:border-white/60 hover:bg-white/10 transition-all duration-200 text-base whitespace-nowrap">
                            See Free Content
                        </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     FOOTER
     ========================================================= --}}
<footer class="border-t border-gray-100 dark:border-white/5 bg-gray-50 dark:bg-gray-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="flex flex-col sm:flex-row items-center justify-between gap-6">
            <div class="flex items-center gap-2">
                <span class="flex items-center justify-center w-7 h-7 rounded-lg bg-gradient-to-br from-amber-400 to-orange-500">
                    <svg class="w-3.5 h-3.5 text-gray-950" fill="currentColor" viewBox="0 0 24 24"><path d="M3 17l4-8 4 4 4-6 4 10H3z"/></svg>
                </span>
                <span class="font-bold text-gray-900 dark:text-white">{{ config('app.name') }}</span>
            </div>
            <nav class="flex flex-wrap items-center justify-center gap-6 text-sm text-gray-500 dark:text-gray-500">
                <a href="{{ url('/') }}" class="hover:text-gray-900 dark:hover:text-gray-300 transition-colors">Home</a>
                @if (Route::has('articles.index'))
                <a href="{{ route('articles.index') }}" class="hover:text-gray-900 dark:hover:text-gray-300 transition-colors">Articles</a>
                @endif
                @auth
                    @if (Route::has('membership.show'))
                    <a href="{{ route('membership.show') }}" class="hover:text-gray-900 dark:hover:text-gray-300 transition-colors">Membership</a>
                    @endif
                    <a href="{{ route('dashboard') }}" class="hover:text-gray-900 dark:hover:text-gray-300 transition-colors">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="hover:text-gray-900 dark:hover:text-gray-300 transition-colors">Log in</a>
                    <a href="{{ route('register') }}" class="hover:text-gray-900 dark:hover:text-gray-300 transition-colors">Register</a>
                @endauth
            </nav>
            <p class="text-xs text-gray-400 dark:text-gray-600">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
        </div>
    </div>
</footer>

</body>
</html>
