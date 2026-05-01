{{-- COMPANY PROFILE — HOMEPAGE --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} — Building What Matters</title>
    <meta name="description" content="We partner with ambitious companies to deliver strategy, technology, and design that creates lasting competitive advantage.">
    <script>(function(){if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark');}})()</script>
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <noscript><link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800,900&display=swap" rel="stylesheet"></noscript>
    @themeVite(['themes/CompanyProfile/assets/css/app.css', 'themes/CompanyProfile/assets/js/app.js'])
    @php
        $iconPath = app(\App\Core\ThemeManager::class)->getSetting('company-profile', 'icon_path');
        $iconUrl  = $iconPath ? \Illuminate\Support\Facades\Storage::disk('public')->url($iconPath) : null;
    @endphp
    @if ($iconUrl)
        <link rel="icon" href="{{ $iconUrl }}">
    @endif
    <x-analytics-head />
</head>
<body class="font-sans antialiased bg-white text-slate-900 dark:bg-gray-950 dark:text-slate-100 overflow-x-hidden" x-data>
<x-analytics-body />

@include('layouts.navigation')


{{-- =================================================================
     § 1 · HERO
     ================================================================= --}}
<section class="relative min-h-screen flex items-center pt-16 overflow-hidden">

    {{-- Background --}}
    <div class="absolute inset-0 bg-gradient-to-br from-slate-50 via-white to-blue-50/50 dark:from-gray-950 dark:via-gray-900 dark:to-gray-950"></div>
    <div class="absolute inset-0 bg-grid-light dark:bg-grid-dark pointer-events-none"></div>
    <div class="absolute top-1/4 -right-40 w-[600px] h-[600px] bg-blue-400/8 dark:bg-blue-500/8 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 -left-40 w-[500px] h-[500px] bg-sky-400/6 dark:bg-sky-500/6 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 w-full py-20 lg:py-28">
        <div class="grid lg:grid-cols-12 gap-12 lg:gap-8 items-center">

            {{-- Left: copy --}}
            <div class="lg:col-span-6 xl:col-span-6">

                <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-blue-200 dark:border-blue-500/30 bg-blue-50 dark:bg-blue-500/10 text-blue-700 dark:text-blue-300 text-xs font-semibold tracking-wide mb-7">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500 animate-pulse"></span>
                    Trusted by 200+ companies worldwide
                </div>

                <h1 class="text-5xl sm:text-6xl lg:text-6xl xl:text-7xl font-extrabold leading-[1.06] tracking-tight mb-6 text-slate-900 dark:text-white">
                    We build
                    <span class="relative inline-block">
                        <span class="gradient-text">solutions</span>
                        <span class="absolute -bottom-1 left-0 right-0 h-0.5 bg-gradient-to-r from-blue-600 to-sky-400 opacity-40 rounded-full"></span>
                    </span><br>
                    that drive growth.
                </h1>

                <p class="text-lg sm:text-xl text-slate-500 dark:text-slate-400 leading-relaxed mb-10 max-w-lg">
                    Strategy, technology, and design working in lockstep. We partner with
                    ambitious businesses to create outcomes that last.
                </p>

                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4 mb-12">
                    <a href="{{ url('/#contact') }}"
                       class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl font-semibold text-white bg-blue-600 hover:bg-blue-700 shadow-xl shadow-blue-500/25 hover:shadow-blue-500/40 transition-all duration-200 text-base">
                        Get a Free Consultation
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    <a href="{{ url('/#services') }}"
                       class="inline-flex items-center gap-2 px-7 py-3.5 rounded-xl font-semibold text-slate-700 dark:text-slate-300 border border-slate-200 dark:border-white/10 hover:border-slate-300 dark:hover:border-white/20 hover:bg-slate-50 dark:hover:bg-white/5 transition-all duration-200 text-base">
                        Our Services
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
                    </a>
                </div>

                {{-- Social proof row --}}
                <div class="flex items-center gap-5 pt-8 border-t border-slate-100 dark:border-white/5">
                    <div class="flex -space-x-2">
                        @foreach(['A','B','C','D','E'] as $initial)
                            <span class="w-9 h-9 rounded-full border-2 border-white dark:border-gray-950 bg-gradient-to-br from-blue-500 to-sky-400 flex items-center justify-center text-xs font-bold text-white">{{ $initial }}</span>
                        @endforeach
                    </div>
                    <div>
                        <div class="flex text-amber-400 dark:text-amber-300 text-sm mb-0.5">★★★★★</div>
                        <p class="text-slate-500 dark:text-slate-400 text-sm">4.9/5 from 200+ client reviews</p>
                    </div>
                </div>
            </div>

            {{-- Right: decorative UI card --}}
            <div class="lg:col-span-6 xl:col-span-6 flex justify-center lg:justify-end">
                <div class="relative w-full max-w-sm lg:max-w-md">

                    {{-- Main card --}}
                    <div class="relative rounded-2xl bg-white dark:bg-gray-800/80 shadow-2xl shadow-slate-200/60 dark:shadow-black/40 border border-slate-100 dark:border-white/10 p-6 backdrop-blur">

                        {{-- Window chrome --}}
                        <div class="flex items-center gap-1.5 mb-5">
                            <span class="w-3 h-3 rounded-full bg-red-400/70"></span>
                            <span class="w-3 h-3 rounded-full bg-amber-400/70"></span>
                            <span class="w-3 h-3 rounded-full bg-emerald-400/70"></span>
                            <span class="ml-auto text-xs text-slate-400 dark:text-slate-500">Q4 Performance</span>
                        </div>

                        {{-- Metric grid --}}
                        <div class="grid grid-cols-2 gap-3 mb-5">
                            <div class="bg-blue-50 dark:bg-blue-500/10 rounded-xl p-4">
                                <p class="text-xs text-blue-500 dark:text-blue-400 font-semibold mb-1 uppercase tracking-wide">Revenue</p>
                                <p class="text-2xl font-extrabold text-blue-700 dark:text-blue-300">$2.4M</p>
                                <p class="text-xs text-emerald-600 dark:text-emerald-400 font-medium mt-1 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                                    24% vs Q3
                                </p>
                            </div>
                            <div class="bg-emerald-50 dark:bg-emerald-500/10 rounded-xl p-4">
                                <p class="text-xs text-emerald-600 dark:text-emerald-400 font-semibold mb-1 uppercase tracking-wide">Clients</p>
                                <p class="text-2xl font-extrabold text-emerald-700 dark:text-emerald-300">142</p>
                                <p class="text-xs text-emerald-600 dark:text-emerald-400 font-medium mt-1 flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
                                    12 new this month
                                </p>
                            </div>
                        </div>

                        {{-- Mini bar chart --}}
                        <div class="mb-5">
                            <div class="flex items-center justify-between text-xs text-slate-400 dark:text-slate-500 mb-2">
                                <span class="font-medium">Monthly Growth</span>
                                <span class="text-emerald-500 font-semibold">+18%</span>
                            </div>
                            <div class="flex items-end gap-1.5 h-14">
                                @foreach([35, 55, 42, 68, 52, 78, 65, 85, 71, 90, 82, 95] as $height)
                                    <div class="flex-1 rounded-t transition-all duration-500
                                        @if($height > 75) bg-blue-500 dark:bg-blue-400
                                        @elseif($height > 55) bg-blue-300 dark:bg-blue-600
                                        @else bg-blue-100 dark:bg-blue-800/60
                                        @endif"
                                         style="height: {{ $height }}%">
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        {{-- Progress row --}}
                        <div class="space-y-3">
                            @foreach([
                                ['label' => 'Projects on track', 'pct' => 94, 'color' => 'bg-emerald-500'],
                                ['label' => 'Client satisfaction', 'pct' => 98, 'color' => 'bg-blue-500'],
                                ['label' => 'Budget utilization', 'pct' => 78, 'color' => 'bg-sky-400'],
                            ] as $row)
                                <div>
                                    <div class="flex justify-between text-xs text-slate-500 dark:text-slate-400 mb-1">
                                        <span>{{ $row['label'] }}</span>
                                        <span class="font-semibold text-slate-700 dark:text-slate-300">{{ $row['pct'] }}%</span>
                                    </div>
                                    <div class="h-1.5 bg-slate-100 dark:bg-white/5 rounded-full overflow-hidden">
                                        <div class="{{ $row['color'] }} h-full rounded-full" style="width: {{ $row['pct'] }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    {{-- Floating badge: delivered --}}
                    <div class="absolute -bottom-5 -left-5 bg-white dark:bg-gray-800 rounded-xl shadow-xl shadow-slate-200/60 dark:shadow-black/40 border border-slate-100 dark:border-white/10 p-3.5 flex items-center gap-3">
                        <span class="w-9 h-9 rounded-lg bg-emerald-100 dark:bg-emerald-500/15 flex items-center justify-center flex-shrink-0">
                            <svg class="w-5 h-5 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        <div>
                            <p class="text-xs font-bold text-slate-900 dark:text-white">Delivered on time</p>
                            <p class="text-xs text-slate-400">98% of all projects</p>
                        </div>
                    </div>

                    {{-- Floating badge: rating --}}
                    <div class="absolute -top-4 -right-4 bg-white dark:bg-gray-800 rounded-xl shadow-xl shadow-slate-200/60 dark:shadow-black/40 border border-slate-100 dark:border-white/10 px-4 py-3">
                        <div class="flex text-amber-400 text-sm mb-0.5">★★★★★</div>
                        <p class="text-xs font-bold text-slate-900 dark:text-white">Top Rated Agency</p>
                        <p class="text-xs text-slate-400">200+ 5-star reviews</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Scroll indicator --}}
    <div class="absolute bottom-8 left-1/2 -translate-x-1/2 flex flex-col items-center gap-1 text-slate-400 dark:text-slate-600 animate-bounce">
        <span class="text-xs tracking-widest uppercase font-medium">Scroll</span>
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/></svg>
    </div>
</section>


{{-- =================================================================
     § 2 · TRUSTED BY (logo strip)
     ================================================================= --}}
<section class="border-y border-slate-100 dark:border-white/5 bg-slate-50 dark:bg-gray-900/50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <p class="text-center text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-8">
            Trusted by leading companies
        </p>
        <div class="flex flex-wrap items-center justify-center gap-x-12 gap-y-6 opacity-50 dark:opacity-30">
            @foreach(['Acme Corp', 'Globex', 'Initech', 'Umbrella Co', 'Soylent Inc', 'Hooli'] as $brand)
                <span class="text-slate-700 dark:text-slate-300 font-bold text-lg tracking-tight select-none">{{ $brand }}</span>
            @endforeach
        </div>
    </div>
</section>


{{-- =================================================================
     § 3 · STATS STRIP
     ================================================================= --}}
<section class="py-20 bg-white dark:bg-gray-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <dl class="grid grid-cols-2 lg:grid-cols-4 gap-8 lg:gap-4">
            @foreach([
                ['12+', 'Years of Experience',   'bg-blue-50 dark:bg-blue-500/10',   'text-blue-600 dark:text-blue-400'],
                ['200+', 'Projects Delivered',    'bg-sky-50 dark:bg-sky-500/10',     'text-sky-600 dark:text-sky-400'],
                ['98%', 'Client Satisfaction',    'bg-emerald-50 dark:bg-emerald-500/10', 'text-emerald-600 dark:text-emerald-400'],
                ['50+', 'Team Members',            'bg-indigo-50 dark:bg-indigo-500/10', 'text-indigo-600 dark:text-indigo-400'],
            ] as [$num, $label, $bg, $textColor])
                <div class="group text-center px-4 py-8 rounded-2xl {{ $bg }} border border-transparent hover:border-slate-100 dark:hover:border-white/5 transition-all">
                    <dt class="text-4xl xl:text-5xl font-extrabold {{ $textColor }} mb-2">{{ $num }}</dt>
                    <dd class="text-sm font-medium text-slate-500 dark:text-slate-400">{{ $label }}</dd>
                </div>
            @endforeach
        </dl>
    </div>
</section>


{{-- =================================================================
     § 4 · SERVICES
     ================================================================= --}}
<section id="services" class="py-24 bg-slate-50 dark:bg-gray-900/40 relative overflow-hidden">
    <div class="absolute top-0 left-1/2 -translate-x-1/2 w-[800px] h-[400px] bg-blue-400/4 dark:bg-blue-500/5 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Section header --}}
        <div class="text-center mb-16">
            <span class="text-blue-600 dark:text-blue-400 text-xs font-bold tracking-[0.2em] uppercase">What we do</span>
            <h2 class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">Services that drive results</h2>
            <p class="mt-4 text-lg text-slate-500 dark:text-slate-400 max-w-2xl mx-auto">
                From initial strategy through final delivery — we offer the full spectrum of capabilities your business needs to grow.
            </p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach([
                [
                    'icon'  => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                    'title' => 'Strategy & Consulting',
                    'desc'  => 'We analyze your market, identify growth opportunities, and create clear roadmaps that align leadership around a shared vision.',
                    'color' => 'bg-blue-50 dark:bg-blue-500/10 text-blue-600 dark:text-blue-400',
                    'badge' => 'Foundation',
                ],
                [
                    'icon'  => 'M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4',
                    'title' => 'Product Development',
                    'desc'  => 'Full-cycle software engineering — from architecture and API design through frontend delivery, QA, and production deployment.',
                    'color' => 'bg-indigo-50 dark:bg-indigo-500/10 text-indigo-600 dark:text-indigo-400',
                    'badge' => 'Core',
                ],
                [
                    'icon'  => 'M4 5a1 1 0 011-1h14a1 1 0 011 1v2a1 1 0 01-1 1H5a1 1 0 01-1-1V5zM4 13a1 1 0 011-1h6a1 1 0 011 1v6a1 1 0 01-1 1H5a1 1 0 01-1-1v-6zM16 13a1 1 0 011-1h2a1 1 0 011 1v6a1 1 0 01-1 1h-2a1 1 0 01-1-1v-6z',
                    'title' => 'UI/UX Design',
                    'desc'  => 'Research-driven interfaces that convert. We prototype fast, test with real users, and iterate until every interaction feels effortless.',
                    'color' => 'bg-pink-50 dark:bg-pink-500/10 text-pink-600 dark:text-pink-400',
                    'badge' => 'Design',
                ],
                [
                    'icon'  => 'M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z',
                    'title' => 'Data Analytics',
                    'desc'  => 'Turn raw data into decision-grade insight. We design dashboards, build pipelines, and implement BI solutions that leadership can act on.',
                    'color' => 'bg-sky-50 dark:bg-sky-500/10 text-sky-600 dark:text-sky-400',
                    'badge' => 'Intelligence',
                ],
                [
                    'icon'  => 'M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z',
                    'title' => 'Cloud & DevOps',
                    'desc'  => 'Modern infrastructure design on AWS, GCP, or Azure. CI/CD pipelines, auto-scaling, security hardening, and 24/7 monitoring.',
                    'color' => 'bg-cyan-50 dark:bg-cyan-500/10 text-cyan-600 dark:text-cyan-400',
                    'badge' => 'Infrastructure',
                ],
                [
                    'icon'  => 'M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z',
                    'title' => 'Digital Transformation',
                    'desc'  => 'End-to-end modernization of legacy systems, processes, and culture. We manage change so your team thrives through the transition.',
                    'color' => 'bg-violet-50 dark:bg-violet-500/10 text-violet-600 dark:text-violet-400',
                    'badge' => 'Transformation',
                ],
            ] as $service)
                <div class="group bg-white dark:bg-gray-800/60 rounded-2xl p-7 border border-slate-100 dark:border-white/8 hover:border-blue-100 dark:hover:border-blue-500/20 hover:shadow-xl hover:shadow-blue-500/5 dark:hover:shadow-black/30 transition-all duration-300">
                    <div class="flex items-start justify-between mb-5">
                        <div class="w-12 h-12 rounded-xl {{ $service['color'] }} flex items-center justify-center flex-shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $service['icon'] }}"/>
                            </svg>
                        </div>
                        <span class="text-xs font-semibold text-slate-400 dark:text-slate-500 border border-slate-200 dark:border-white/10 rounded-full px-2.5 py-1">{{ $service['badge'] }}</span>
                    </div>
                    <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-3">{{ $service['title'] }}</h3>
                    <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed mb-5">{{ $service['desc'] }}</p>
                    <span class="inline-flex items-center gap-1.5 text-sm font-semibold text-blue-600 dark:text-blue-400 group-hover:gap-2.5 transition-all">
                        Learn more
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </span>
                </div>
            @endforeach
        </div>
    </div>
</section>


{{-- =================================================================
     § 5 · ABOUT
     ================================================================= --}}
<section id="about" class="py-24 bg-white dark:bg-gray-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-16 lg:gap-20 items-center">

            {{-- Left: text --}}
            <div>
                <span class="text-blue-600 dark:text-blue-400 text-xs font-bold tracking-[0.2em] uppercase">About us</span>
                <h2 class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-snug mb-6">
                    A team that treats your<br>business like their own.
                </h2>
                <p class="text-lg text-slate-500 dark:text-slate-400 leading-relaxed mb-6">
                    Founded in 2012, we've grown from a small consultancy into a full-service digital partner
                    for companies across 30+ countries. Our obsession is simple: results that matter.
                </p>
                <p class="text-slate-500 dark:text-slate-400 leading-relaxed mb-8">
                    Every engagement starts with deep listening. We don't sell pre-packaged solutions —
                    we build custom strategies backed by data, experience, and a relentless focus on your goals.
                </p>

                <ul class="space-y-4 mb-10">
                    @foreach([
                        'ISO-certified delivery processes with full transparency',
                        'Dedicated account manager for every client relationship',
                        'Agile sprints with weekly progress reports and demos',
                        'Post-launch support and continuous improvement built in',
                    ] as $point)
                        <li class="flex items-start gap-3">
                            <span class="w-5 h-5 rounded-full bg-blue-100 dark:bg-blue-500/15 flex items-center justify-center flex-shrink-0 mt-0.5">
                                <svg class="w-3 h-3 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                                </svg>
                            </span>
                            <span class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed">{{ $point }}</span>
                        </li>
                    @endforeach
                </ul>

                <a href="{{ url('/#contact') }}"
                   class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-semibold text-white bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-500/20 hover:shadow-blue-500/30 transition-all">
                    Work With Us
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
            </div>

            {{-- Right: visual stats --}}
            <div class="relative">
                <div class="grid grid-cols-2 gap-4">
                    @foreach([
                        ['$50M+',  'Revenue generated for clients',  'bg-blue-600',              'text-white',              'text-blue-100'],
                        ['30+',    'Countries we\'ve worked in',     'bg-slate-900 dark:bg-gray-800', 'text-white',              'text-slate-400'],
                        ['99.9%',  'Uptime SLA on all deployments',  'bg-slate-50 dark:bg-gray-800',  'text-slate-900 dark:text-white', 'text-slate-500 dark:text-slate-400'],
                        ['48h',    'Average project kick-off time',  'bg-sky-500',               'text-white',              'text-sky-100'],
                    ] as [$num, $desc, $bg, $numColor, $descColor])
                        <div class="rounded-2xl {{ $bg }} p-7 flex flex-col gap-2">
                            <span class="text-3xl xl:text-4xl font-extrabold {{ $numColor }}">{{ $num }}</span>
                            <span class="text-sm {{ $descColor }} leading-snug">{{ $desc }}</span>
                        </div>
                    @endforeach
                </div>

                {{-- Decorative badge --}}
                <div class="absolute -bottom-4 left-1/2 -translate-x-1/2 bg-white dark:bg-gray-800 rounded-2xl shadow-xl shadow-slate-200/60 dark:shadow-black/40 border border-slate-100 dark:border-white/10 px-6 py-4 flex items-center gap-4 whitespace-nowrap">
                    <div class="w-10 h-10 rounded-xl bg-blue-50 dark:bg-blue-500/15 flex items-center justify-center">
                        <svg class="w-5 h-5 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-bold text-slate-900 dark:text-white">50+ Specialists</p>
                        <p class="text-xs text-slate-400">Strategy, Dev, Design & Data</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>


{{-- =================================================================
     § 6 · HOW WE WORK
     ================================================================= --}}
<section class="py-24 bg-slate-50 dark:bg-gray-900/40 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-blue-600 dark:text-blue-400 text-xs font-bold tracking-[0.2em] uppercase">Our process</span>
            <h2 class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">How we work</h2>
            <p class="mt-4 text-slate-500 dark:text-slate-400 max-w-xl mx-auto">
                A structured, transparent process that keeps you informed and in control at every stage.
            </p>
        </div>

        <div class="relative">
            {{-- Connector line (desktop) --}}
            <div class="hidden lg:block absolute top-12 left-[12.5%] right-[12.5%] h-px bg-gradient-to-r from-transparent via-blue-200 dark:via-blue-500/20 to-transparent"></div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach([
                    [
                        'step'  => '01',
                        'title' => 'Discovery',
                        'desc'  => 'We run structured workshops to map your goals, constraints, stakeholders, and success metrics.',
                        'icon'  => 'M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z',
                        'color' => 'bg-blue-600',
                    ],
                    [
                        'step'  => '02',
                        'title' => 'Strategy',
                        'desc'  => 'We design a custom roadmap with clear milestones, resource plan, and measurable KPIs.',
                        'icon'  => 'M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z',
                        'color' => 'bg-sky-500',
                    ],
                    [
                        'step'  => '03',
                        'title' => 'Delivery',
                        'desc'  => 'Agile sprints, weekly demos, continuous integration, and full visibility into progress.',
                        'icon'  => 'M13 10V3L4 14h7v7l9-11h-7z',
                        'color' => 'bg-indigo-600',
                    ],
                    [
                        'step'  => '04',
                        'title' => 'Growth',
                        'desc'  => 'Post-launch analytics, performance optimization, and a partnership that scales with you.',
                        'icon'  => 'M13 7h8m0 0v8m0-8l-8 8-4-4-6 6',
                        'color' => 'bg-emerald-600',
                    ],
                ] as $step)
                    <div class="flex flex-col items-center text-center">
                        {{-- Step circle --}}
                        <div class="relative mb-6">
                            <div class="w-24 h-24 rounded-2xl {{ $step['color'] }} flex items-center justify-center shadow-lg">
                                <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $step['icon'] }}"/>
                                </svg>
                            </div>
                            <span class="absolute -top-2 -right-2 w-7 h-7 rounded-full bg-white dark:bg-gray-900 border-2 border-slate-100 dark:border-white/10 flex items-center justify-center text-xs font-extrabold text-slate-500 dark:text-slate-400">
                                {{ $step['step'] }}
                            </span>
                        </div>
                        <h3 class="text-lg font-bold text-slate-900 dark:text-white mb-3">{{ $step['title'] }}</h3>
                        <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed max-w-xs">{{ $step['desc'] }}</p>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>


{{-- =================================================================
     § 7 · TESTIMONIALS
     ================================================================= --}}
<section class="py-24 bg-white dark:bg-gray-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-blue-600 dark:text-blue-400 text-xs font-bold tracking-[0.2em] uppercase">Client stories</span>
            <h2 class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">What our clients say</h2>
            <p class="mt-4 text-slate-500 dark:text-slate-400">
                Don't take our word for it — hear from the businesses we've helped grow.
            </p>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            @foreach([
                [
                    'quote'   => '"They completely transformed our digital presence. In 9 months we went from zero online revenue to $1.2M. The team was professional, communicative, and truly understood our goals."',
                    'name'    => 'Sarah Mitchell',
                    'role'    => 'CEO',
                    'company' => 'TechVentures Inc.',
                    'initial' => 'S',
                    'color'   => 'from-blue-500 to-sky-400',
                    'stars'   => 5,
                ],
                [
                    'quote'   => '"The strategy consulting phase alone was worth the investment. They identified three growth levers we had completely missed. Implementation was seamless and on schedule."',
                    'name'    => 'Marcus Chen',
                    'role'    => 'CTO',
                    'company' => 'Orbis Systems',
                    'initial' => 'M',
                    'color'   => 'from-indigo-500 to-blue-500',
                    'stars'   => 5,
                ],
                [
                    'quote'   => '"What sets them apart is their honesty. They told us upfront what was realistic, delivered exactly that, and then over-delivered on the support side. Rare in this industry."',
                    'name'    => 'Priya Rajan',
                    'role'    => 'VP Operations',
                    'company' => 'NovaBridge Group',
                    'initial' => 'P',
                    'color'   => 'from-sky-500 to-cyan-400',
                    'stars'   => 5,
                ],
            ] as $testimonial)
                <div class="flex flex-col rounded-2xl bg-slate-50 dark:bg-gray-800/60 border border-slate-100 dark:border-white/8 p-8 hover:border-blue-100 dark:hover:border-blue-500/20 hover:shadow-lg hover:shadow-blue-500/5 transition-all duration-300">
                    {{-- Stars --}}
                    <div class="flex text-amber-400 text-sm mb-5">
                        @for ($i = 0; $i < $testimonial['stars']; $i++)★@endfor
                    </div>

                    {{-- Quote mark --}}
                    <svg class="w-8 h-8 text-blue-100 dark:text-blue-500/20 mb-4 flex-shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M14.017 21v-7.391c0-5.704 3.731-9.57 8.983-10.609l.995 2.151c-2.432.917-3.995 3.638-3.995 5.849h4v10h-9.983zm-14.017 0v-7.391c0-5.704 3.748-9.57 9-10.609l.996 2.151c-2.433.917-3.996 3.638-3.996 5.849h3.983v10h-9.983z"/>
                    </svg>

                    <p class="text-slate-600 dark:text-slate-300 text-sm leading-relaxed italic flex-1 mb-6">
                        {{ $testimonial['quote'] }}
                    </p>

                    <div class="flex items-center gap-3 pt-5 border-t border-slate-100 dark:border-white/5">
                        <span class="w-10 h-10 rounded-full bg-gradient-to-br {{ $testimonial['color'] }} flex items-center justify-center text-sm font-bold text-white flex-shrink-0">
                            {{ $testimonial['initial'] }}
                        </span>
                        <div>
                            <p class="text-sm font-bold text-slate-900 dark:text-white">{{ $testimonial['name'] }}</p>
                            <p class="text-xs text-slate-400 dark:text-slate-500">{{ $testimonial['role'] }}, {{ $testimonial['company'] }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>


{{-- =================================================================
     § 8 · TEAM
     ================================================================= --}}
<section class="py-24 bg-slate-50 dark:bg-gray-900/40">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-16">
            <span class="text-blue-600 dark:text-blue-400 text-xs font-bold tracking-[0.2em] uppercase">Our team</span>
            <h2 class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">Meet the people behind the work</h2>
            <p class="mt-4 text-slate-500 dark:text-slate-400 max-w-xl mx-auto">
                Senior specialists who have built, scaled, and optimized products at companies of every size.
            </p>
        </div>

        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
            @foreach([
                ['initial' => 'JW', 'name' => 'James Whitfield',   'role' => 'Founder & CEO',        'color' => 'from-blue-500 to-sky-400',    'linkedin' => '#', 'twitter' => '#'],
                ['initial' => 'AK', 'name' => 'Amara Kovacs',      'role' => 'CTO',                  'color' => 'from-indigo-500 to-blue-500', 'linkedin' => '#', 'twitter' => '#'],
                ['initial' => 'TR', 'name' => 'Thomas Reynolds',   'role' => 'Head of Strategy',     'color' => 'from-sky-500 to-cyan-400',   'linkedin' => '#', 'twitter' => '#'],
                ['initial' => 'SP', 'name' => 'Sofia Park',        'role' => 'Lead Designer',        'color' => 'from-blue-600 to-indigo-500','linkedin' => '#', 'twitter' => '#'],
            ] as $member)
                <div class="group text-center bg-white dark:bg-gray-800/60 rounded-2xl p-8 border border-slate-100 dark:border-white/8 hover:border-blue-100 dark:hover:border-blue-500/20 hover:shadow-xl hover:shadow-blue-500/5 transition-all duration-300">
                    <div class="w-20 h-20 rounded-2xl bg-gradient-to-br {{ $member['color'] }} flex items-center justify-center text-white text-xl font-extrabold mx-auto mb-5 shadow-lg group-hover:-translate-y-1 transition-transform duration-300">
                        {{ $member['initial'] }}
                    </div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white mb-1">{{ $member['name'] }}</h3>
                    <p class="text-sm text-slate-400 dark:text-slate-500 mb-4">{{ $member['role'] }}</p>

                    {{-- Social links --}}
                    <div class="flex items-center justify-center gap-3">
                        <a href="{{ $member['linkedin'] }}"
                           class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-white/5 flex items-center justify-center text-slate-400 hover:bg-blue-50 dark:hover:bg-blue-500/10 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/>
                            </svg>
                        </a>
                        <a href="{{ $member['twitter'] }}"
                           class="w-8 h-8 rounded-lg bg-slate-100 dark:bg-white/5 flex items-center justify-center text-slate-400 hover:bg-sky-50 dark:hover:bg-sky-500/10 hover:text-sky-600 dark:hover:text-sky-400 transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.744l7.737-8.835L1.254 2.25H8.08l4.259 5.626zm-1.161 17.52h1.833L7.084 4.126H5.117z"/>
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>


{{-- =================================================================
     § 9 · BLOG PREVIEW (conditional — only shown when Blog plugin active)
     ================================================================= --}}
@if (Route::has('articles.index'))
@php
    $latestPosts = \Plugins\Blog\Models\Article::with('author')
        ->published()
        ->latest('published_at')
        ->limit(3)
        ->get();
@endphp
@if ($latestPosts->isNotEmpty())
<section class="py-24 bg-white dark:bg-gray-950">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between mb-14">
            <div>
                <span class="text-blue-600 dark:text-blue-400 text-xs font-bold tracking-[0.2em] uppercase">Insights</span>
                <h2 class="mt-3 text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">Latest from the blog</h2>
                <p class="mt-3 text-slate-500 dark:text-slate-400">Thinking and writing from our team.</p>
            </div>
            <a href="{{ route('articles.index') }}"
               class="hidden sm:inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl text-sm font-semibold text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-500/30 hover:bg-blue-50 dark:hover:bg-blue-500/10 transition-colors flex-shrink-0">
                All articles
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>

        <div class="grid gap-7 md:grid-cols-3">
            @foreach ($latestPosts as $post)
                <a href="{{ route('articles.show', $post->slug) }}"
                   class="group flex flex-col rounded-2xl bg-slate-50 dark:bg-gray-800/60 border border-slate-100 dark:border-white/8 overflow-hidden hover:border-blue-100 dark:hover:border-blue-500/20 hover:shadow-xl hover:shadow-blue-500/5 dark:hover:shadow-black/30 transition-all duration-300">

                    {{-- Colour band acts as image placeholder --}}
                    <div class="h-2 bg-gradient-to-r from-blue-500 to-sky-400 flex-shrink-0"></div>

                    <div class="flex flex-col flex-1 p-7">
                        {{-- Premium badge --}}
                        @if ($post->is_premium)
                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-blue-50 dark:bg-blue-500/10 border border-blue-200 dark:border-blue-500/20 text-blue-700 dark:text-blue-400 text-xs font-semibold mb-4 w-fit">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                Premium
                            </span>
                        @endif

                        <h3 class="text-base font-bold text-slate-900 dark:text-white mb-3 line-clamp-2 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors leading-snug">
                            {{ $post->title }}
                        </h3>
                        @if ($post->excerpt)
                            <p class="text-sm text-slate-500 dark:text-slate-400 leading-relaxed line-clamp-3 mb-5 flex-1">
                                {{ $post->excerpt }}
                            </p>
                        @else
                            <div class="flex-1"></div>
                        @endif

                        <div class="flex items-center justify-between pt-4 border-t border-slate-100 dark:border-white/5 mt-auto">
                            <div class="flex items-center gap-2">
                                <span class="w-7 h-7 rounded-full bg-gradient-to-br from-blue-500 to-sky-400 flex items-center justify-center text-xs font-bold text-white">
                                    {{ strtoupper(substr($post->author->name, 0, 1)) }}
                                </span>
                                <span class="text-xs font-medium text-slate-500 dark:text-slate-400">{{ $post->author->name }}</span>
                            </div>
                            @if ($post->published_at)
                                <time class="text-xs text-slate-400 dark:text-slate-500">{{ $post->published_at->format('M j, Y') }}</time>
                            @endif
                        </div>
                    </div>
                </a>
            @endforeach
        </div>

        <div class="mt-10 text-center sm:hidden">
            <a href="{{ route('articles.index') }}"
               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl text-sm font-semibold text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-500/30 hover:bg-blue-50 dark:hover:bg-blue-500/10 transition-colors">
                View all articles
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
            </a>
        </div>
    </div>
</section>
@endif
@endif


{{-- =================================================================
     § 10 · CTA BANNER
     ================================================================= --}}
<section id="contact" class="py-24 relative overflow-hidden">
    <div class="absolute inset-0 bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-700"></div>
    <div class="absolute inset-0 bg-grid-dark opacity-[0.07]"></div>
    <div class="absolute top-0 left-1/4 w-96 h-96 bg-white/5 rounded-full blur-3xl pointer-events-none"></div>
    <div class="absolute bottom-0 right-1/4 w-96 h-96 bg-blue-900/30 rounded-full blur-3xl pointer-events-none"></div>

    <div class="relative z-10 max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <span class="inline-flex items-center gap-2 bg-white/10 border border-white/20 text-white/90 text-xs font-semibold px-3.5 py-1.5 rounded-full mb-7">
            <span class="w-1.5 h-1.5 rounded-full bg-sky-300 animate-pulse"></span>
            Free consultation — no commitment
        </span>
        <h2 class="text-4xl sm:text-5xl font-extrabold text-white leading-tight tracking-tight mb-6">
            Ready to accelerate<br>your growth?
        </h2>
        <p class="text-blue-100 text-xl leading-relaxed mb-10 max-w-2xl mx-auto">
            Schedule a free 30-minute strategy call. We'll identify your biggest opportunities
            and outline exactly how we'd approach them — no sales pitch, just value.
        </p>

        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            @auth
                @if (Route::has('dashboard'))
                <a href="{{ route('dashboard') }}"
                   class="inline-flex items-center gap-2 px-8 py-4 rounded-xl font-semibold text-blue-700 bg-white hover:bg-blue-50 shadow-xl shadow-blue-900/20 transition-all text-base">
                    Go to Dashboard
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                @endif
            @else
                <a href="{{ route('register') }}"
                   class="inline-flex items-center gap-2 px-8 py-4 rounded-xl font-semibold text-blue-700 bg-white hover:bg-blue-50 shadow-xl shadow-blue-900/20 transition-all text-base">
                    Get a Free Consultation
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                </a>
                <a href="{{ route('login') }}"
                   class="inline-flex items-center gap-2 px-8 py-4 rounded-xl font-semibold text-white border border-white/30 hover:bg-white/10 transition-all text-base">
                    Log in
                </a>
            @endauth
        </div>

        <p class="mt-6 text-blue-200 text-sm">No credit card required · Respond within 24 hours</p>
    </div>
</section>


{{-- =================================================================
     § 11 · FOOTER
     ================================================================= --}}
<footer class="bg-slate-950 dark:bg-gray-950 text-slate-400">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-10">
        <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-10 mb-14">

            {{-- Brand --}}
            <div class="col-span-2 lg:col-span-2">
                <div class="flex items-center gap-2.5 mb-4">
                    <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-blue-600 shadow-md">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>
                        </svg>
                    </span>
                    <span class="font-bold text-white text-base">{{ config('app.name') }}</span>
                </div>
                <p class="text-sm leading-relaxed mb-6 max-w-xs">
                    We partner with ambitious businesses to deliver strategy, technology, and design that creates lasting competitive advantage.
                </p>
                {{-- Social --}}
                <div class="flex items-center gap-3">
                    @foreach([
                        ['label' => 'LinkedIn', 'icon' => 'M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433a2.062 2.062 0 01-2.063-2.065 2.064 2.064 0 112.063 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z'],
                        ['label' => 'Twitter / X', 'icon' => 'M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.744l7.737-8.835L1.254 2.25H8.08l4.259 5.626zm-1.161 17.52h1.833L7.084 4.126H5.117z'],
                    ] as $social)
                        <a href="#" aria-label="{{ $social['label'] }}"
                           class="w-9 h-9 rounded-lg bg-slate-800 dark:bg-white/5 hover:bg-blue-600 flex items-center justify-center text-slate-400 hover:text-white transition-all">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                                <path d="{{ $social['icon'] }}"/>
                            </svg>
                        </a>
                    @endforeach
                </div>
            </div>

            {{-- Services --}}
            <div>
                <h4 class="text-xs font-bold text-white uppercase tracking-widest mb-5">Services</h4>
                <ul class="space-y-3 text-sm">
                    @foreach(['Strategy & Consulting', 'Product Development', 'UI/UX Design', 'Data Analytics', 'Cloud & DevOps'] as $service)
                        <li><a href="{{ url('/#services') }}" class="hover:text-white transition-colors">{{ $service }}</a></li>
                    @endforeach
                </ul>
            </div>

            {{-- Company --}}
            <div>
                <h4 class="text-xs font-bold text-white uppercase tracking-widest mb-5">Company</h4>
                <ul class="space-y-3 text-sm">
                    <li><a href="{{ url('/#about') }}" class="hover:text-white transition-colors">About Us</a></li>
                    @if (Route::has('articles.index'))
                        <li><a href="{{ route('articles.index') }}" class="hover:text-white transition-colors">Blog</a></li>
                    @endif
                    <li><a href="{{ url('/pages/contact') }}" class="hover:text-white transition-colors">Contact</a></li>
                    <li><a href="{{ url('/pages/privacy-policy') }}" class="hover:text-white transition-colors">Privacy Policy</a></li>
                    @if (Route::has('dashboard'))
                    @auth
                        <li><a href="{{ route('dashboard') }}" class="hover:text-white transition-colors">Dashboard</a></li>
                    @endauth
                    @endif
                </ul>
            </div>

            {{-- Contact --}}
            <div>
                <h4 class="text-xs font-bold text-white uppercase tracking-widest mb-5">Contact</h4>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                        <a href="mailto:hello@example.com" class="hover:text-white transition-colors">hello@example.com</a>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <a href="tel:+15550000000" class="hover:text-white transition-colors">+1 (555) 000-0000</a>
                    </li>
                    <li class="flex items-start gap-2">
                        <svg class="w-4 h-4 mt-0.5 flex-shrink-0 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                        <span>123 Business Ave,<br>New York, NY 10001</span>
                    </li>
                </ul>
            </div>
        </div>

        {{-- Bottom bar --}}
        <div class="pt-8 border-t border-slate-800 dark:border-white/5 flex flex-col sm:flex-row items-center justify-between gap-4">
            <p class="text-xs text-slate-500">&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</p>
            <div class="flex items-center gap-4 text-xs">
                <a href="{{ url('/pages/privacy-policy') }}" class="hover:text-white transition-colors">Privacy Policy</a>
                <span class="text-slate-700">·</span>
                <a href="{{ url('/pages/contact') }}" class="hover:text-white transition-colors">Contact</a>
            </div>
        </div>
    </div>
</footer>

</body>
</html>
