<x-layouts.admin title="New Article">

    <div class="space-y-6">
        <div class="relative overflow-hidden rounded-[2rem] border border-gray-200 bg-white shadow-[0_24px_80px_-40px_rgba(15,23,42,0.35)]">
            <div class="absolute inset-y-0 right-0 hidden w-1/3 bg-[radial-gradient(circle_at_top,_rgba(99,102,241,0.18),_transparent_55%),linear-gradient(180deg,rgba(254,243,199,0.55),rgba(255,255,255,0))] xl:block"></div>
            <div class="relative grid gap-6 px-6 py-6 xl:grid-cols-[minmax(0,1fr)_280px] xl:px-8 xl:py-8">
                <div>
                    <div class="mb-3 flex flex-wrap items-center gap-1.5 text-sm text-gray-500">
                        <a href="{{ route('admin.articles.index') }}" class="transition-colors hover:text-gray-700">Articles</a>
                        <svg class="h-3.5 w-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                        </svg>
                        <span class="font-medium text-gray-700">New Draft</span>
                    </div>
                    <p class="text-xs font-semibold uppercase tracking-[0.28em] text-amber-600">Writing Desk</p>
                    <h1 class="mt-2 max-w-3xl text-3xl font-semibold tracking-tight text-gray-900 sm:text-4xl">
                        Start with the story, then let the workspace handle the publishing mechanics.
                    </h1>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-gray-600">
                        This editor is built like a desk instead of a dashboard: the left side is for drafting and shaping tone,
                        the right rail handles release, metadata, and packaging.
                    </p>
                </div>

                <div class="self-start rounded-[1.75rem] border border-gray-200 bg-gray-950 p-5 text-white shadow-[0_20px_60px_-35px_rgba(0,0,0,0.55)]">
                    <p class="text-[11px] font-semibold uppercase tracking-[0.24em] text-white/50">Desk Note</p>
                    <p class="mt-3 text-lg font-semibold">New drafts stay deliberately loose.</p>
                    <p class="mt-2 text-sm leading-6 text-white/70">
                        Shape the title and excerpt first. Once the tone feels right, move to the inspector to set category,
                        access, and publishing state.
                    </p>
                    <div class="mt-5 flex flex-wrap gap-2">
                        <span class="inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-white/80">
                            Unsaved draft
                        </span>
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

        <form method="POST" action="{{ route('admin.articles.store') }}" enctype="multipart/form-data">
            @csrf
            @include('admin.articles._form', ['submitLabel' => 'Create Article'])
        </form>
    </div>

</x-layouts.admin>
