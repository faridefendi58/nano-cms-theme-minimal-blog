<x-app-layout>

    {{-- Page header --}}
    <div class="mb-10">
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 dark:text-gray-100 mb-1">Articles</h1>
                <p class="text-gray-500 dark:text-gray-400 text-sm">
                    {{ $articles->total() }} {{ Str::plural('article', $articles->total()) }} published
                </p>
            </div>
            @can('create', Plugins\Blog\Models\Article::class)
                <a href="{{ route('admin.articles.create') }}"
                   class="shrink-0 inline-flex items-center gap-1.5 px-5 py-2.5 rounded-full text-sm font-semibold text-white bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:opacity-90 transition-opacity shadow-lg shadow-violet-500/25">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                    New article
                </a>
            @endcan
        </div>

        {{-- Category filter --}}
        @if($categories->isNotEmpty())
            <div class="mt-5 flex flex-wrap gap-2">
                <a href="{{ route('articles.index', array_filter(['tag' => request('tag')])) }}"
                   class="px-4 py-1.5 rounded-full text-xs font-semibold border transition-colors {{ ! request('category') ? 'bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white border-transparent shadow-md shadow-violet-500/20' : 'border-gray-200 dark:border-white/10 text-gray-500 dark:text-gray-400 hover:border-violet-300 dark:hover:border-violet-500/50 hover:text-violet-600 dark:hover:text-violet-400' }}">
                    All
                </a>
                @foreach ($categories as $cat)
                    <a href="{{ route('articles.index', array_filter(['category' => $cat->slug, 'tag' => request('tag')])) }}"
                       class="px-4 py-1.5 rounded-full text-xs font-semibold border transition-colors {{ request('category') === $cat->slug ? 'bg-gradient-to-r from-violet-600 to-fuchsia-600 text-white border-transparent shadow-md shadow-violet-500/20' : 'border-gray-200 dark:border-white/10 text-gray-500 dark:text-gray-400 hover:border-violet-300 dark:hover:border-violet-500/50 hover:text-violet-600 dark:hover:text-violet-400' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        @endif

        {{-- Tag filter --}}
        @if(isset($tags) && $tags->isNotEmpty())
            <div class="mt-3 flex flex-wrap gap-1.5">
                @if(request('tag'))
                    <a href="{{ route('articles.index', array_filter(['category' => request('category')])) }}"
                       class="px-3 py-1 rounded-full text-xs font-medium bg-fuchsia-600 text-white border border-fuchsia-600 shadow-sm shadow-fuchsia-500/20">
                        #{{ request('tag') }} ×
                    </a>
                @endif
                @foreach ($tags as $tag)
                    @if(request('tag') !== $tag->slug)
                        <a href="{{ route('articles.index', array_filter(['category' => request('category'), 'tag' => $tag->slug])) }}"
                           class="px-3 py-1 rounded-full text-xs font-medium border border-gray-200 dark:border-white/10 text-gray-400 dark:text-gray-500 hover:border-fuchsia-300 dark:hover:border-fuchsia-500/40 hover:text-fuchsia-600 dark:hover:text-fuchsia-400 transition-colors">
                            #{{ $tag->name }}
                        </a>
                    @endif
                @endforeach
            </div>
        @endif
    </div>

    @if ($articles->isEmpty())
        <div class="rounded-2xl bg-gradient-to-br from-violet-50 to-fuchsia-50 dark:from-violet-950/20 dark:to-fuchsia-950/20 border border-violet-100 dark:border-violet-500/20 p-16 text-center">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-br from-violet-500 to-fuchsia-500 flex items-center justify-center text-xl mx-auto mb-4">✦</div>
            <p class="text-gray-400 text-sm">No articles found.</p>
        </div>
    @else
        @php
            $items    = collect($articles->items());
            $featured = $items->first();
            $rest     = $items->slice(1)->values();
        @endphp

        {{-- Featured first article --}}
        @if ($featured)
            <a href="{{ route('articles.show', $featured->slug) }}"
               class="group block mb-8 rounded-2xl p-px bg-gradient-to-br from-violet-500 via-purple-500 to-fuchsia-500 hover:shadow-2xl hover:shadow-violet-500/20 transition-all duration-300">
                <div class="rounded-[15px] bg-white dark:bg-gray-900 p-8 sm:p-10">
                    <div class="flex flex-col sm:flex-row items-start gap-8">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center flex-wrap gap-2 mb-4">
                                @if ($featured->is_premium)
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold bg-gradient-to-r from-violet-500 to-fuchsia-500 text-white shadow-sm">✦ Premium</span>
                                @else
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold bg-gray-100 dark:bg-white/10 text-gray-500 dark:text-gray-400">Free</span>
                                @endif
                                @if ($featured->category)
                                    <span class="rounded-full px-2.5 py-1 text-xs font-semibold bg-violet-50 dark:bg-violet-500/10 text-violet-600 dark:text-violet-400 border border-violet-200 dark:border-violet-500/30">{{ $featured->category->name }}</span>
                                @endif
                                <span class="ml-auto text-xs font-bold text-violet-500 dark:text-violet-400 uppercase tracking-wider">Featured</span>
                            </div>
                            <h2 class="text-xl sm:text-2xl font-extrabold text-gray-900 dark:text-gray-100 group-hover:text-violet-600 dark:group-hover:text-violet-400 leading-snug mb-3 transition-colors">
                                {{ $featured->title }}
                            </h2>
                            @if ($featured->excerpt)
                                <p class="text-gray-500 dark:text-gray-400 leading-relaxed mb-5 line-clamp-3">{{ $featured->excerpt }}</p>
                            @endif
                            <div class="flex items-center gap-3 text-sm text-gray-400">
                                <span class="w-7 h-7 rounded-full bg-gradient-to-br from-violet-400 to-fuchsia-500 flex items-center justify-center text-white font-bold text-xs shrink-0">
                                    {{ strtoupper(substr($featured->author->name, 0, 1)) }}
                                </span>
                                <span class="font-medium text-gray-600 dark:text-gray-300">{{ $featured->author->name }}</span>
                                @if ($featured->published_at)
                                    <span>·</span>
                                    <time>{{ $featured->published_at->format('M j, Y') }}</time>
                                @endif
                            </div>
                        </div>
                        <span class="shrink-0 self-start sm:self-end inline-flex items-center gap-2 px-5 py-2.5 rounded-full text-sm font-semibold text-white bg-gradient-to-r from-violet-600 to-fuchsia-600 group-hover:opacity-90 transition-opacity">
                            Read
                            <svg class="w-3.5 h-3.5 group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                        </span>
                    </div>
                </div>
            </a>
        @endif

        {{-- Rest of articles in 2-column grid --}}
        @if ($rest->isNotEmpty())
            <div class="grid sm:grid-cols-2 gap-5 mb-8">
                @foreach ($rest as $article)
                    <a href="{{ route('articles.show', $article->slug) }}"
                       class="group flex flex-col bg-white dark:bg-gray-900 rounded-2xl p-6 ring-1 ring-gray-200 dark:ring-white/10 hover:ring-violet-300 dark:hover:ring-violet-500/40 hover:shadow-lg hover:shadow-violet-500/10 transition-all duration-200 hover:-translate-y-0.5">
                        <div class="flex items-center flex-wrap gap-2 mb-3">
                            @if ($article->is_premium)
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold bg-gradient-to-r from-violet-500 to-fuchsia-500 text-white">✦ Premium</span>
                            @else
                                <span class="rounded-full px-2.5 py-1 text-xs font-semibold bg-gray-100 dark:bg-white/10 text-gray-500 dark:text-gray-400">Free</span>
                            @endif
                            @if ($article->category)
                                <span class="rounded-full px-2 py-0.5 text-xs font-medium bg-violet-50 dark:bg-violet-500/10 text-violet-600 dark:text-violet-400">{{ $article->category->name }}</span>
                            @endif
                        </div>
                        <h2 class="font-bold text-gray-900 dark:text-gray-100 group-hover:text-violet-600 dark:group-hover:text-violet-400 leading-snug mb-2 transition-colors flex-1">
                            {{ $article->title }}
                        </h2>
                        @if ($article->excerpt)
                            <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2 leading-relaxed mb-4">{{ $article->excerpt }}</p>
                        @else
                            <div class="mb-4"></div>
                        @endif
                        <div class="flex items-center gap-2 text-xs text-gray-400 pt-3 border-t border-gray-100 dark:border-white/5">
                            <span class="w-5 h-5 rounded-full bg-gradient-to-br from-violet-400 to-fuchsia-500 flex items-center justify-center text-white font-bold text-[10px] shrink-0">
                                {{ strtoupper(substr($article->author->name, 0, 1)) }}
                            </span>
                            <span class="font-medium text-gray-600 dark:text-gray-300 truncate">{{ $article->author->name }}</span>
                            @if ($article->published_at)
                                <span class="shrink-0">·</span>
                                <time class="shrink-0">{{ $article->published_at->format('M j, Y') }}</time>
                            @endif
                        </div>
                    </a>
                @endforeach
            </div>
        @endif

        {{-- Pagination --}}
        <div class="mt-8">
            {{ $articles->links() }}
        </div>
    @endif

</x-app-layout>
