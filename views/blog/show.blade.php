<x-app-layout>

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-1.5 text-xs text-gray-400 mb-8 flex-wrap" aria-label="Breadcrumb">
        <a href="{{ url('/') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition-colors">Home</a>
        <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <a href="{{ route('articles.index') }}" class="hover:text-violet-600 dark:hover:text-violet-400 transition-colors">Articles</a>
        <svg class="w-3 h-3 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
        <span class="text-gray-600 dark:text-gray-400 truncate max-w-[240px]">{{ $article->title }}</span>
    </nav>

    <article class="max-w-3xl mx-auto">

        {{-- Badges --}}
        <div class="flex items-center flex-wrap gap-2 mb-6">
            @if ($article->is_premium)
                <span class="rounded-full px-3 py-1 text-xs font-semibold bg-gradient-to-r from-violet-500 to-fuchsia-500 text-white shadow-sm shadow-violet-500/25">
                    ✦ Premium
                </span>
            @else
                <span class="rounded-full px-3 py-1 text-xs font-semibold bg-gray-100 dark:bg-white/10 text-gray-500 dark:text-gray-400">
                    Free
                </span>
            @endif
            @if ($article->category)
                <span class="rounded-full px-3 py-1 text-xs font-semibold bg-violet-50 dark:bg-violet-500/10 text-violet-600 dark:text-violet-400 border border-violet-200 dark:border-violet-500/30">
                    {{ $article->category->name }}
                </span>
            @endif
        </div>

        {{-- Title --}}
        <h1 class="text-3xl sm:text-4xl font-extrabold text-gray-900 dark:text-gray-100 leading-tight tracking-tight mb-6">
            {{ $article->title }}
        </h1>

        {{-- Author meta --}}
        <div class="flex items-center gap-3 mb-10 pb-8 border-b border-gray-100 dark:border-white/10">
            <span class="w-10 h-10 rounded-full bg-gradient-to-br from-violet-400 to-fuchsia-500 flex items-center justify-center text-white font-extrabold shrink-0">
                {{ strtoupper(substr($article->author->name, 0, 1)) }}
            </span>
            <div>
                <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">{{ $article->author->name }}</p>
                @if ($article->published_at)
                    <time class="text-xs text-gray-400">{{ $article->published_at->format('F j, Y') }}</time>
                @endif
            </div>
            @can('update', $article)
                <a href="{{ route('admin.articles.edit', $article) }}"
                   class="ml-auto inline-flex items-center gap-1.5 text-xs font-semibold text-violet-600 dark:text-violet-400 hover:text-violet-700 dark:hover:text-violet-300 transition-colors px-3 py-1.5 rounded-full border border-violet-200 dark:border-violet-500/30 hover:bg-violet-50 dark:hover:bg-violet-500/10">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                    Edit
                </a>
            @endcan
        </div>

        {{-- Premium gate --}}
        @if ($article->is_premium && ! auth()->user()?->canAccessPremiumContent())
            <div class="rounded-2xl bg-gradient-to-br from-violet-50 to-fuchsia-50 dark:from-violet-950/30 dark:to-fuchsia-950/30 border border-violet-100 dark:border-violet-500/20 p-10 text-center">
                <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-violet-500 to-fuchsia-500 flex items-center justify-center text-2xl mx-auto mb-5 shadow-lg shadow-violet-500/30">
                    ✦
                </div>
                <h2 class="text-xl font-extrabold text-gray-900 dark:text-gray-100 mb-2">Premium content</h2>
                <p class="text-sm text-gray-500 dark:text-gray-400 mb-8 max-w-sm mx-auto leading-relaxed">
                    This article is available to premium members. Create a free account to get started.
                </p>
                <div class="flex items-center justify-center gap-3 flex-wrap">
                    <a href="{{ route('register') }}"
                       class="px-7 py-2.5 rounded-full text-sm font-semibold text-white bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:opacity-90 transition-opacity shadow-xl shadow-violet-500/25">
                        Get started free
                    </a>
                    <a href="{{ route('login') }}"
                       class="px-7 py-2.5 rounded-full text-sm font-semibold text-gray-600 dark:text-gray-400 border border-gray-200 dark:border-white/10 hover:border-violet-300 dark:hover:border-violet-500/40 hover:text-violet-600 dark:hover:text-violet-400 transition-colors">
                        Log in
                    </a>
                </div>
            </div>

        {{-- Article content --}}
        @else
            @php
                // Strip Quill inline styles (hardcoded colours, white-space, widths)
                // and replace &nbsp; so long text wraps correctly.
                $bodyHtml = preg_replace('/\s+style="[^"]*"/i', '', $article->content ?? '');
                $bodyHtml = str_replace('&nbsp;', ' ', $bodyHtml ?? '');
            @endphp
            <div class="prose prose-lg prose-gray dark:prose-invert max-w-none article-body
                        [&_a]:text-violet-600 dark:[&_a]:text-violet-400 [&_a]:no-underline [&_a:hover]:underline
                        [&_code]:text-fuchsia-600 dark:[&_code]:text-fuchsia-400
                        [&_blockquote]:border-l-violet-400 [&_blockquote]:bg-violet-50/50 dark:[&_blockquote]:bg-violet-500/5 [&_blockquote]:rounded-r-lg [&_blockquote]:py-0.5 [&_blockquote]:pr-4
                        prose-headings:font-extrabold prose-headings:tracking-tight">
                {!! $bodyHtml !!}
            </div>

            {{-- Tags --}}
            @if ($article->tags->isNotEmpty())
                <div class="mt-12 pt-8 border-t border-gray-100 dark:border-white/10">
                    <p class="text-xs font-bold uppercase tracking-wider text-gray-400 mb-3">Tags</p>
                    <div class="flex flex-wrap gap-2">
                        @foreach ($article->tags as $tag)
                            <a href="{{ route('articles.index', ['tag' => $tag->slug]) }}"
                               class="rounded-full border border-gray-200 dark:border-white/10 bg-white dark:bg-white/5 px-3.5 py-1.5 text-xs font-semibold text-gray-500 dark:text-gray-400 hover:border-violet-300 dark:hover:border-violet-500/40 hover:text-violet-600 dark:hover:text-violet-400 hover:bg-violet-50 dark:hover:bg-violet-500/10 transition-colors">
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Back link --}}
            <div class="mt-12">
                <a href="{{ route('articles.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-violet-600 dark:text-violet-400 hover:text-violet-700 dark:hover:text-violet-300 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
                    All articles
                </a>
            </div>
        @endif

    </article>

    {{-- Related articles --}}
    @if(isset($related) && $related->isNotEmpty())
        <div class="mt-16 pt-10 border-t border-gray-100 dark:border-white/10 max-w-3xl mx-auto">
            <h2 class="text-sm font-bold uppercase tracking-wider text-gray-400 mb-6">More articles</h2>
            <div class="grid sm:grid-cols-3 gap-4">
                @foreach ($related as $rel)
                    <a href="{{ route('articles.show', $rel->slug) }}"
                       class="group flex flex-col bg-white dark:bg-gray-900 rounded-2xl p-5 ring-1 ring-gray-200 dark:ring-white/10 hover:ring-violet-300 dark:hover:ring-violet-500/40 hover:shadow-md hover:shadow-violet-500/10 transition-all duration-200 hover:-translate-y-0.5">
                        @if ($rel->is_premium)
                            <span class="self-start mb-2 rounded-full px-2 py-0.5 text-[10px] font-semibold bg-gradient-to-r from-violet-500 to-fuchsia-500 text-white">✦ Premium</span>
                        @else
                            <span class="self-start mb-2 rounded-full px-2 py-0.5 text-[10px] font-semibold bg-gray-100 dark:bg-white/10 text-gray-500 dark:text-gray-400">Free</span>
                        @endif
                        <h3 class="text-sm font-bold text-gray-900 dark:text-gray-100 group-hover:text-violet-600 dark:group-hover:text-violet-400 leading-snug mb-3 flex-1 transition-colors line-clamp-3">
                            {{ $rel->title }}
                        </h3>
                        <div class="flex items-center gap-1.5 text-xs text-gray-400 pt-3 border-t border-gray-100 dark:border-white/5">
                            <span class="w-4 h-4 rounded-full bg-gradient-to-br from-violet-400 to-fuchsia-500 flex items-center justify-center text-white font-bold text-[9px] shrink-0">
                                {{ strtoupper(substr($rel->author->name, 0, 1)) }}
                            </span>
                            <time class="truncate">{{ $rel->published_at?->format('M j, Y') }}</time>
                        </div>
                    </a>
                @endforeach
            </div>
        </div>
    @endif

</x-app-layout>
