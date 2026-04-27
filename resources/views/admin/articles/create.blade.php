<x-layouts.admin title="New Article">

    <div class="mb-6 flex items-center gap-3">
        <a href="{{ route('admin.articles.index') }}" class="text-sm text-gray-500 hover:text-gray-700">← Articles</a>
        <span class="text-gray-300">/</span>
        <h2 class="text-lg font-semibold text-gray-700">New Article</h2>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            Please fix the errors below before saving.
        </div>
    @endif

    <form method="POST" action="{{ route('admin.articles.store') }}">
        @csrf
        @include('admin.articles._form', ['submitLabel' => 'Create Article'])
    </form>

</x-layouts.admin>
