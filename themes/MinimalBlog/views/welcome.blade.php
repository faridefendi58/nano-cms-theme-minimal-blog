<x-app-layout>

    {{-- Hero --}}
    <div class="py-12 text-center border-b border-gray-100 mb-10">
        <h1 class="text-3xl font-bold text-gray-900 mb-3">{{ config('app.name') }}</h1>
        <p class="text-gray-500 max-w-lg mx-auto">
            Practical articles, tutorials, and insights.
        </p>
        @guest
            <div class="mt-6 flex items-center justify-center gap-3">
                <a href="{{ route('register') }}"
                   class="rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition-colors">
                    Get started free
                </a>
                <a href="{{ route('articles.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-900 transition-colors">
                    Browse articles →
                </a>
            </div>
        @endguest
    </div>

    {{-- Latest articles --}}
    @if(($latestArticles ?? collect())->isNotEmpty())
        <div class="mb-4 flex items-center justify-between">
            <h2 class="text-sm font-semibold uppercase tracking-wider text-gray-400">Latest</h2>
            <a href="{{ route('articles.index') }}"
               class="text-sm text-indigo-600 hover:text-indigo-700 transition-colors">
                All articles →
            </a>
        </div>

        <div class="divide-y divide-gray-100">
            @foreach ($latestArticles as $article)
                <article class="py-5">
                    <div class="flex items-start justify-between gap-4">
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('articles.show', $article->slug) }}"
                               class="block group">
                                <h3 class="font-semibold text-gray-900 group-hover:text-indigo-600 transition-colors leading-snug mb-1">
                                    {{ $article->title }}
                                </h3>
                                @if ($article->excerpt)
                                    <p class="text-sm text-gray-500 line-clamp-2">{{ $article->excerpt }}</p>
                                @endif
                            </a>
                            <div class="mt-2 flex items-center gap-3 text-xs text-gray-400">
                                <span>{{ $article->author->name }}</span>
                                <span>·</span>
                                <span>{{ $article->published_at?->format('M j, Y') }}</span>
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <p class="text-center text-gray-400 py-12 text-sm">No articles published yet.</p>
    @endif

</x-app-layout>
