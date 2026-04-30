{{-- HOME PAGE --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>TraderMentor — Master the Markets</title>
    <meta name="description" content="Learn professional trading strategies from an expert mentor. Free and premium articles, live analysis, and a community of serious traders.">
    {{-- FOUC prevention: set dark class before CSS loads --}}
    <script>(function(){if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark');}})()</script>
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet"></noscript>
    @themeVite(['themes/TraderMentor/assets/css/app.css', 'themes/TraderMentor/assets/js/app.js'])
    @php
        $iconPath = app(\App\Core\ThemeManager::class)->getSetting('trader-mentor', 'icon_path');
        $iconUrl  = $iconPath ? \Illuminate\Support\Facades\Storage::disk('public')->url($iconPath) : null;
    @endphp
    @if ($iconUrl ?? false)
        <link rel="icon" href="{{ $iconUrl }}">
    @endif
    <x-analytics-head />
</head>
<body class="font-sans antialiased bg-white text-gray-900 dark:bg-gray-950 dark:text-gray-100 overflow-x-hidden">
<x-analytics-body />

{{-- NAVIGATION --}}
@include('layouts.navigation')

{{-- =========================================================
     HERO
     ========================================================= --}}
<section class="relative min-h-screen flex items-center pt-16 overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-slate-50 via-white to-slate-100 dark:from-gray-950 dark:via-gray-900 dark:to-gray-950"></div>
    <div class="absolute top-1/4 -left-32 w-96 h-96 bg-amber-400/8 dark:bg-amber-500/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-1/3 -right-32 w-80 h-80 bg-orange-400/8 dark:bg-orange-600/10 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute inset-0 bg-grid-light dark:bg-grid-dark pointer-events-none"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full border border-amber-500/30 bg-amber-500/5 text-amber-600 dark:text-amber-400 text-xs font-semibold tracking-wider uppercase mb-6">
                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 dark:bg-amber-400 animate-pulse"></span>
                Trusted by 2,000+ traders
            </div>

            <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold leading-tight tracking-tight mb-6">
                Trade with
                <span class="relative inline-block">
                    <span class="relative z-10 bg-gradient-to-r from-amber-500 to-orange-500 dark:from-amber-400 dark:to-orange-500 bg-clip-text text-transparent">
                        clarity.
                    </span>
                    <span class="absolute -bottom-1 left-0 right-0 h-0.5 bg-gradient-to-r from-amber-500 to-orange-500 opacity-40 rounded-full"></span>
                </span>
                <br>Profit with confidence.
            </h1>

            <p class="text-xl text-gray-500 dark:text-gray-400 leading-relaxed mb-10 max-w-2xl">
                Gain an edge in the markets with professional analysis, battle-tested strategies,
                and mentorship from a trader with over a decade of experience.
            </p>

            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                @auth
                    @if (Route::has('articles.index'))
                    <a href="{{ route('articles.index') }}"
                       class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl font-semibold text-gray-950 bg-gradient-to-r from-amber-400 to-orange-500 hover:from-amber-300 hover:to-orange-400 shadow-xl shadow-amber-500/25 hover:shadow-amber-500/40 transition-all duration-200 text-base">
                        Browse Articles
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    @endif
                @else
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl font-semibold text-gray-950 bg-gradient-to-r from-amber-400 to-orange-500 hover:from-amber-300 hover:to-orange-400 shadow-xl shadow-amber-500/25 hover:shadow-amber-500/40 transition-all duration-200 text-base">
                        Start Learning Free
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    @if (Route::has('articles.index'))
                    <a href="{{ route('articles.index') }}"
                       class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl font-semibold text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-white/10 hover:border-gray-300 dark:hover:border-white/20 hover:text-gray-900 dark:hover:text-white hover:bg-gray-50 dark:hover:bg-white/5 transition-all duration-200 text-base">
                        View Articles
                    </a>
                    @endif
                @endauth
            </div>

            <div class="flex items-center gap-6 mt-12 pt-8 border-t border-gray-100 dark:border-white/5">
                <div class="flex -space-x-2">
                    @foreach(['B','J','A','R','T'] as $initial)
                        <span class="w-8 h-8 rounded-full border-2 border-white dark:border-gray-950 bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-xs font-bold text-gray-950">{{ $initial }}</span>
                    @endforeach
                </div>
                <div>
                    <div class="flex text-amber-500 dark:text-amber-400 text-sm mb-0.5">★★★★★</div>
                    <p class="text-gray-500 dark:text-gray-400 text-sm">Loved by serious traders worldwide</p>
                </div>
            </div>
        </div>
    </div>

    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-1 text-gray-400 dark:text-gray-600 animate-bounce">
        <span class="text-xs tracking-widest uppercase">Scroll</span>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
    </div>
</section>

{{-- =========================================================
     STATS STRIP
     ========================================================= --}}
<section class="border-y border-gray-100 dark:border-white/5 bg-gray-50 dark:bg-gray-900">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <dl class="grid grid-cols-2 gap-8 sm:grid-cols-4">
            @foreach([
                ['10+', 'Years Experience'],
                ['2K+', 'Active Members'],
                ['150+', 'Articles Published'],
                ['89%', 'Win Rate Tracked'],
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
     FEATURES
     ========================================================= --}}
<section id="features" class="py-24 relative overflow-hidden bg-white dark:bg-gray-950">
    <div class="absolute top-0 right-0 w-96 h-96 bg-amber-400/5 dark:bg-amber-500/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-amber-600 dark:text-amber-400 text-sm font-semibold tracking-wider uppercase">What you get</span>
            <h2 class="mt-3 text-4xl font-extrabold text-gray-900 dark:text-white">Everything you need to succeed</h2>
            <p class="mt-4 text-gray-500 dark:text-gray-400 max-w-xl mx-auto">From beginner concepts to advanced institutional strategies — all in one place.</p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach([
                [
                    'icon' => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                    'title' => 'Market Analysis',
                    'desc' => 'Deep-dive breakdowns of Forex, crypto, and equities. Weekly setups, confluence zones, and clear trade plans.',
                    'badge' => 'Free',
                    'badge_class' => 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20',
                ],
                [
                    'icon' => 'M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253',
                    'title' => 'Premium Strategies',
                    'desc' => 'Exclusive institutional order-flow strategies, smart money concepts, and proprietary entry frameworks.',
                    'badge' => 'Premium',
                    'badge_class' => 'bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/20',
                ],
                [
                    'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z',
                    'title' => 'Community Access',
                    'desc' => 'Connect with fellow traders. Share setups, get feedback, and stay accountable with a focused community.',
                    'badge' => 'Members',
                    'badge_class' => 'bg-blue-50 text-blue-700 border border-blue-200 dark:bg-blue-500/10 dark:text-blue-400 dark:border-blue-500/20',
                ],
                [
                    'icon' => 'M13 10V3L4 14h7v7l9-11h-7z',
                    'title' => 'Live Trade Setups',
                    'desc' => 'Real-time alerts and annotated charts so you never miss a high-probability opportunity.',
                    'badge' => 'Premium',
                    'badge_class' => 'bg-amber-50 text-amber-700 border border-amber-200 dark:bg-amber-500/10 dark:text-amber-400 dark:border-amber-500/20',
                ],
                [
                    'icon' => 'M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z',
                    'title' => 'Mindset & Psychology',
                    'desc' => 'Understand the mental edge. Learn discipline, risk management, and how to handle drawdowns.',
                    'badge' => 'Free',
                    'badge_class' => 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20',
                ],
                [
                    'icon' => 'M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z',
                    'title' => 'Risk Management',
                    'desc' => 'Position sizing calculators, R:R frameworks, and complete trade journaling techniques.',
                    'badge' => 'Free',
                    'badge_class' => 'bg-emerald-50 text-emerald-700 border border-emerald-200 dark:bg-emerald-500/10 dark:text-emerald-400 dark:border-emerald-500/20',
                ],
            ] as $feature)
                <div class="group relative flex flex-col gap-4 p-6 rounded-2xl border border-gray-100 bg-gray-50 hover:bg-white hover:border-amber-200 hover:shadow-lg dark:border-white/5 dark:bg-gray-900 dark:hover:bg-gray-800 dark:hover:border-amber-500/20 transition-all duration-200 hover:-translate-y-0.5 dark:hover:shadow-black/20">
                    <div class="flex items-start justify-between">
                        <div class="flex items-center justify-center w-12 h-12 rounded-xl bg-amber-50 border border-amber-100 group-hover:border-amber-200 dark:bg-gradient-to-br dark:from-amber-400/20 dark:to-orange-500/10 dark:border-amber-500/10 dark:group-hover:border-amber-500/30 transition-colors">
                            <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="{{ $feature['icon'] }}"/>
                            </svg>
                        </div>
                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $feature['badge_class'] }}">{{ $feature['badge'] }}</span>
                    </div>
                    <div>
                        <h3 class="font-semibold text-gray-900 dark:text-white text-lg mb-2">{{ $feature['title'] }}</h3>
                        <p class="text-gray-500 dark:text-gray-400 text-sm leading-relaxed">{{ $feature['desc'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- =========================================================
     LATEST ARTICLES PREVIEW
     ========================================================= --}}
@if(($latestArticles ?? collect())->isNotEmpty() && Route::has('articles.index'))
<section class="py-24 border-t border-gray-100 dark:border-white/5 bg-gray-50 dark:bg-gradient-to-b dark:from-transparent dark:to-gray-900/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-12">
            <div>
                <span class="text-amber-600 dark:text-amber-400 text-sm font-semibold tracking-wider uppercase">Latest</span>
                <h2 class="mt-2 text-3xl font-extrabold text-gray-900 dark:text-white">Fresh from the mentor</h2>
            </div>
            <a href="{{ route('articles.index') }}" class="hidden sm:inline-flex items-center gap-1.5 text-sm font-medium text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300 transition-colors">
                All Articles
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach(($latestArticles ?? collect()) as $article)
                <article class="group flex flex-col rounded-2xl border border-gray-100 bg-white shadow-sm hover:shadow-lg hover:border-amber-200 dark:border-white/5 dark:bg-gray-900 dark:hover:bg-gray-800 dark:hover:border-amber-500/20 overflow-hidden transition-all duration-200 hover:-translate-y-0.5">
                    <div class="flex flex-1 flex-col p-6">
                        <div class="flex items-center gap-2 mb-4">
                            @if($article->is_premium)
                                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 dark:bg-amber-500/10 dark:border-amber-500/20 dark:text-amber-400 text-xs font-semibold">
                                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                    Premium
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 dark:bg-emerald-500/10 dark:border-emerald-500/20 dark:text-emerald-400 text-xs font-semibold">Free</span>
                            @endif
                            @if($article->published_at)
                                <span class="text-xs text-gray-400 dark:text-gray-500">{{ $article->published_at->format('M j, Y') }}</span>
                            @endif
                        </div>

                        <h3 class="mb-3 text-lg font-semibold text-gray-900 dark:text-white leading-snug group-hover:text-amber-700 dark:group-hover:text-amber-100 transition-colors">
                            <a href="{{ route('articles.show', $article) }}">{{ $article->title }}</a>
                        </h3>

                        @if($article->excerpt)
                            <p class="flex-1 text-sm text-gray-500 dark:text-gray-400 leading-relaxed line-clamp-3">{{ $article->excerpt }}</p>
                        @endif

                        <div class="mt-6 flex items-center justify-between pt-4 border-t border-gray-100 dark:border-white/5">
                            <div class="flex items-center gap-2">
                                <span class="w-7 h-7 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-xs font-bold text-gray-950">
                                    {{ strtoupper(substr($article->author->name, 0, 1)) }}
                                </span>
                                <span class="text-xs text-gray-500 dark:text-gray-400">{{ $article->author->name }}</span>
                            </div>
                            <a href="{{ route('articles.show', $article) }}"
                               class="text-xs font-medium text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300 transition-colors flex items-center gap-1">
                                Read
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8 text-center sm:hidden">
            <a href="{{ route('articles.index') }}" class="inline-flex items-center gap-2 text-sm font-medium text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300 transition-colors">
                View all articles
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>
@endif

{{-- =========================================================
     TESTIMONIAL
     ========================================================= --}}
<section class="py-24 relative overflow-hidden border-t border-gray-100 dark:border-white/5 bg-white dark:bg-transparent">
    <div class="absolute inset-0 bg-gradient-to-br from-amber-50/50 via-transparent to-orange-50/30 dark:from-amber-500/5 dark:via-transparent dark:to-orange-600/5 pointer-events-none"></div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <svg class="w-10 h-10 text-amber-400 mx-auto mb-6 opacity-60" fill="currentColor" viewBox="0 0 24 24">
            <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
        </svg>
        <blockquote class="text-2xl sm:text-3xl font-medium text-gray-900 dark:text-white leading-relaxed mb-8">
            "I went from consistently losing money to hitting my profit targets every month. The structured approach and premium insights changed everything for me."
        </blockquote>
        <div class="flex items-center justify-center gap-3">
            <span class="w-10 h-10 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-sm font-bold text-gray-950">J</span>
            <div class="text-left">
                <div class="font-semibold text-gray-900 dark:text-white text-sm">James R.</div>
                <div class="text-gray-500 dark:text-gray-400 text-xs">Forex & Crypto Trader, Premium Member</div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     MEMBERSHIP CTA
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
                    <h2 class="text-3xl sm:text-4xl font-extrabold text-white mb-4">Ready to go premium?</h2>
                    <p class="text-orange-100 text-lg max-w-lg">
                        Unlock all strategies, live setups, and direct mentorship access.
                        One simple membership. No hidden fees.
                    </p>
                </div>
                <div class="flex flex-col sm:flex-row items-center gap-4 flex-shrink-0">
                    @auth
                        @if (Route::has('membership.show'))
                        <a href="{{ route('membership.show') }}"
                           class="inline-flex items-center gap-2 px-8 py-4 rounded-xl font-bold text-amber-600 bg-white hover:bg-orange-50 shadow-xl shadow-black/20 transition-all duration-200 text-base whitespace-nowrap">
                            View Membership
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
                <span class="font-bold text-gray-900 dark:text-white">TraderMentor</span>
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
                    @if (Route::has('dashboard'))
                    <a href="{{ route('dashboard') }}" class="hover:text-gray-900 dark:hover:text-gray-300 transition-colors">Dashboard</a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="hover:text-gray-900 dark:hover:text-gray-300 transition-colors">Log in</a>
                    <a href="{{ route('register') }}" class="hover:text-gray-900 dark:hover:text-gray-300 transition-colors">Register</a>
                @endauth
            </nav>
            <p class="text-xs text-gray-400 dark:text-gray-600">&copy; {{ date('Y') }} TraderMentor. All rights reserved.</p>
        </div>
    </div>
</footer>

</body>
</html>
