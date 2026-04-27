<x-layouts.admin title="Articles">

    <div class="mb-6 flex flex-wrap items-center gap-3">

        {{-- Search --}}
        <form method="GET" action="{{ route('admin.articles.index') }}" class="flex gap-2">
            <input type="hidden" name="status" value="{{ $status }}">
            <input
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Search title…"
                class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
            >
            <button type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                Search
            </button>
        </form>

        {{-- Status filter --}}
        <div class="flex gap-2">
            @foreach (['' => 'All', 'published' => 'Published', 'draft' => 'Draft'] as $val => $label)
                <a href="{{ route('admin.articles.index', array_filter(['search' => $search, 'status' => $val])) }}"
                   @class([
                       'rounded-lg px-3 py-2 text-sm font-medium transition',
                       'bg-indigo-600 text-white'            => $status === $val,
                       'bg-white text-gray-600 hover:bg-gray-50 shadow-sm border border-gray-200' => $status !== $val,
                   ])
                >
                    {{ $label }}
                </a>
            @endforeach
        </div>

        <a href="{{ route('admin.articles.create') }}"
           class="ml-auto inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
            + New Article
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl bg-white shadow">
        @if ($articles->isEmpty())
            <p class="px-6 py-10 text-center text-sm text-gray-400">No articles found.</p>
        @else
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-6 py-3">Title</th>
                        <th class="px-6 py-3">Author</th>
                        <th class="px-6 py-3">Category</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Access</th>
                        <th class="px-6 py-3">Published</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($articles as $article)
                        <tr class="hover:bg-gray-50">
                            <td class="max-w-xs px-6 py-4">
                                <a href="{{ route('articles.show', $article) }}"
                                   class="font-medium text-gray-800 hover:text-indigo-600 hover:underline">
                                    {{ $article->title }}
                                </a>
                            </td>
                            <td class="px-6 py-4 text-gray-500">{{ $article->author->name }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $article->category?->name ?? '—' }}</td>
                            <td class="px-6 py-4">
                                <x-admin.badge :color="$article->isPublished() ? 'green' : 'gray'">
                                    {{ ucfirst($article->status->value) }}
                                </x-admin.badge>
                            </td>
                            <td class="px-6 py-4">
                                @if ($article->is_premium)
                                    <x-admin.badge color="yellow">★ Premium</x-admin.badge>
                                @else
                                    <x-admin.badge color="gray">Free</x-admin.badge>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-gray-500">
                                {{ $article->published_at?->format('M j, Y') ?? '—' }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div x-data="{ open: false }" class="relative inline-block">
                                    <button
                                        @click="open = !open"
                                        @keydown.escape="open = false"
                                        class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 hover:bg-gray-100"
                                    >
                                        Actions ▾
                                    </button>
                                    <div
                                        x-show="open"
                                        @click.outside="open = false"
                                        x-transition
                                        class="absolute right-0 z-10 mt-1 w-36 rounded-xl bg-white py-1 shadow-lg ring-1 ring-black/5"
                                    >
                                        <a href="{{ route('admin.articles.edit', $article) }}"
                                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Edit</a>
                                        <a href="{{ route('articles.show', $article) }}"
                                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">View</a>
                                        <button
                                            @click="open = false; $dispatch('open-modal', 'del-art-{{ $article->id }}')"
                                            class="block w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-gray-50"
                                        >
                                            Delete
                                        </button>
                                    </div>
                                </div>

                                <x-admin.confirm-modal
                                    :id="'del-art-' . $article->id"
                                    title="Delete Article"
                                    :message="'Delete \'' . $article->title . '\'? This cannot be undone.'"
                                    :action="route('admin.articles.destroy', $article)"
                                    method="DELETE"
                                    confirm-label="Delete"
                                    :danger="true"
                                />
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-6 py-4">
                {{ $articles->links() }}
            </div>
        @endif
    </div>

</x-layouts.admin>
