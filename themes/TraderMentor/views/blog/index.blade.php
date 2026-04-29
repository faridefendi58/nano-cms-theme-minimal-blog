<x-app-layout>
    {{-- Page hero header --}}
    <div class="bg-white dark:bg-gray-950 border-b border-gray-200 dark:border-white/5 pt-24 pb-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                <div>
                    <span class="text-amber-600 dark:text-amber-400 text-xs font-semibold tracking-wider uppercase">Knowledge Base</span>
                    <h1 class="mt-2 text-4xl font-extrabold text-gray-900 dark:text-white tracking-tight">
                        Trading Articles
                    </h1>
                    <p class="mt-3 text-gray-500 dark:text-gray-400 max-w-xl">
                        Free insights and premium strategies from a professional trader. Filter by type below.
                    </p>
                </div>
                @can('create', Plugins\Blog\Models\Article::class)
                    <a href="{{ route('admin.articles.create') }}"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl font-semibold text-gray-950 bg-gradient-to-r from-amber-400 to-orange-500 hover:from-amber-300 hover:to-orange-400 shadow-lg shadow-amber-500/20 transition-all text-sm flex-shrink-0">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                        New Article
                    </a>
                @endcan
            </div>

            {{-- Category filter links --}}
            @if ($categories->isNotEmpty())
                <div class="mt-6 flex flex-wrap items-center gap-2">
                    <a href="{{ route('articles.index', array_filter(['tag' => request('tag')])) }}"
                       @class([
                           'px-3 py-1.5 rounded-full border text-xs font-medium transition-all',
                           'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-400 dark:border-amber-500/30' => ! request('category'),
                           'text-gray-500 border-gray-200 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400 dark:border-white/5 dark:hover:border-white/10 dark:hover:text-gray-200' => (bool) request('category'),
                       ])
                    >All Categories</a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('articles.index', array_filter(['category' => $cat->slug, 'tag' => request('tag')])) }}"
                           @class([
                               'px-3 py-1.5 rounded-full border text-xs font-medium transition-all',
                               'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-400 dark:border-amber-500/30' => request('category') === $cat->slug,
                               'text-gray-500 border-gray-200 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400 dark:border-white/5 dark:hover:border-white/10 dark:hover:text-gray-200' => request('category') !== $cat->slug,
                           ])
                        >{{ $cat->name }}</a>
                    @endforeach
                </div>
            @endif
        </div>
    </div>

    {{-- Main content --}}
    <div class="bg-gray-50 dark:bg-gray-950 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">

            {{-- Flash message --}}
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition
                     class="mb-8 flex items-center gap-3 rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-emerald-700 dark:border-emerald-500/20 dark:bg-emerald-500/10 dark:text-emerald-400">
                    <svg class="w-5 h-5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                    <button @click="show = false" class="ml-auto text-emerald-500 hover:text-emerald-700 dark:hover:text-emerald-300 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            @endif

            {{-- Filter tabs --}}
            <div x-data="{ filter: 'all' }" class="mb-10">
                <div class="flex items-center gap-2 flex-wrap mb-4">
                    <button @click="filter = 'all'"
                            :class="filter === 'all'
                                ? 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-400 dark:border-amber-500/30'
                                : 'text-gray-500 border-gray-200 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400 dark:border-white/5 dark:hover:border-white/10 dark:hover:text-gray-200'"
                            class="px-4 py-1.5 rounded-full border text-sm font-medium transition-all">
                        All Articles
                    </button>
                    <button @click="filter = 'free'"
                            :class="filter === 'free'
                                ? 'bg-emerald-50 text-emerald-700 border-emerald-200 dark:bg-emerald-500/15 dark:text-emerald-400 dark:border-emerald-500/30'
                                : 'text-gray-500 border-gray-200 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400 dark:border-white/5 dark:hover:border-white/10 dark:hover:text-gray-200'"
                            class="px-4 py-1.5 rounded-full border text-sm font-medium transition-all">
                        Free
                    </button>
                    <button @click="filter = 'premium'"
                            :class="filter === 'premium'
                                ? 'bg-amber-50 text-amber-700 border-amber-200 dark:bg-amber-500/15 dark:text-amber-400 dark:border-amber-500/30'
                                : 'text-gray-500 border-gray-200 hover:border-gray-300 hover:text-gray-700 dark:text-gray-400 dark:border-white/5 dark:hover:border-white/10 dark:hover:text-gray-200'"
                            class="px-4 py-1.5 rounded-full border text-sm font-medium transition-all">
                        ★ Premium
                    </button>
                </div>

                {{-- Active tag/category filter notice --}}
                @if (request('tag') || request('category'))
                    <div class="mb-6 flex flex-wrap items-center gap-2 text-sm text-gray-500 dark:text-gray-400">
                        <span>Filtered by:</span>
                        @if (request('category'))
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-amber-50 dark:bg-amber-500/10 border border-amber-200 dark:border-amber-500/20 text-amber-700 dark:text-amber-400 text-xs font-medium">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7h18M3 12h18M3 17h18"/></svg>
                                {{ $categories->firstWhere('slug', request('category'))?->name ?? request('category') }}
                                <a href="{{ route('articles.index', array_filter(['tag' => request('tag')])) }}" class="ml-0.5 hover:text-amber-900 dark:hover:text-amber-200">✕</a>
                            </span>
                        @endif
                        @if (request('tag'))
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-gray-100 dark:bg-white/5 border border-gray-200 dark:border-white/10 text-gray-600 dark:text-gray-300 text-xs font-medium">
                                #{{ $tags->firstWhere('slug', request('tag'))?->name ?? request('tag') }}
                                <a href="{{ route('articles.index', array_filter(['category' => request('category')])) }}" class="ml-0.5 hover:text-gray-900 dark:hover:text-white">✕</a>
                            </span>
                        @endif
                        <a href="{{ route('articles.index') }}" class="text-xs text-gray-400 hover:text-gray-600 dark:hover:text-gray-200 underline">Clear all</a>
                    </div>
                @endif

                @if ($articles->isEmpty())
                    <div class="flex flex-col items-center justify-center py-24 text-center">
                        <div class="w-16 h-16 rounded-2xl bg-gray-100 border border-gray-200 dark:bg-white/5 dark:border-white/5 flex items-center justify-center mb-4">
                            <svg class="w-8 h-8 text-gray-400 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <p class="text-gray-600 dark:text-gray-400 font-medium">No articles published yet.</p>
                        <p class="text-gray-400 dark:text-gray-600 text-sm mt-1">Check back soon — new content drops every week.</p>
                    </div>
                @else
                    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach ($articles as $article)
                            <article
                                x-show="filter === 'all' || (filter === 'free' && !{{ $article->is_premium ? 'true' : 'false' }}) || (filter === 'premium' && {{ $article->is_premium ? 'true' : 'false' }})"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 translate-y-2"
                                x-transition:enter-end="opacity-100 translate-y-0"
                                class="group flex flex-col rounded-2xl border border-gray-100 bg-white shadow-sm hover:shadow-lg hover:border-amber-200 dark:border-white/5 dark:bg-gray-900 dark:hover:bg-gray-800 dark:hover:border-amber-500/20 overflow-hidden transition-all duration-200 hover:-translate-y-0.5"
                            >
                                <div class="flex flex-1 flex-col p-6">
                                    <div class="flex items-center gap-2 mb-4">
                                        @if ($article->is_premium)
                                            <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-amber-50 border border-amber-200 text-amber-700 dark:bg-amber-500/10 dark:border-amber-500/20 dark:text-amber-400 text-xs font-semibold">
                                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                                                Premium
                                            </span>
                                        @else
                                            <span class="px-2.5 py-0.5 rounded-full bg-emerald-50 border border-emerald-200 text-emerald-700 dark:bg-emerald-500/10 dark:border-emerald-500/20 dark:text-emerald-400 text-xs font-semibold">Free</span>
                                        @endif
                                        @if ($article->published_at)
                                            <span class="text-xs text-gray-400 dark:text-gray-500">{{ $article->published_at->format('M j, Y') }}</span>
                                        @endif
                                    </div>

                                    <h2 class="mb-3 text-lg font-semibold text-gray-900 dark:text-white leading-snug group-hover:text-amber-700 dark:group-hover:text-amber-100 transition-colors">
                                        <a href="{{ route('articles.show', $article) }}" class="hover:underline decoration-amber-400/30 underline-offset-2">
                                            {{ $article->title }}
                                        </a>
                                    </h2>

                                    @if ($article->excerpt)
                                        <p class="flex-1 text-sm text-gray-500 dark:text-gray-400 leading-relaxed line-clamp-3">{{ $article->excerpt }}</p>
                                    @endif

                                    {{-- Tags --}}
                                    @if ($article->tags->isNotEmpty())
                                        <div class="mt-4 flex flex-wrap gap-1.5">
                                            @foreach ($article->tags as $tag)
                                                <a href="{{ route('articles.index', array_filter(['tag' => $tag->slug, 'category' => request('category')])) }}"
                                                   class="px-2 py-0.5 rounded-full bg-gray-100 dark:bg-white/5 text-gray-500 dark:text-gray-400 hover:bg-amber-50 hover:text-amber-700 dark:hover:bg-amber-500/10 dark:hover:text-amber-400 border border-gray-200 dark:border-white/5 text-xs font-medium transition-colors">
                                                    #{{ $tag->name }}
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif

                                    <div class="mt-6 flex items-center justify-between pt-4 border-t border-gray-100 dark:border-white/5">
                                        <div class="flex items-center gap-2">
                                            <span class="w-7 h-7 rounded-full bg-gradient-to-br from-amber-400 to-orange-500 flex items-center justify-center text-xs font-bold text-gray-950 flex-shrink-0">
                                                {{ strtoupper(substr($article->author->name, 0, 1)) }}
                                            </span>
                                            <span class="text-xs text-gray-500 dark:text-gray-400 truncate max-w-[100px]">{{ $article->author->name }}</span>
                                        </div>
                                        <div class="flex items-center gap-3">
                                            @can('update', $article)
                                                <a href="{{ route('admin.articles.edit', $article) }}"
                                                   class="text-xs text-gray-400 hover:text-gray-700 dark:hover:text-gray-300 transition-colors">Edit</a>
                                            @endcan
                                            <a href="{{ route('articles.show', $article) }}"
                                               class="inline-flex items-center gap-1 text-xs font-medium text-amber-600 dark:text-amber-400 hover:text-amber-700 dark:hover:text-amber-300 transition-colors">
                                                Read
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- Pagination --}}
            @if ($articles->hasPages())
                <div class="mt-10 flex justify-center">
                    {{ $articles->links() }}
                </div>
            @endif

            {{-- Guest upsell --}}
            @guest
                <div class="mt-16 relative rounded-2xl overflow-hidden border border-amber-200 dark:border-amber-500/20">
                    <div class="absolute inset-0 bg-gradient-to-br from-amber-50 to-orange-50 dark:from-amber-500/5 dark:to-orange-600/5"></div>
                    <div class="relative z-10 flex flex-col sm:flex-row items-center justify-between gap-6 px-8 py-10">
                        <div>
                            <div class="flex items-center gap-2 mb-2">
                                <svg class="w-5 h-5 text-amber-500 dark:text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M5 9V7a5 5 0 0110 0v2a2 2 0 012 2v5a2 2 0 01-2 2H5a2 2 0 01-2-2v-5a2 2 0 012-2zm8-2v2H7V7a3 3 0 016 0z" clip-rule="evenodd"/></svg>
                                <span class="text-amber-700 dark:text-amber-400 text-sm font-semibold">Premium Content Locked</span>
                            </div>
                            <h3 class="text-xl font-bold text-gray-900 dark:text-white mb-1">Unlock all premium strategies</h3>
                            <p class="text-gray-500 dark:text-gray-400 text-sm">Register for free, then upgrade to get full access to every article.</p>
                        </div>
                        <div class="flex gap-3 flex-shrink-0">
                            <a href="{{ route('login') }}" class="px-5 py-2.5 rounded-xl font-semibold text-gray-700 dark:text-gray-300 border border-gray-200 dark:border-white/10 hover:border-gray-300 dark:hover:border-white/20 hover:text-gray-900 dark:hover:text-white transition-all text-sm">Log in</a>
                            <a href="{{ route('register') }}" class="px-5 py-2.5 rounded-xl font-semibold text-gray-950 bg-gradient-to-r from-amber-400 to-orange-500 hover:from-amber-300 hover:to-orange-400 shadow-lg shadow-amber-500/20 transition-all text-sm">Register Free</a>
                        </div>
                    </div>
                </div>
            @endguest
        </div>
    </div>
</x-app-layout>
