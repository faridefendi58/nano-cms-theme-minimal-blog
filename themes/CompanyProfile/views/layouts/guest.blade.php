<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }}</title>
    {{-- FOUC prevention --}}
    <script>(function(){if(localStorage.getItem('theme')==='dark'){document.documentElement.classList.add('dark');}})()</script>
    <link rel="preconnect" href="https://fonts.bunny.net" crossorigin>
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">
    @themeVite(['themes/CompanyProfile/assets/css/app.css', 'themes/CompanyProfile/assets/js/app.js'])
</head>
<body class="h-full font-sans antialiased bg-slate-50 dark:bg-gray-950" x-data>

<div class="min-h-screen flex">

    {{-- ── LEFT PANEL — branding column (hidden on mobile) ── --}}
    <div class="hidden lg:flex lg:w-5/12 xl:w-1/2 relative bg-blue-600 flex-col justify-between p-12 overflow-hidden flex-shrink-0">
        {{-- Background layers --}}
        <div class="absolute inset-0 bg-gradient-to-br from-blue-700 via-blue-600 to-sky-500"></div>
        <div class="absolute inset-0 bg-grid-dark opacity-[0.06]"></div>

        {{-- Decorative orbs --}}
        <div class="absolute -top-32 -right-32 w-96 h-96 bg-white/10 rounded-full blur-3xl pointer-events-none"></div>
        <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-blue-900/30 rounded-full blur-3xl pointer-events-none"></div>

        {{-- Logo --}}
        <div class="relative z-10">
            <a href="{{ url('/') }}" class="inline-flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-xl bg-white/20 backdrop-blur flex items-center justify-center shadow-lg border border-white/30">
                    <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>
                    </svg>
                </div>
                <span class="text-xl font-bold text-white tracking-tight">{{ config('app.name') }}</span>
            </a>
        </div>

        {{-- Central copy --}}
        <div class="relative z-10 flex-1 flex flex-col justify-center py-12">
            <div class="inline-flex items-center gap-2 bg-white/10 border border-white/20 text-white/90 text-xs font-semibold px-3 py-1.5 rounded-full mb-6 w-fit">
                <span class="w-1.5 h-1.5 rounded-full bg-sky-300 animate-pulse"></span>
                Trusted by 200+ companies
            </div>

            <h2 class="text-4xl xl:text-5xl font-extrabold text-white leading-tight tracking-tight mb-5">
                Solutions that<br>
                <span class="text-sky-200">move businesses</span><br>
                forward.
            </h2>

            <p class="text-blue-100 text-lg leading-relaxed mb-10 max-w-sm">
                We partner with ambitious companies to deliver strategy, technology,
                and design that creates lasting competitive advantage.
            </p>

            {{-- Feature list --}}
            <ul class="space-y-4">
                @foreach([
                    ['title' => 'Expert Strategy', 'desc' => 'Tailored roadmaps for your goals'],
                    ['title' => 'Agile Delivery',  'desc' => 'On time, on scope, on budget'],
                    ['title' => 'Long-term Partnership', 'desc' => 'We grow with your business'],
                ] as $item)
                    <li class="flex items-center gap-3">
                        <span class="w-5 h-5 rounded-full bg-sky-300/20 border border-sky-300/40 flex items-center justify-center flex-shrink-0">
                            <svg class="w-3 h-3 text-sky-200" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="3">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                            </svg>
                        </span>
                        <div>
                            <span class="text-sm font-semibold text-white">{{ $item['title'] }}</span>
                            <span class="text-sm text-blue-200"> — {{ $item['desc'] }}</span>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        {{-- Bottom social proof --}}
        <div class="relative z-10 p-5 rounded-2xl bg-white/10 border border-white/20">
            <div class="flex text-sky-300 text-sm mb-2">★★★★★</div>
            <p class="text-white/90 text-sm leading-relaxed">"They delivered a complete digital transformation in 6 months. Our revenue grew 40% in the first year."</p>
            <div class="mt-3 flex items-center gap-2">
                <div class="w-7 h-7 rounded-full bg-sky-300/20 border border-sky-300/30 flex items-center justify-center text-xs font-bold text-white">S</div>
                <div>
                    <div class="text-xs font-semibold text-white">Sarah M.</div>
                    <div class="text-xs text-blue-200">CEO, TechVentures Inc.</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── RIGHT PANEL — form column ── --}}
    <div class="flex-1 flex items-center justify-center p-6 sm:p-10 lg:p-16 bg-white dark:bg-gray-950">
        <div class="w-full max-w-sm">

            {{-- Mobile logo --}}
            <div class="lg:hidden mb-8 text-center">
                <a href="{{ url('/') }}" class="inline-flex items-center gap-2">
                    <div class="w-9 h-9 rounded-xl bg-blue-600 flex items-center justify-center shadow-lg">
                        <svg class="w-4.5 h-4.5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18m13.5-18v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5m3-6H15m-1.5 3H15m-1.5 3H15M9 21v-3.375c0-.621.504-1.125 1.125-1.125h3.75c.621 0 1.125.504 1.125 1.125V21"/>
                        </svg>
                    </div>
                    <span class="text-lg font-bold text-slate-900 dark:text-white">{{ config('app.name') }}</span>
                </a>
            </div>

            {{ $slot }}
        </div>
    </div>
</div>

<x-page-progress />
</body>
</html>
