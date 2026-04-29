<x-layouts.admin title="Edit Article">

    <div class="space-y-6">
        <div class="relative overflow-hidden rounded-[2rem] border border-gray-200 bg-white shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)]">
            <div class="absolute inset-y-0 right-0 hidden w-1/3 bg-[radial-gradient(circle_at_top,_rgba(14,165,233,0.18),_transparent_55%),linear-gradient(180deg,rgba(224,242,254,0.7),rgba(255,255,255,0))] xl:block"></div>
            <div class="relative grid gap-6 px-6 py-6 xl:grid-cols-[minmax(0,1fr)_280px] xl:px-8 xl:py-8">
                <div>
                    <div class="mb-3 flex flex-wrap items-center gap-1.5 text-sm text-gray-500">
                        <a href="{{ route('admin.articles.index') }}" class="transition-colors hover:text-gray-700">Articles</a>
                        <svg class="h-3.5 w-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        <span class="max-w-xs truncate font-medium text-gray-700">{{ Str::limit($article->title, 50) }}</span>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-[0.28em] text-sky-600">Writing Desk</p>
                    <h1 class="mt-2 max-w-3xl text-3xl font-semibold tracking-tight text-gray-900 sm:text-4xl">
                        {{ Str::limit($article->title, 80) }}
                    </h1>
                    <div class="mt-3 flex flex-wrap items-center gap-2 text-sm text-gray-600">
                        @if ($article->isPublished())
                            <span class="inline-flex items-center gap-1 rounded-full bg-green-100 px-2.5 py-0.5 text-xs font-semibold text-green-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>Published
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-0.5 text-xs font-semibold text-gray-500">
                                <span class="h-1.5 w-1.5 rounded-full bg-gray-400"></span>Draft
                            </span>
                        @endif
                        <span>Updated {{ $article->updated_at->diffForHumans() }}</span>
                        @if ($article->published_at)
                            <span>Published {{ $article->published_at->format('M j, Y') }}</span>
                        @endif
                    </div>
                </div>

                <div class="self-start rounded-[1.75rem] border border-gray-200 bg-gray-950 p-5 text-white shadow-[0_20px_60px_-35px_rgba(0,0,0,0.55)]">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-white/50">Desk Note</p>
                    <p class="mt-3 text-lg font-semibold">Treat this as a live issue, not a record.</p>
                    <div class="mt-4 space-y-2 text-sm text-white/70">
                        <p>{{ $article->author->name }} is attached as the byline.</p>
                        <p>{{ $article->category?->name ?? 'No category yet' }} frames the desk this story belongs to.</p>
                        <p>{{ $article->is_premium ? 'Members only access is enabled.' : 'This story is currently public.' }}</p>
                    </div>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <a href="{{ route('articles.show', $article) }}" target="_blank"
                           class="inline-flex items-center rounded-full bg-white px-3 py-1 text-xs font-semibold text-gray-900 transition hover:bg-gray-100">
                            View live
                        </a>
                        <a href="{{ route('admin.articles.index') }}"
                           class="inline-flex items-center rounded-full border border-white/15 px-3 py-1 text-xs font-semibold text-white transition hover:bg-white/10">
                            Back to list
                        </a>
                    </div>
                </div>
            </div>
        </div>

        @if ($errors->any())
        <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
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
    </div>

</x-layouts.admin>
