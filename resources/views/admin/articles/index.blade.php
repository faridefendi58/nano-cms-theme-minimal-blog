<x-layouts.admin title="Articles">

    @php
        $filters = ['' => 'All', 'published' => 'Published', 'draft' => 'Draft'];
    @endphp

    <div class="space-y-4">

        <div class="-mx-6 -mt-6 border-b border-gray-200 bg-gray-100/95 px-6 pb-4 pt-6 lg:sticky lg:top-0 lg:z-20 lg:backdrop-blur-sm">
            <div class="flex flex-col gap-4 xl:flex-row xl:items-end xl:justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.24em] text-gray-400">Editorial Desk</p>
                    <h2 class="mt-1 text-2xl font-semibold tracking-tight text-gray-900">Article Workspace</h2>
                    <p class="mt-1 text-sm text-gray-500">Compact list for managing drafts, premium access, and publishing state.</p>
                </div>

                <div class="flex flex-col gap-3 lg:flex-row lg:items-center">
                    <form method="GET" action="{{ route('admin.articles.index') }}" class="flex flex-col gap-3 sm:flex-row sm:items-center">
                        <input type="hidden" name="status" value="{{ $status }}">
                        <div class="relative min-w-0 sm:w-80">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <input
                                type="search"
                                name="search"
                                value="{{ $search }}"
                                placeholder="Search title or idea..."
                                class="w-full rounded-2xl border-gray-200 bg-white py-2.5 pl-10 pr-4 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                            >
                        </div>
                        <button
                            type="submit"
                            class="inline-flex items-center justify-center rounded-2xl bg-gray-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-gray-800"
                        >
                            Search
                        </button>
                    </form>

                    <a href="{{ route('admin.articles.create') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-2xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        New Article
                    </a>
                </div>
            </div>

            <div class="mt-4 flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
                <div class="inline-flex w-full flex-wrap items-center gap-2 rounded-2xl bg-white p-1 shadow-sm ring-1 ring-gray-200 lg:w-auto">
                    @foreach ($filters as $val => $label)
                        <a href="{{ route('admin.articles.index', array_filter(['search' => $search, 'status' => $val])) }}"
                           @class([
                               'rounded-xl px-4 py-2 text-sm font-semibold transition',
                               'bg-gray-900 text-white shadow-sm' => $status === $val,
                               'text-gray-500 hover:bg-gray-50 hover:text-gray-800' => $status !== $val,
                           ])>
                            {{ $label }}
                        </a>
                    @endforeach
                </div>

                <div class="flex items-center gap-2 text-xs text-gray-500">
                    <span class="rounded-full bg-white px-3 py-1 shadow-sm ring-1 ring-gray-200">
                        {{ $articles->total() }} items
                    </span>
                    @if ($search !== '')
                        <a href="{{ route('admin.articles.index', array_filter(['status' => $status])) }}" class="rounded-full bg-white px-3 py-1 shadow-sm ring-1 ring-gray-200 transition hover:text-gray-800">
                            Clear search
                        </a>
                    @endif
                </div>
            </div>
        </div>

        @if ($articles->isEmpty())
            <div class="rounded-3xl border border-dashed border-gray-300 bg-white px-8 py-16 text-center shadow-sm">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-gray-100 text-gray-400">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.75" d="M9 12h6m-6 4h6M9 8h2m-4 13h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="mt-4 text-lg font-semibold text-gray-900">No articles found</h3>
                <p class="mt-1 text-sm text-gray-500">Try another filter or start a new draft from this workspace.</p>
            </div>
        @else
            <div class="overflow-hidden rounded-3xl border border-gray-200 bg-white shadow-sm">
                <div class="hidden grid-cols-[minmax(0,1.8fr)_minmax(0,0.8fr)_minmax(0,0.9fr)_auto] gap-4 border-b border-gray-100 bg-gray-50 px-5 py-3 text-[11px] font-semibold uppercase tracking-[0.18em] text-gray-400 lg:grid">
                    <div>Story</div>
                    <div>Desk</div>
                    <div>State</div>
                    <div class="text-right">Actions</div>
                </div>

                <div class="divide-y divide-gray-100">
                    @foreach ($articles as $article)
                        <div class="group px-4 py-4 transition hover:bg-gray-50/80 sm:px-5">
                            <div class="grid gap-4 lg:grid-cols-[minmax(0,1.8fr)_minmax(0,0.8fr)_minmax(0,0.9fr)_auto] lg:items-center">
                                <div class="flex min-w-0 items-start gap-3">
                                    <div class="mt-0.5 flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-amber-100 via-orange-50 to-indigo-100 text-sm font-semibold text-gray-700 ring-1 ring-gray-200">
                                        {{ strtoupper(Str::substr($article->title, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex flex-wrap items-center gap-2">
                                            <a href="{{ route('admin.articles.edit', $article) }}"
                                               class="truncate text-sm font-semibold text-gray-900 transition hover:text-indigo-600">
                                                {{ $article->title }}
                                            </a>
                                            @if ($article->is_premium)
                                                <span class="inline-flex items-center rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-semibold text-amber-800">
                                                    Premium
                                                </span>
                                            @endif
                                        </div>

                                        <p class="mt-1 line-clamp-2 text-sm text-gray-500">
                                            {{ $article->excerpt ?: 'No excerpt yet. Open the editor workspace to shape the summary and SEO fallback.' }}
                                        </p>

                                        <div class="mt-2 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-gray-400">
                                            <span class="font-medium text-gray-600">{{ $article->author->name }}</span>
                                            <span>{{ $article->category?->name ?? 'Uncategorized' }}</span>
                                            <span>{{ $article->updated_at->diffForHumans() }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="grid gap-1 text-sm text-gray-500 sm:grid-cols-2 lg:block">
                                    <div>
                                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-gray-400 lg:mb-1">Author</p>
                                        <p class="truncate text-sm text-gray-700">{{ $article->author->name }}</p>
                                    </div>
                                    <div>
                                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-gray-400 lg:mb-1">Category</p>
                                        <p class="truncate text-sm text-gray-700">{{ $article->category?->name ?? 'No category' }}</p>
                                    </div>
                                </div>

                                <div class="grid gap-2 sm:grid-cols-2 lg:block">
                                    <div>
                                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-gray-400 lg:mb-1">Status</p>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <x-admin.badge :color="$article->isPublished() ? 'green' : 'gray'">
                                                {{ ucfirst($article->status->value) }}
                                            </x-admin.badge>
                                            <span class="text-xs text-gray-400">
                                                {{ $article->published_at?->format('M j, Y') ?? 'Not scheduled' }}
                                            </span>
                                        </div>
                                    </div>
                                    <div>
                                        <p class="text-[11px] font-semibold uppercase tracking-[0.16em] text-gray-400 lg:mb-1">Access</p>
                                        <div class="flex items-center gap-2 text-sm text-gray-600">
                                            <span class="h-2 w-2 rounded-full {{ $article->is_premium ? 'bg-amber-400' : 'bg-gray-300' }}"></span>
                                            <span>{{ $article->is_premium ? 'Members only' : 'Public' }}</span>
                                        </div>
                                    </div>
                                </div>

                                <div class="flex items-center justify-end gap-2 lg:self-start">
                                    <a href="{{ route('admin.articles.edit', $article) }}"
                                       class="inline-flex items-center rounded-xl bg-gray-900 px-3 py-2 text-xs font-semibold text-white transition hover:bg-gray-800">
                                        Edit
                                    </a>
                                    <a href="{{ route('articles.show', $article) }}"
                                       target="_blank"
                                       class="inline-flex items-center rounded-xl border border-gray-200 px-3 py-2 text-xs font-semibold text-gray-600 transition hover:bg-gray-50 hover:text-gray-900">
                                        View
                                    </a>
                                    <button
                                        type="button"
                                        @click="$dispatch('open-modal', 'del-art-{{ $article->id }}')"
                                        class="inline-flex items-center rounded-xl border border-red-200 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-50"
                                    >
                                        Delete
                                    </button>

                                    <x-admin.confirm-modal
                                        :id="'del-art-' . $article->id"
                                        title="Delete Article"
                                        :message="'Delete \'' . $article->title . '\'? This cannot be undone.'"
                                        :action="route('admin.articles.destroy', $article)"
                                        method="DELETE"
                                        confirm-label="Delete"
                                        :danger="true"
                                    />
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-gray-100 px-5 py-4">
                    {{ $articles->links() }}
                </div>
            </div>
        @endif
    </div>

</x-layouts.admin>
