<x-layouts.admin title="New Article">

    <div class="mb-6">
        <div class="flex items-center gap-1.5 text-sm text-gray-500 mb-1">
            <a href="{{ route('admin.articles.index') }}" class="hover:text-gray-700 transition-colors">Articles</a>
            <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
            </svg>
            <span class="text-gray-700 font-medium">New Article</span>
        </div>
        <h1 class="text-xl font-bold text-gray-900">New Article</h1>
        <p class="mt-0.5 text-sm text-gray-500">Write, configure and publish a new article.</p>
    </div>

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

    <form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.articles._form', ['submitLabel' => 'Create Article'])
    </form>

</x-layouts.admin>
