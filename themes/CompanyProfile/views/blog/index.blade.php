<x-app-layout>

    {{-- Page header --}}
    <div class="bg-white dark:bg-gray-950 border-b border-slate-100 dark:border-white/5 pt-24 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <div>
                    <span class="text-blue-600 dark:text-blue-400 text-xs font-bold tracking-[0.2em] uppercase">Insights</span>
                    <h1 class="mt-2 text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight">
                        Blog
                    </h1>
                    <p class="mt-2 text-slate-500 dark:text-slate-400">
                        {{ $articles->total() }} {{ Str::plural('article', $articles->total()) }} published
                    </p>
                </div>
                @can('create', Plugins\Blog\Models\Article::class)
                    <a href="{{ route('admin.articles.create') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-semibold text-white bg-blue-600 hover:bg-blue-700 shadow-lg shadow-blue-500/20 transition-all text-sm flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        New Article
                    </a>
                @endcan
            </div>

            {{-- Category filter --}}
            @if ($categories->isNotEmpty())
                <div class="mt-6 flex flex-wrap items-center gap-2">
                    <a href="{{ route('articles.index', array_filter(['tag' => request('tag')])) }}"
                       class="px-3.5 py-1.5 rounded-full border text-xs font-semibold transition-all {{ ! request('category') ? 'bg-blue-600 text-white border-transparent shadow-md shadow-blue-500/20' : 'border-slate-200 dark:border-white/10 text-slate-500 dark:text-slate-400 hover:border-blue-200 dark:hover:border-blue-500/30 hover:text-blue-600 dark:hover:text-blue-400' }}">
                        All Categories
                    </a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('articles.index', array_filter(['category' => $cat->slug, 'tag' => request('tag')])) }}"
                           class="px-3.5 py-1.5 rounded-full border text-xs font-semibold transition-all {{ request('category') === $cat->slug ? 'bg-blue-600 text-white border-transparent shadow-md shadow-blue-500/20' : 'border-slate-200 dark:border-white/10 text-slate-500 dark:text-slate-400 hover:border-blue-200 dark:hover:border-blue-500/30 hover:text-blue-600 dark:hover:text-blue-400' }}">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                </div>
            @endif

            {{-- Tag filter --}}
            @if (isset($tags) && $tags->isNotEmpty())
                <div class="mt-3 flex flex-wrap gap-2">
                    @if (request('tag'))
                        <a href="{{ route('articles.index', array_filter(['category' => request('category')])) }}"
                           class="px-3 py-1 rounded-full text-xs font-semibold bg-sky-600 text-white border border-sky-600 shadow-sm">
                            #{{ request('tag') }} ×
                        </a>
                    @endif
                    @foreach ($tags as $tag)
                        @if (request('tag') !== $tag->slug)
                            <a href="{{ route('articles.index', array_filter(['category' => request('category'), 'tag' => $tag->slug])) }}"
                               class="px-3 py-1 rounded-full text-xs font-medium border border-slate-200 dark:border-white/10 text-slate-400 hover:border-blue-200 dark:hover:border-blue-500/30 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                                #{{ $tag->name }}
                            </a>
                        @endif
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Article grid --}}
    <div class="bg-slate-50 dark:bg-gray-950 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition
                     class="mb-8 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-400">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                    <button @click="show = false" class="ml-auto text-emerald-500 hover:text-emerald-700 dark:hover:text-emerald-300">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            @if ($articles->isEmpty())
                <div class="rounded-2xl bg-white dark:bg-gray-800/60 border border-slate-100 dark:border-white/8 p-16 text-center">
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 dark:bg-blue-500/10 flex items-center justify-center mx-auto mb-4">
                        <svg class="w-7 h-7 text-blue-400 dark:text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M19 20H5a2 2 0 01-2-2V6a2 2 0 012-2h10a2 2 0 012 2v1m2 13a2 2 0 01-2-2V7m2 13a2 2 0 002-2V9a2 2 0 00-2-2h-2m-4-3H9M7 16h6M7 8h6v4H7V8z"/></svg>
                    </div>
                    <p class="text-slate-500 dark:text-slate-400 font-medium">No articles found.</p>
                    <p class="text-sm text-slate-400 dark:text-slate-500 mt-1">Check back soon — more content is on the way.</p>
                </div>
            @else
                @php
                    $items    = collect($articles->items());
                    $featured = $items->first();
                    $rest     = $items->slice(1)->values();
                @endphp

                {{-- Featured article --}}
                @if ($featured)
                    <a href="{{ route('articles.show', $featured->slug) }}"
                       class="group block mb-8 rounded-2xl bg-white dark:bg-gray-800/60 border border-slate-100 dark:border-white/8 overflow-hidden hover:border-blue-100 dark:hover:border-blue-500/20 hover:shadow-xl hover:shadow-blue-500/5 transition-all duration-300">
                        <div class="h-1.5 bg-gradient-to-r from-blue-600 to-sky-400"></div>
                        <div class="p-8 sm:p-10 flex flex-col sm:flex-row items-start gap-8">
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center flex-wrap gap-2 mb-4">
                                    @if ($featured->is_premium)
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-blue-50 dark:bg-blue-500/10 border border-blue-200 dark:border-blue-500/20 text-blue-700 dark:text-blue-400 text-xs font-semibold">
                                            <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                            Premium
                                        </span>
                                    @else
                                        <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 text-emerald-700 dark:text-emerald-400 text-xs font-semibold">Free</span>
                                    @endif
                                    <span class="text-xs font-semibold text-blue-600 dark:text-blue-400 border border-blue-200 dark:border-blue-500/30 rounded-full px-2.5 py-0.5">Featured</span>
                                </div>

                                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 dark:text-white leading-snug tracking-tight mb-4 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors">
                                    {{ $featured->title }}
                                </h2>
                                @if ($featured->excerpt)
                                    <p class="text-slate-500 dark:text-slate-400 leading-relaxed mb-5 line-clamp-3">{{ $featured->excerpt }}</p>
                                @endif

                                <div class="flex items-center gap-4 text-xs text-slate-400 dark:text-slate-500">
                                    <div class="flex items-center gap-1.5">
                                        <span class="w-6 h-6 rounded-full bg-gradient-to-br from-blue-500 to-sky-400 flex items-center justify-center text-xs font-bold text-white">{{ strtoupper(substr($featured->author->name, 0, 1)) }}</span>
                                        <span class="font-medium text-slate-600 dark:text-slate-300">{{ $featured->author->name }}</span>
                                    </div>
                                    @if ($featured->published_at)
                                        <time>{{ $featured->published_at->format('M j, Y') }}</time>
                                    @endif
                                    <span>{{ max(1, (int) ceil(str_word_count(strip_tags($featured->content)) / 200)) }} min read</span>
                                </div>
                            </div>
                        </div>
                    </a>
                @endif

                {{-- Remaining articles grid --}}
                @if ($rest->isNotEmpty())
                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($rest as $article)
                            <a href="{{ route('articles.show', $article->slug) }}"
                               class="group flex flex-col rounded-2xl bg-white dark:bg-gray-800/60 border border-slate-100 dark:border-white/8 overflow-hidden hover:border-blue-100 dark:hover:border-blue-500/20 hover:shadow-xl hover:shadow-blue-500/5 transition-all duration-300">
                                <div class="h-1 bg-gradient-to-r from-blue-400/50 to-sky-400/50 group-hover:from-blue-600 group-hover:to-sky-400 transition-all"></div>
                                <div class="flex flex-col flex-1 p-6">
                                    <div class="flex items-center gap-2 mb-4">
                                        @if ($article->is_premium)
                                            <span class="px-2 py-0.5 rounded-full bg-blue-50 dark:bg-blue-500/10 border border-blue-200 dark:border-blue-500/20 text-blue-700 dark:text-blue-400 text-xs font-semibold">Premium</span>
                                        @else
                                            <span class="px-2 py-0.5 rounded-full bg-emerald-50 dark:bg-emerald-500/10 border border-emerald-200 dark:border-emerald-500/20 text-emerald-700 dark:text-emerald-400 text-xs font-semibold">Free</span>
                                        @endif
                                    </div>
                                    <h3 class="text-base font-bold text-slate-900 dark:text-white leading-snug mb-3 line-clamp-2 group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors flex-1">
                                        {{ $article->title }}
                                    </h3>
                                    @if ($article->excerpt)
                                        <p class="text-sm text-slate-500 dark:text-slate-400 line-clamp-3 leading-relaxed mb-4">{{ $article->excerpt }}</p>
                                    @endif
                                    <div class="flex items-center justify-between pt-4 border-t border-slate-100 dark:border-white/5 text-xs text-slate-400 mt-auto">
                                        <div class="flex items-center gap-1.5">
                                            <span class="w-6 h-6 rounded-full bg-gradient-to-br from-blue-500 to-sky-400 flex items-center justify-center text-xs font-bold text-white">{{ strtoupper(substr($article->author->name, 0, 1)) }}</span>
                                            <span>{{ $article->author->name }}</span>
                                        </div>
                                        @if ($article->published_at)
                                            <time>{{ $article->published_at->format('M j, Y') }}</time>
                                        @endif
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif

                {{-- Pagination --}}
                @if ($articles->hasPages())
                    <div class="mt-12">
                        {{ $articles->links() }}
                    </div>
                @endif
            @endif
        </div>
    </div>

</x-app-layout>
