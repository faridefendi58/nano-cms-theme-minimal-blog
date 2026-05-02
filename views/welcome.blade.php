<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name') }} — Ideas worth reading</title>
    <meta name="description" content="Thoughtful articles on design, development, and everything in between.">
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
<body class="font-sans antialiased bg-white dark:bg-gray-950 text-gray-900 dark:text-gray-100 overflow-x-hidden" x-data>
    <x-analytics-body />

    @include('layouts.navigation')

    {{-- =========================================================
         HERO
         ========================================================= --}}
    <section class="relative pt-24 pb-32 overflow-hidden">

        {{-- Gradient mesh background --}}
        <div class="absolute inset-0 bg-gradient-to-br from-violet-50 via-white to-fuchsia-50 dark:from-gray-950 dark:via-gray-900 dark:to-violet-950/30"></div>

        {{-- Decorative blobs --}}
        <div class="absolute top-0 right-0 w-[700px] h-[700px] bg-violet-300/20 dark:bg-violet-600/10 rounded-full blur-3xl -translate-y-1/3 translate-x-1/3 pointer-events-none"></div>
        <div class="absolute bottom-0 left-0 w-[600px] h-[600px] bg-fuchsia-300/20 dark:bg-fuchsia-600/10 rounded-full blur-3xl translate-y-1/3 -translate-x-1/3 pointer-events-none"></div>
        <div class="absolute top-1/2 left-1/2 w-[400px] h-[400px] bg-purple-300/10 dark:bg-purple-600/5 rounded-full blur-3xl -translate-x-1/2 -translate-y-1/2 pointer-events-none"></div>

        {{-- Dot pattern --}}
        <div class="absolute inset-0 dot-grid-pattern opacity-30 dark:opacity-15 pointer-events-none"></div>

        <div class="relative z-10 max-w-5xl mx-auto px-4 sm:px-6">

            {{-- Pill badge --}}
            <div class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-violet-200 dark:border-violet-500/30 bg-violet-50/80 dark:bg-violet-500/10 text-violet-700 dark:text-violet-300 text-xs font-semibold tracking-wide mb-8">
                <span class="w-1.5 h-1.5 rounded-full bg-violet-500 animate-pulse"></span>
                Fresh ideas, published regularly
            </div>

            {{-- Headline --}}
            <h1 class="text-5xl sm:text-6xl lg:text-7xl font-extrabold leading-[1.07] tracking-tight mb-6 max-w-3xl">
                Ideas worth
                <span class="gradient-text"> reading.</span>
            </h1>

            <p class="text-xl text-gray-500 dark:text-gray-400 leading-relaxed mb-10 max-w-xl">
                Thoughtful articles on design, development, and everything in between.
                Written for curious minds who love to learn.
            </p>

            {{-- CTA buttons --}}
            <div class="flex flex-col sm:flex-row items-start gap-4">
                @auth
                    @if (Route::has('articles.index'))
                        <a href="{{ route('articles.index') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full font-semibold text-white bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:opacity-90 transition-opacity shadow-xl shadow-violet-500/30">
                            Browse all articles
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    @endif
                @else
                    <a href="{{ route('register') }}"
                       class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full font-semibold text-white bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:opacity-90 transition-opacity shadow-xl shadow-violet-500/30">
                        Start reading free
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                    @if (Route::has('articles.index'))
                        <a href="{{ route('articles.index') }}"
                           class="inline-flex items-center gap-2 px-7 py-3.5 rounded-full font-semibold text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-white/10 hover:border-violet-300 dark:hover:border-violet-500/50 hover:text-violet-600 dark:hover:text-violet-400 transition-colors bg-white/50 dark:bg-white/5 backdrop-blur-sm">
                            Explore articles
                        </a>
                    @endif
                @endauth
            </div>

            {{-- Social proof strip --}}
            <div class="mt-14 pt-8 border-t border-gray-100 dark:border-white/5 flex items-center gap-8">
                <div class="flex -space-x-2.5">
                    @foreach(['V','P','F','M','A'] as $i => $initial)
                        @php $colors = ['from-violet-400 to-violet-600','from-purple-400 to-purple-600','from-fuchsia-400 to-fuchsia-600','from-pink-400 to-pink-600','from-indigo-400 to-indigo-600']; @endphp
                        <span class="w-9 h-9 rounded-full border-2 border-white dark:border-gray-950 bg-gradient-to-br {{ $colors[$i] }} flex items-center justify-center text-xs font-bold text-white">{{ $initial }}</span>
                    @endforeach
                </div>
                <div>
                    <div class="flex text-violet-500 dark:text-violet-400 text-sm mb-0.5">★★★★★</div>
                    <p class="text-gray-400 dark:text-gray-500 text-sm">Loved by readers worldwide</p>
                </div>
            </div>

        </div>
    </section>

    {{-- =========================================================
         LATEST ARTICLES
         ========================================================= --}}
    @php $articles = $latestArticles ?? collect(); @endphp

    @if ($articles->isNotEmpty())
        <section class="max-w-5xl mx-auto px-4 sm:px-6 pb-24">

            <div class="flex items-end justify-between mb-10">
                <div>
                    <h2 class="text-2xl font-extrabold text-gray-900 dark:text-gray-100">Latest articles</h2>
                    <p class="text-sm text-gray-400 mt-1">The most recent posts from the blog</p>
                </div>
                @if (Route::has('articles.index'))
                    <a href="{{ route('articles.index') }}"
                       class="text-sm font-semibold text-violet-600 dark:text-violet-400 hover:text-violet-700 dark:hover:text-violet-300 transition-colors flex items-center gap-1 shrink-0">
                        View all
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                    </a>
                @endif
            </div>

            <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($articles as $article)
                    <a href="{{ route('articles.show', $article->slug) }}"
                       class="group flex flex-col bg-white dark:bg-gray-900 rounded-2xl p-6 ring-1 ring-gray-200 dark:ring-white/10 hover:ring-violet-300 dark:hover:ring-violet-500/50 hover:shadow-lg hover:shadow-violet-500/10 transition-all duration-200 hover:-translate-y-1">

                        {{-- Badge --}}
                        @if ($article->is_premium)
                            <span class="self-start mb-4 rounded-full px-2.5 py-1 text-xs font-semibold bg-gradient-to-r from-violet-500 to-fuchsia-500 text-white shadow-sm shadow-violet-500/30">
                                ✦ Premium
                            </span>
                        @else
                            <span class="self-start mb-4 rounded-full px-2.5 py-1 text-xs font-semibold bg-gray-100 dark:bg-white/10 text-gray-500 dark:text-gray-400">
                                Free
                            </span>
                        @endif

                        <h3 class="text-base font-bold text-gray-900 dark:text-gray-100 group-hover:text-violet-600 dark:group-hover:text-violet-400 leading-snug mb-2 transition-colors">
                            {{ $article->title }}
                        </h3>

                        @if ($article->excerpt)
                            <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-3 leading-relaxed flex-1 mb-4">
                                {{ $article->excerpt }}
                            </p>
                        @else
                            <div class="flex-1 mb-4"></div>
                        @endif

                        <div class="flex items-center gap-2 text-xs text-gray-400 pt-4 border-t border-gray-100 dark:border-white/5">
                            <span class="w-5 h-5 rounded-full bg-gradient-to-br from-violet-400 to-fuchsia-500 flex items-center justify-center text-white font-bold text-[10px] shrink-0">
                                {{ strtoupper(substr($article->author->name, 0, 1)) }}
                            </span>
                            <span class="font-medium text-gray-600 dark:text-gray-300 truncate">{{ $article->author->name }}</span>
                            <span class="shrink-0">·</span>
                            <time class="shrink-0">{{ $article->published_at?->format('M j, Y') }}</time>
                        </div>
                    </a>
                @endforeach
            </div>

        </section>
    @else
        <section class="max-w-5xl mx-auto px-4 sm:px-6 pb-24">
            <div class="rounded-2xl bg-gradient-to-br from-violet-50 to-fuchsia-50 dark:from-violet-950/20 dark:to-fuchsia-950/20 border border-violet-100 dark:border-violet-500/20 p-16 text-center">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-violet-500 to-fuchsia-500 flex items-center justify-center text-xl mx-auto mb-4">✦</div>
                <p class="text-gray-500 dark:text-gray-400 text-sm">No articles published yet. Check back soon!</p>
            </div>
        </section>
    @endif

    {{-- Footer --}}
    <footer>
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
