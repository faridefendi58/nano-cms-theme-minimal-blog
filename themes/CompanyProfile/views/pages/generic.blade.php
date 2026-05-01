<x-app-layout>
    <div class="min-h-screen bg-slate-50 dark:bg-gray-950 pt-24 pb-20 px-4">
        <div class="max-w-3xl mx-auto">

            {{-- Breadcrumb --}}
            <nav class="flex items-center gap-2 text-xs text-slate-400 dark:text-slate-500 mb-8">
                <a href="{{ url('/') }}" class="hover:text-blue-600 dark:hover:text-blue-400 transition-colors">Home</a>
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/></svg>
                <span class="text-slate-600 dark:text-slate-300 truncate max-w-xs">{{ $page->title }}</span>
            </nav>

            <article class="bg-white dark:bg-gray-900 rounded-2xl border border-slate-100 dark:border-white/8 shadow-sm overflow-hidden">
                {{-- Blue top accent --}}
                <div class="h-1 bg-gradient-to-r from-blue-500 to-sky-400"></div>

                <div class="p-8 sm:p-12">
                    <header class="mb-10">
                        <h1 class="text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white tracking-tight leading-tight">
                            {{ $page->title }}
                        </h1>
                    </header>

                    <div class="prose prose-slate dark:prose-invert prose-headings:font-extrabold prose-headings:tracking-tight prose-a:text-blue-600 dark:prose-a:text-blue-400 prose-a:no-underline hover:prose-a:underline max-w-none">
                        {!! $page->html_content !!}
                    </div>
                </div>
            </article>

            {{-- Back link --}}
            <div class="mt-8">
                <a href="{{ url('/') }}"
                   class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 dark:text-slate-400 hover:text-blue-600 dark:hover:text-blue-400 transition-colors">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    Back to home
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
