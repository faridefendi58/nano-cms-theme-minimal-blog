<x-app-layout>

    {{-- Article header --}}
    <div class="bg-white dark:bg-gray-950 border-b border-slate-100 dark:border-white/5 pt-24 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2 text-xs text-slate-400 dark:text-slate-500 mb-6">
                <a href="{{ url('/') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Home</a>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <a href="{{ route('articles.index') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Blog</a>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-slate-600 dark:text-slate-300 truncate max-w-xs">{{ $article->title }}</span>
            </nav>

            {{-- Badges --}}
            <div class="flex items-center gap-2 mb-5">
                @if ($article->is_premium)
                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full bg-blue-50 dark:bg-blue-500/10 border border-blue-200 dark:border-blue-500/20 text-blue-700 dark:text-blue-400 text-xs font-semibold">
                        <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                        Premium
                    </span>
                @else
                    <span class="px-2.5 py-1 rounded-full bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 text-emerald-700 dark:text-emerald-400 text-xs font-semibold">Free</span>
                @endif
                @if ($article->category)
                    <span class="px-2.5 py-1 rounded-full border border-slate-200 dark:border-white/10 text-slate-500 dark:text-slate-400 text-xs font-medium">{{ $article->category->name }}</span>
                @endif
            </div>

            {{-- Title --}}
            <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-slate-900 dark:text-white leading-tight tracking-tight mb-6 max-w-4xl">
                {{ $article->title }}
            </h1>

            {{-- Meta --}}
            <div class="flex flex-wrap items-center gap-4 sm:gap-6 text-sm text-slate-500 dark:text-slate-400">
                <div class="flex items-center gap-2">
                    <span class="w-8 h-8 rounded-full bg-gradient-to-br from-blue-500 to-sky-400 flex items-center justify-center text-xs font-bold text-white flex-shrink-0">
                        {{ strtoupper(substr($article->author->name, 0, 1)) }}
                    </span>
                    <span class="font-semibold text-slate-700 dark:text-slate-300">{{ $article->author->name }}</span>
                </div>
                @if ($article->published_at)
                    <span class="flex items-center gap-1.5">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                        <time datetime="{{ $article->published_at->toDateString() }}">{{ $article->published_at->format('F j, Y') }}</time>
                    </span>
                @endif
                <span class="flex items-center gap-1.5">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    {{ max(1, (int) ceil(str_word_count(strip_tags($article->content)) / 200)) }} min read
                </span>
                @can('update', $article)
                    <a href="{{ route('admin.articles.edit', $article) }}"
                       class="inline-flex items-center gap-1.5 ml-auto text-xs font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 border border-blue-200 dark:border-blue-500/30 px-3 py-1.5 rounded-lg hover:bg-blue-50 dark:hover:bg-blue-500/10 transition-all">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        Edit Article
                    </a>
                @endcan
            </div>
        </div>
    </div>

    {{-- Main layout --}}
    <div class="bg-slate-50 dark:bg-gray-950 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
            <div class="flex flex-col lg:flex-row gap-10">

                {{-- ── ARTICLE CONTENT ── --}}
                <main class="flex-1 min-w-0">

                    {{-- Excerpt / lead --}}
                    @if ($article->excerpt)
                        <div class="mb-8 p-6 rounded-2xl border-l-4 border-blue-500 bg-blue-50 dark:bg-blue-500/5 dark:border-blue-500/50">
                            <p class="text-slate-700 dark:text-slate-300 text-lg leading-relaxed italic">{{ $article->excerpt }}</p>
                        </div>
                    @endif

                    {{-- Body --}}
                    <article
                        class="rounded-2xl bg-white dark:bg-gray-900 border border-slate-100 dark:border-white/8 shadow-sm p-8 lg:p-10 mb-8"
                        itemscope itemtype="https://schema.org/Article"
                    >
                        <meta itemprop="headline"       content="{{ $article->title }}">
                        <meta itemprop="datePublished"  content="{{ $article->published_at?->toISOString() }}">
                        <meta itemprop="author"         content="{{ $article->author->name }}">

                        @if ($article->locked ?? false)
                            {{-- Premium paywall --}}
                            <div class="relative">
                                <div class="article-body prose prose-slate dark:prose-invert max-w-none blur-sm select-none pointer-events-none" aria-hidden="true">
                                    {!! $article->content_preview !!}
                                </div>
                                <div class="absolute inset-0 flex items-end justify-center pb-4 bg-gradient-to-t from-white dark:from-gray-900 via-white/80 dark:via-gray-900/80 to-transparent rounded-xl">
                                    <div class="text-center px-8 py-8 rounded-2xl bg-white dark:bg-gray-900 border border-slate-100 dark:border-white/8 shadow-xl max-w-md w-full mx-4">
                                        <div class="w-12 h-12 rounded-xl bg-blue-50 dark:bg-blue-500/10 flex items-center justify-center mx-auto mb-4">
                                            <svg class="w-6 h-6 text-blue-600 dark:text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                                        </div>
                                        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white mb-2">Premium Content</h3>
                                        <p class="text-sm text-slate-500 dark:text-slate-400 mb-6">This article is available to premium members only. Unlock access to all premium articles today.</p>
                                        @if (Route::has('membership.plans'))
                                            <a href="{{ route('membership.plans') }}"
                                               class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-semibold text-white bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-500/20 transition-all w-full justify-center">
                                                Upgrade to Premium
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                                            </a>
                                        @else
                                            @guest
                                                <a href="{{ route('register') }}"
                                                   class="inline-flex items-center gap-2 px-6 py-3 rounded-xl font-semibold text-white bg-blue-600 hover:bg-blue-700 transition-all w-full justify-center">
                                                    Create an Account
                                                </a>
                                            @endguest
                                        @endif
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="article-body prose prose-slate dark:prose-invert prose-headings:font-extrabold prose-headings:tracking-tight prose-a:text-blue-600 dark:prose-a:text-blue-400 prose-a:no-underline hover:prose-a:underline max-w-none">
                                {!! $article->html_content !!}
                            </div>
                        @endif
                    </article>

                    {{-- Tags --}}
                    @if ($article->tags->isNotEmpty())
                        <div class="flex flex-wrap gap-2 mb-8">
                            @foreach ($article->tags as $tag)
                                <a href="{{ route('articles.index', ['tag' => $tag->slug]) }}"
                                   class="px-3.5 py-1.5 rounded-full text-xs font-semibold border border-slate-200 dark:border-white/10 text-slate-500 dark:text-slate-400 hover:border-blue-200 dark:hover:border-blue-500/30 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                                    #{{ $tag->name }}
                                </a>
                            @endforeach
                        </div>
                    @endif

                    {{-- Author card --}}
                    <div class="rounded-2xl bg-white dark:bg-gray-900 border border-slate-100 dark:border-white/8 shadow-sm p-6 flex items-start gap-5">
                        <span class="w-14 h-14 rounded-2xl bg-gradient-to-br from-blue-500 to-sky-400 flex items-center justify-center text-lg font-extrabold text-white flex-shrink-0">
                            {{ strtoupper(substr($article->author->name, 0, 1)) }}
                        </span>
                        <div>
                            <p class="text-xs font-semibold text-slate-400 dark:text-slate-500 uppercase tracking-wider mb-1">Written by</p>
                            <p class="text-base font-bold text-slate-900 dark:text-white mb-1">{{ $article->author->name }}</p>
                            <p class="text-sm text-slate-500 dark:text-slate-400">Contributing author at {{ config('app.name') }}</p>
                        </div>
                    </div>
                </main>

                {{-- ── SIDEBAR ── --}}
                <aside class="lg:w-72 xl:w-80 flex-shrink-0 space-y-6">

                    {{-- Back to blog --}}
                    <div class="rounded-2xl bg-white dark:bg-gray-900 border border-slate-100 dark:border-white/8 shadow-sm p-5">
                        <a href="{{ route('articles.index') }}"
                           class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 dark:text-blue-400 hover:text-blue-700 dark:hover:text-blue-300 transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                            Back to all articles
                        </a>
                    </div>

                    {{-- Related articles --}}
                    @if (isset($relatedArticles) && $relatedArticles->isNotEmpty())
                        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-slate-100 dark:border-white/8 shadow-sm p-6">
                            <h3 class="text-xs font-bold text-slate-400 dark:text-slate-500 uppercase tracking-widest mb-5">Related Articles</h3>
                            <div class="space-y-5">
                                @foreach ($relatedArticles as $related)
                                    <a href="{{ route('articles.show', $related->slug) }}"
                                       class="group block">
                                        <p class="text-sm font-semibold text-slate-800 dark:text-slate-200 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors line-clamp-2 mb-1 leading-snug">
                                            {{ $related->title }}
                                        </p>
                                        <p class="text-xs text-slate-400 dark:text-slate-500">
                                            {{ $related->published_at?->format('M j, Y') }}
                                        </p>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- CTA card --}}
                    <div class="rounded-2xl bg-gradient-to-br from-blue-600 to-indigo-700 p-6 text-white">
                        <h3 class="text-base font-extrabold mb-2">Work with us</h3>
                        <p class="text-sm text-blue-100 leading-relaxed mb-5">
                            Ready to put these ideas into practice? Let's build something great together.
                        </p>
                        <a href="{{ url('/#contact') }}"
                           class="inline-flex items-center gap-2 w-full justify-center px-4 py-2.5 rounded-xl text-sm font-semibold text-blue-700 bg-white hover:bg-blue-50 transition-colors">
                            Get a Consultation
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                </aside>
            </div>
        </div>
    </div>

</x-app-layout>
