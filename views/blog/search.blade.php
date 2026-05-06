<x-app-layout>

    <div class="max-w-3xl mx-auto">

        {{-- Search form --}}
        <form method="GET" action="{{ route('articles.search') }}" role="search" class="mb-10">
            <label for="search-main-mb" class="sr-only">Search articles</label>
            <div class="flex gap-3">
                <input id="search-main-mb"
                       type="search"
                       name="q"
                       value="{{ $q }}"
                       placeholder="Search articles…"
                       autofocus
                       class="flex-1 rounded-xl border border-gray-200 dark:border-white/10 bg-white dark:bg-gray-900 px-4 py-3 text-sm text-gray-900 dark:text-gray-100 placeholder-gray-400 dark:placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-violet-400/40 transition shadow-sm">
                <button type="submit"
                        class="px-5 py-3 rounded-xl text-sm font-semibold text-white bg-gradient-to-r from-violet-600 to-fuchsia-600 hover:opacity-90 transition-opacity shadow-md shadow-violet-500/25">
                    Search
                </button>
            </div>
        </form>

        {{-- Results heading --}}
        @if ($q !== '')
            <div class="mb-8 flex items-center justify-between flex-wrap gap-2">
                <h1 class="text-xl font-extrabold text-gray-900 dark:text-gray-100 tracking-tight">
                    @if ($articles && $articles->total() > 0)
                        {{ $articles->total() }} result{{ $articles->total() !== 1 ? 's' : '' }} for
                        <span class="bg-gradient-to-r from-violet-600 to-fuchsia-500 bg-clip-text text-transparent">"{{ $q }}"</span>
                    @else
                        No results for
                        <span class="bg-gradient-to-r from-violet-600 to-fuchsia-500 bg-clip-text text-transparent">"{{ $q }}"</span>
                    @endif
                </h1>
                <a href="{{ route('articles.index') }}"
                   class="text-xs font-semibold text-gray-400 hover:text-violet-500 dark:hover:text-violet-400 transition-colors">
                    ← Browse all articles
                </a>
            </div>
        @else
            <h1 class="text-xl font-extrabold text-gray-900 dark:text-gray-100 mb-8">Search Articles</h1>
        @endif

        {{-- Results list --}}
        @if ($q === '' || $articles === null || $articles->isEmpty())
            <div class="flex flex-col items-center justify-center py-20 text-center">
                <div class="w-14 h-14 rounded-2xl bg-violet-50 dark:bg-violet-500/10 border border-violet-100 dark:border-violet-500/20 flex items-center justify-center mb-4">
                    <svg class="w-7 h-7 text-violet-400 dark:text-violet-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-4.35-4.35M17 11A6 6 0 115 11a6 6 0 0112 0z"/>
                    </svg>
                </div>
                <p class="text-gray-600 dark:text-gray-400 font-medium">
                    {{ $q !== '' ? 'No matching articles found.' : 'Enter a term above to search.' }}
                </p>
                @if ($q !== '')
                    <p class="text-gray-400 dark:text-gray-600 text-sm mt-1">Try a shorter or different keyword.</p>
                @endif
            </div>
        @else
            <div class="space-y-3">
                @foreach ($articles as $article)
                    <a href="{{ route('articles.show', $article) }}"
                       class="group flex flex-col gap-2 p-5 rounded-2xl bg-white dark:bg-gray-900 ring-1 ring-gray-200 dark:ring-white/10 hover:ring-violet-300 dark:hover:ring-violet-500/40 hover:shadow-md hover:shadow-violet-500/10 transition-all duration-200 hover:-translate-y-0.5">
                        <div class="flex items-center gap-2 flex-wrap">
                            @if ($article->is_premium)
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold bg-gradient-to-r from-violet-500 to-fuchsia-500 text-white">✦ Premium</span>
                            @else
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold bg-gray-100 dark:bg-white/10 text-gray-500 dark:text-gray-400">Free</span>
                            @endif
                            @if ($article->category)
                                <span class="rounded-full px-2.5 py-0.5 text-xs font-semibold bg-violet-50 dark:bg-violet-500/10 text-violet-600 dark:text-violet-400 border border-violet-200 dark:border-violet-500/30">
                                    {{ $article->category->name }}
                                </span>
                            @endif
                            @if ($article->published_at)
                                <span class="ml-auto text-xs text-gray-400 dark:text-gray-500">
                                    {{ $article->published_at->format('M j, Y') }}
                                </span>
                            @endif
                        </div>
                        <h2 class="text-base font-bold text-gray-900 dark:text-gray-100 group-hover:text-violet-600 dark:group-hover:text-violet-400 transition-colors leading-snug">
                            {{ $article->title }}
                        </h2>
                        @if ($article->excerpt)
                            <p class="text-sm text-gray-500 dark:text-gray-400 line-clamp-2 leading-relaxed">
                                {{ $article->excerpt }}
                            </p>
                        @endif
                    </a>
                @endforeach
            </div>

            <div class="mt-10">
                {{ $articles->links() }}
            </div>
        @endif

    </div>

</x-app-layout>
