<x-layouts.admin :title="$theme->name() . ' — Pages'">

    <div class="mb-6 flex items-center justify-between">
        <div>
            <div class="flex items-center gap-2 text-sm text-gray-500 mb-1">
                <a href="{{ route('admin.themes.index') }}" class="hover:text-gray-700">Themes</a>
                <span>/</span>
                <span class="font-medium text-gray-700">{{ $theme->name() }}</span>
                <span>/</span>
                <span>Pages</span>
            </div>
            <h2 class="text-xl font-bold text-gray-900">Manage Pages</h2>
            <p class="text-sm text-gray-500 mt-0.5">
                {{ $pages->count() }} page{{ $pages->count() !== 1 ? 's' : '' }} for the <span class="font-medium">{{ $theme->name() }}</span> theme
            </p>
        </div>
        <a href="{{ route('admin.theme-pages.create', $theme->slug()) }}"
           class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition">
            + New Page
        </a>
    </div>

    @if ($pages->isEmpty())
        <div class="rounded-xl border border-dashed border-gray-200 bg-gray-50 py-20 text-center">
            <p class="text-gray-400 text-sm">This theme has no pages defined.</p>
        </div>
    @else
        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Title</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Slug</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">URL</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Template</th>
                        <th class="px-6 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">Status</th>
                        <th class="px-6 py-3 text-right text-xs font-semibold uppercase tracking-wider text-gray-500">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($pages as $page)
                        @php $hasCustomFile = view()->exists('page-' . $page->slug); @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-6 py-4 text-sm font-medium text-gray-900">{{ $page->title }}</td>
                            <td class="px-6 py-4 text-sm text-gray-500 font-mono">{{ $page->slug }}</td>
                            <td class="px-6 py-4 text-sm">
                                @if ($page->is_published)
                                    <a href="{{ route('page.show', $page->slug) }}"
                                       target="_blank"
                                       class="text-indigo-600 hover:text-indigo-800 hover:underline">
                                        /{{ $page->slug }}
                                    </a>
                                @else
                                    <span class="text-gray-400">/{{ $page->slug }}</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if ($hasCustomFile)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-violet-50 px-2.5 py-0.5 text-xs font-semibold text-violet-700 border border-violet-200"
                                          title="page-{{ $page->slug }}.blade.php overrides DB content">
                                        Custom file
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">DB content</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-sm">
                                @if ($page->is_published)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-semibold text-green-700 border border-green-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                        Published
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-gray-50 px-2.5 py-0.5 text-xs font-semibold text-gray-500 border border-gray-200">
                                        Draft
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 text-right text-sm">
                                <div class="inline-flex items-center gap-2">
                                    <a href="{{ route('admin.theme-pages.edit', [$theme->slug(), $page->slug]) }}"
                                       class="inline-flex items-center gap-1.5 rounded-lg bg-gray-100 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-200 transition">
                                        Edit
                                    </a>
                                    <form method="POST"
                                          action="{{ route('admin.theme-pages.destroy', [$theme->slug(), $page->slug]) }}"
                                          onsubmit="return confirm('Delete &quot;{{ addslashes($page->title) }}&quot;? This cannot be undone.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1.5 rounded-lg bg-red-50 px-3 py-1.5 text-xs font-medium text-red-700 hover:bg-red-100 border border-red-200 transition">
                                            Delete
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

</x-layouts.admin>
