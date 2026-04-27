<x-layouts.admin title="Edit Article">

    <div class="mb-6 flex items-center justify-between">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.articles.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Articles</a>
            <span class="text-gray-300">/</span>
            <h2 class="text-lg font-semibold text-gray-700">{{ Str::limit($article->title, 60) }}</h2>
        </div>
        <a
            href="{{ route('articles.show', $article) }}"
            target="_blank"
            class="flex items-center gap-1.5 rounded-lg border border-gray-300 px-3 py-1.5 text-sm text-gray-600 hover:bg-gray-100"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
            </svg>
            View
        </a>
    </div>

    @if (session('success'))
        <div class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            Please fix the errors below before saving.
        </div>
    @endif

    <form method="POST" action="{{ route('admin.articles.update', $article) }}">
        @csrf
        @method('PUT')
        @include('admin.articles._form', ['submitLabel' => 'Save Changes'])
    </form>

</x-layouts.admin>
