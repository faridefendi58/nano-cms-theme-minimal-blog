<x-app-layout>

    <div class="mb-8 flex items-center justify-between">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Articles</h1>
            @if($categories->isNotEmpty())
                <div class="mt-3 flex flex-wrap gap-2">
                    <a href="{{ route('articles.index', array_filter(['tag' => request('tag')])) }}"
                       @class([
                           'px-3 py-1 rounded-full text-xs font-medium border transition-colors',
                           'bg-indigo-600 text-white border-indigo-600' => ! request('category'),
                           'border-gray-200 text-gray-500 hover:border-indigo-300 hover:text-indigo-600' => (bool) request('category'),
                       ])>All</a>
                    @foreach ($categories as $cat)
                        <a href="{{ route('articles.index', array_filter(['category' => $cat->slug, 'tag' => request('tag')])) }}"
                           @class([
                               'px-3 py-1 rounded-full text-xs font-medium border transition-colors',
                               'bg-indigo-600 text-white border-indigo-600' => request('category') === $cat->slug,
                               'border-gray-200 text-gray-500 hover:border-indigo-300 hover:text-indigo-600' => request('category') !== $cat->slug,
                           ])>{{ $cat->name }}</a>
                    @endforeach
                </div>
            @endif
        </div>
        @can('create', Plugins\Blog\Models\Article::class)
            <a href="{{ route('admin.articles.create') }}"
               class="rounded-md bg-indigo-600 px-3 py-1.5 text-sm font-semibold text-white hover:bg-indigo-700 transition-colors">
                + New
            </a>
        @endcan
    </div>

    @if ($articles->isEmpty())
        <p class="text-center text-gray-400 py-16 text-sm">No articles found.</p>
    @else
        <div class="divide-y divide-gray-100">
            @foreach ($articles as $article)
                <article class="py-5">
                    <div class="flex items-start gap-3">
                        @if ($article->is_premium)
                            <span class="mt-0.5 flex-shrink-0 rounded-full bg-indigo-50 border border-indigo-200 px-2 py-0.5 text-xs font-semibold text-indigo-600">Premium</span>
                        @else
                            <span class="mt-0.5 flex-shrink-0 rounded-full bg-gray-50 border border-gray-200 px-2 py-0.5 text-xs font-semibold text-gray-500">Free</span>
                        @endif
                        <div class="flex-1 min-w-0">
                            <a href="{{ route('articles.show', $article->slug) }}"
                               class="group block">
                                <h2 class="text-base font-semibold text-gray-900 group-hover:text-indigo-600 transition-colors leading-snug mb-1">
                                    {{ $article->title }}
                                </h2>
                                @if ($article->excerpt)
                                    <p class="text-sm text-gray-500 line-clamp-2">{{ $article->excerpt }}</p>
                                @endif
                            </a>
                            <div class="mt-2 flex items-center gap-2 text-xs text-gray-400">
                                <span>{{ $article->author->name }}</span>
                                @if ($article->published_at)
                                    <span>·</span>
                                    <time>{{ $article->published_at->format('M j, Y') }}</time>
                                @endif
                                @if ($article->category)
                                    <span>·</span>
                                    <span>{{ $article->category->name }}</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="mt-8">
            {{ $articles->links() }}
        </div>
    @endif

</x-app-layout>
