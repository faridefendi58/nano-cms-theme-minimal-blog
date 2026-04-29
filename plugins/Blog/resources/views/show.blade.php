<x-app-layout>

{{-- Full-width hero banner --}}
<div class="bg-white dark:bg-gray-950 border-b border-gray-100 dark:border-white/5 pt-24 pb-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav class="flex items-center gap-2 text-xs text-gray-400 dark:text-gray-500 mb-6">
            <a href="{{ url('/') }}" class="hover:text-amber-600 dark:hover:text-amber-400 transition-colors">Home</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <a href="{{ route('articles.index') }}" class="hover:text-amber-600 dark:hover:text-amber-400 transition-colors">Articles</a>
            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
            <span class="text-gray-600 dark:text-gray-300 truncate max-w-xs">{{ $article->title }}</span>
        </nav>

        {{-- Badges --}}
        <div class="flex items-center gap-2 mb-4">
            @if ($article->is_premium)
                <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 dark:bg-amber-500/10 dark:border-amber-500/20 dark:text-amber-400 text-xs font-semibold">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    Premium
                </span>
            @else
                <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 dark:bg-emerald-500/10 dark:border-emerald-500/20 dark:text-emerald-400 text-xs font-semibold">Free</span>
            @endif
        </div>

        {{-- Title --}}
        <h1 class="text-3xl sm:text-4xl lg:text-5xl font-extrabold text-gray-900 dark:text-white leading-tight tracking-tight mb-6 max-w-4xl">
            {{ $article->title }}
        </h1>

        {{-- Meta row --}}
        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500 dark:text-gray-400">
            <div class="flex items-center gap-2">
                <span class="w-8 h-8 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-xs font-bold text-gray-950 flex-shrink-0">
                    {{ strtoupper(substr($article->author->name, 0, 1)) }}
                </span>
                <span class="font-medium text-gray-700 dark:text-gray-300">{{ $article->author->name }}</span>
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
                   class="inline-flex items-center gap-1 ml-auto text-xs font-medium text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300 border border-amber-200 dark:border-amber-500/30 px-3 py-1.5 rounded-lg transition-colors">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit Article
                </a>
            @endcan
        </div>
    </div>
</div>

{{-- Main body: 2-column layout --}}
<div class="bg-gray-50 dark:bg-gray-950 min-h-screen">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div class="flex flex-col lg:flex-row gap-10">

            {{-- ── MAIN CONTENT ── --}}
            <main class="flex-1 min-w-0">
                {{-- Excerpt / lead --}}
                @if ($article->excerpt)
                    <div class="mb-8 p-5 rounded-2xl border-l-4 border-amber-400 bg-amber-50 dark:bg-amber-500/5 dark:border-amber-500/40">
                        <p class="text-gray-700 dark:text-gray-300 text-lg leading-relaxed italic">{{ $article->excerpt }}</p>
                    </div>
                @endif

                {{-- Article body --}}
                <article
                    class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 shadow-sm p-8 lg:p-10"
                    itemscope itemtype="https://schema.org/Article"
                >
                    <meta itemprop="headline"    content="{{ $article->title }}">
                    <meta itemprop="description" content="{{ $article->excerpt ?? '' }}">
                    <meta itemprop="url"         content="{{ route('articles.show', $article) }}">
                    @if ($article->published_at)
                        <meta itemprop="datePublished" content="{{ $article->published_at->toIso8601String() }}">
                    @endif

                    @php
                        // Sanitise Quill HTML before display:
                        // 1. Strip ALL inline style attributes (Quill forces black text / white
                        //    backgrounds via inline styles which destroy dark-mode readability)
                        // 2. Replace &nbsp; with a regular space so long text wraps correctly
                        $bodyHtml = preg_replace('/\s+style="[^"]*"/i', '', $article->content ?? '');
                        $bodyHtml = str_replace('&nbsp;', ' ', $bodyHtml ?? '');
                    @endphp

                    <div class="article-body prose prose-gray dark:prose-invert max-w-none
                                prose-headings:font-bold prose-headings:tracking-tight
                                prose-a:text-amber-600 dark:prose-a:text-amber-400 prose-a:no-underline hover:prose-a:underline
                                prose-blockquote:border-amber-400 prose-blockquote:bg-amber-50 dark:prose-blockquote:bg-amber-500/5 prose-blockquote:rounded-r-lg prose-blockquote:py-1
                                prose-code:bg-gray-100 dark:prose-code:bg-gray-800 prose-code:rounded prose-code:px-1
                                prose-img:rounded-xl prose-img:shadow-md
                                text-gray-700 dark:text-gray-300"
                         itemprop="articleBody">
                        {!! $bodyHtml !!}
                    </div>
                </article>

                {{-- Share bar --}}
                <div class="mt-8 p-5 rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 shadow-sm">
                    <p class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-3">Share this article</p>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="https://twitter.com/intent/tweet?text={{ urlencode($article->title) }}&url={{ urlencode(route('articles.show', $article)) }}"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-gray-200 dark:border-white/10 text-sm font-medium text-gray-600 dark:text-gray-300 hover:border-gray-300 dark:hover:border-white/20 hover:text-gray-900 dark:hover:text-white transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-4.714-6.231-5.401 6.231H2.744l7.737-8.835L1.254 2.25H8.08l4.259 5.63zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
                            X / Twitter
                        </a>
                        <button onclick="navigator.clipboard.writeText('{{ route('articles.show', $article) }}').then(() => this.textContent = 'Copied!')"
                                class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-gray-200 dark:border-white/10 text-sm font-medium text-gray-600 dark:text-gray-300 hover:border-gray-300 dark:hover:border-white/20 hover:text-gray-900 dark:hover:text-white transition-colors">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/></svg>
                            Copy Link
                        </button>
                        @can('delete', $article)
                            <form method="POST" action="{{ route('admin.articles.destroy', $article) }}"
                                  x-data
                                  @submit.prevent="if(confirm('Delete this article?')) $el.submit()"
                                  class="ml-auto">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-red-200 dark:border-red-500/30 text-sm font-medium text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-red-500/10 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    Delete
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>

                {{-- Back link --}}
                <div class="mt-6">
                    <a href="{{ route('articles.index') }}"
                       class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 dark:text-gray-400 hover:text-amber-600 dark:hover:text-amber-400 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16l-4-4m0 0l4-4m-4 4h18"/></svg>
                        Back to all articles
                    </a>
                </div>
            </main>

            {{-- ── SIDEBAR ── --}}
            <aside class="w-full lg:w-80 xl:w-96 flex-shrink-0 space-y-6">

                {{-- Author card --}}
                <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 shadow-sm p-6">
                    <h3 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-4">About the Author</h3>
                    <div class="flex items-center gap-4">
                        <span class="w-14 h-14 rounded-2xl bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-xl font-extrabold text-gray-950 flex-shrink-0 shadow-lg shadow-amber-500/20">
                            {{ strtoupper(substr($article->author->name, 0, 1)) }}
                        </span>
                        <div>
                            <div class="font-semibold text-gray-900 dark:text-white">{{ $article->author->name }}</div>
                            <div class="text-sm text-gray-500 dark:text-gray-400">Professional Trader & Mentor</div>
                            <div class="flex text-amber-500 dark:text-amber-400 text-xs mt-1">★★★★★</div>
                        </div>
                    </div>
                    <p class="mt-4 text-sm text-gray-500 dark:text-gray-400 leading-relaxed">
                        Sharing proven trading strategies, market analysis, and mentorship insights to help traders build consistent profitability.
                    </p>
                    <a href="{{ route('articles.index') }}"
                       class="mt-4 w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl text-sm font-semibold text-gray-950 bg-gradient-to-r from-amber-400 to-orange-500 hover:from-amber-300 hover:to-orange-400 shadow-md shadow-amber-500/20 transition-all">
                        More Articles
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>

                {{-- Article details --}}
                <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 shadow-sm p-6">
                    <h3 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-4">Article Details</h3>
                    <dl class="space-y-3 text-sm">
                        <div class="flex items-center justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Type</dt>
                            <dd>
                                @if ($article->is_premium)
                                    <span class="inline-flex items-center gap-1 px-2 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 dark:bg-amber-500/10 dark:border-amber-500/20 dark:text-amber-400 text-xs font-semibold">★ Premium</span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 dark:bg-emerald-500/10 dark:border-emerald-500/20 dark:text-emerald-400 text-xs font-semibold">Free</span>
                                @endif
                            </dd>
                        </div>
                        @if ($article->published_at)
                            <div class="flex items-center justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">Published</dt>
                                <dd class="text-gray-700 dark:text-gray-300 font-medium">{{ $article->published_at->format('M j, Y') }}</dd>
                            </div>
                        @endif
                        <div class="flex items-center justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Reading time</dt>
                            <dd class="text-gray-700 dark:text-gray-300 font-medium">{{ max(1, (int) ceil(str_word_count(strip_tags($article->content)) / 200)) }} min</dd>
                        </div>
                        <div class="flex items-center justify-between">
                            <dt class="text-gray-500 dark:text-gray-400">Author</dt>
                            <dd class="text-gray-700 dark:text-gray-300 font-medium">{{ $article->author->name }}</dd>
                        </div>
                        @if ($article->category)
                            <div class="flex items-center justify-between">
                                <dt class="text-gray-500 dark:text-gray-400">Category</dt>
                                <dd>
                                    <a href="{{ route('articles.index', ['category' => $article->category->slug]) }}"
                                       class="text-amber-600 dark:text-amber-400 hover:underline text-sm font-medium">
                                        {{ $article->category->name }}
                                    </a>
                                </dd>
                            </div>
                        @endif
                    </dl>
                </div>

                {{-- Tags / topics --}}
                @if ($article->tags->isNotEmpty())
                    <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 shadow-sm p-6">
                        <h3 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-4">Topics</h3>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($article->tags as $tag)
                                <a href="{{ route('articles.index', ['tag' => $tag->slug]) }}"
                                   class="px-3 py-1 rounded-full bg-gray-100 dark:bg-gray-800 text-gray-600 dark:text-gray-300 text-xs font-medium border border-gray-200 dark:border-white/5 hover:border-amber-300 dark:hover:border-amber-500/30 hover:text-amber-700 dark:hover:text-amber-400 transition-colors">
                                    #{{ $tag->name }}
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Membership upsell (guests) --}}
                @guest
                    <div class="rounded-2xl overflow-hidden border border-amber-200 dark:border-amber-500/20">
                        <div class="bg-gradient-to-br from-amber-400 to-orange-500 p-5">
                            <div class="flex items-center gap-2 mb-2">
                                <svg class="w-5 h-5 text-white" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                                <span class="font-bold text-white text-sm">Unlock Premium</span>
                            </div>
                            <p class="text-orange-50 text-sm">Get full access to all premium strategies and analysis.</p>
                        </div>
                        <div class="bg-amber-50 dark:bg-amber-500/5 p-4 flex flex-col gap-2">
                            <a href="{{ route('register') }}" class="w-full text-center px-4 py-2.5 rounded-xl font-semibold text-gray-950 bg-gradient-to-r from-amber-400 to-orange-500 hover:from-amber-300 hover:to-orange-400 text-sm transition-all">Join Free</a>
                            <a href="{{ route('login') }}" class="w-full text-center px-4 py-2.5 rounded-xl font-medium text-gray-600 dark:text-gray-300 border border-gray-200 dark:border-white/10 hover:border-gray-300 text-sm transition-colors">Log in</a>
                        </div>
                    </div>
                @endguest

                {{-- Related articles --}}
                @if ($related->isNotEmpty())
                    <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 shadow-sm p-6">
                        <h3 class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-4">Related Articles</h3>
                        <div class="space-y-4">
                            @foreach ($related as $rel)
                                <a href="{{ route('articles.show', $rel) }}"
                                   class="group flex gap-3 items-start p-3 -mx-1 rounded-xl hover:bg-gray-50 dark:hover:bg-gray-800 transition-colors">
                                    <span class="w-8 h-8 rounded-lg bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-xs font-bold text-gray-950 flex-shrink-0 mt-0.5">
                                        {{ strtoupper(substr($rel->author->name, 0, 1)) }}
                                    </span>
                                    <div class="flex-1 min-w-0">
                                        <p class="text-sm font-medium text-gray-800 dark:text-gray-200 group-hover:text-amber-700 dark:group-hover:text-amber-400 leading-snug transition-colors line-clamp-2">
                                            {{ $rel->title }}
                                        </p>
                                        <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
                                            {{ $rel->published_at?->format('M j, Y') }}
                                            @if ($rel->is_premium)
                                                · <span class="text-amber-600 dark:text-amber-400">Premium</span>
                                            @endif
                                        </p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                        <a href="{{ route('articles.index') }}"
                           class="mt-4 flex items-center gap-1 text-xs font-medium text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300 transition-colors">
                            View all articles
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                        </a>
                    </div>
                @endif

            </aside>
            {{-- / sidebar --}}
        </div>
    </div>
</div>

</x-app-layout>
