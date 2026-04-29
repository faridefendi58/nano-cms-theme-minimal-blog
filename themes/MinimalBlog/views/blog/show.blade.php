<x-app-layout>

    {{-- Breadcrumb --}}
    <nav class="flex items-center gap-2 text-xs text-gray-400 mb-6">
        <a href="{{ url('/') }}" class="hover:text-indigo-600 transition-colors">Home</a>
        <span>/</span>
        <a href="{{ route('articles.index') }}" class="hover:text-indigo-600 transition-colors">Articles</a>
        <span>/</span>
        <span class="text-gray-600 truncate max-w-xs">{{ $article->title }}</span>
    </nav>

    {{-- Header --}}
    <div class="mb-8 pb-6 border-b border-gray-100">
        <div class="flex items-center gap-2 mb-3">
            @if ($article->is_premium)
                <span class="rounded-full bg-indigo-50 border border-indigo-200 px-2.5 py-0.5 text-xs font-semibold text-indigo-600">Premium</span>
            @else
                <span class="rounded-full bg-gray-50 border border-gray-200 px-2.5 py-0.5 text-xs font-semibold text-gray-500">Free</span>
            @endif
            @if ($article->category)
                <span class="rounded-full bg-gray-50 border border-gray-200 px-2.5 py-0.5 text-xs text-gray-500">
                    {{ $article->category->name }}
                </span>
            @endif
        </div>

        <h1 class="text-2xl sm:text-3xl font-bold text-gray-900 leading-tight mb-4">
            {{ $article->title }}
        </h1>

        <div class="flex items-center gap-4 text-sm text-gray-500">
            <span>{{ $article->author->name }}</span>
            @if ($article->published_at)
                <span>·</span>
                <time>{{ $article->published_at->format('F j, Y') }}</time>
            @endif
            @can('update', $article)
                <span>·</span>
                <a href="{{ route('admin.articles.edit', $article) }}"
                   class="text-indigo-600 hover:text-indigo-700 transition-colors">Edit</a>
            @endcan
        </div>
    </div>

    {{-- Content --}}
    @if ($article->is_premium && ! auth()->user()?->canAccessPremiumContent())
        <div class="rounded-lg border border-indigo-100 bg-indigo-50 p-8 text-center">
            <p class="font-semibold text-gray-900 mb-2">Premium content</p>
            <p class="text-sm text-gray-500 mb-4">Sign up or log in to read this article.</p>
            <a href="{{ route('register') }}"
               class="inline-block rounded-md bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition-colors">
                Get started
            </a>
        </div>
    @else
        <div class="prose prose-gray max-w-none article-body">
            {!! $article->content !!}
        </div>

        {{-- Tags --}}
        @if ($article->tags->isNotEmpty())
            <div class="mt-10 pt-6 border-t border-gray-100 flex flex-wrap gap-2">
                @foreach ($article->tags as $tag)
                    <a href="{{ route('articles.index', ['tag' => $tag->slug]) }}"
                       class="rounded-full border border-gray-200 bg-gray-50 px-3 py-1 text-xs text-gray-500 hover:border-indigo-300 hover:text-indigo-600 transition-colors">
                        #{{ $tag->name }}
                    </a>
                @endforeach
            </div>
        @endif
    @endif

</x-app-layout>
