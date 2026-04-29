<x-app-layout>

    @if ($page->meta_description)
        @push('head')
            <meta name="description" content="{{ $page->meta_description }}">
        @endpush
    @endif

    <div class="min-h-screen bg-white dark:bg-gray-950 pt-24 pb-16 px-4">
        <article class="prose prose-gray dark:prose-invert max-w-3xl mx-auto">
            <header class="not-prose mb-8">
                <h1 class="text-4xl font-bold text-gray-900 dark:text-white">{{ $page->title }}</h1>
            </header>

            {!! $page->html_content !!}
        </article>
    </div>

</x-app-layout>
