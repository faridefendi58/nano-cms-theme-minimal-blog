<x-layouts.admin title="Edit Article">

    <div class="mb-6">
        <div class="flex items-center gap-1.5 text-sm text-gray-500 mb-1">
            <a href="{{ route('admin.articles.index') }}" class="hover:text-gray-700 transition-colors">Articles</a>
            <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-700 font-medium truncate max-w-xs">{{ Str::limit($article->title, 50) }}</span>
        </div>
        <div class="flex items-start justify-between gap-4">
            <div>
                <h1 class="text-xl font-bold text-gray-900">{{ Str::limit($article->title, 60) }}</h1>
                <div class="flex items-center gap-2 mt-1">
                    @if ($article->isPublished())
                        <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-700">
                            <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>Published
                        </span>
                        @if ($article->published_at)
                            <span class="text-xs text-gray-400">{{ $article->published_at->format('M j, Y') }}</span>
                        @endif
                    @else
                        <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-500">
                            <span class="w-1.5 h-1.5 rounded-full bg-gray-400"></span>Draft
                        </span>
                    @endif
                </div>
            </div>
            <a href="{{ route('articles.show', $article) }}" target="_blank"
                class="shrink-0 flex items-center gap-1.5 rounded-lg border border-gray-200 px-3 py-1.5 text-sm text-gray-600 hover:bg-gray-50 hover:border-gray-300 transition-colors">
                <svg class="h-3.5 w-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                          d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                </svg>
                View
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <strong class="font-semibold">Please fix the following errors:</strong>
            <ul class="mt-1 list-disc list-inside space-y-0.5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.articles.update', $article) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.articles._form', ['submitLabel' => 'Save Changes'])
    </form>

</x-layouts.admin>
