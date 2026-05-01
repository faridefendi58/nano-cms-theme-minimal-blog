<x-layouts.admin title="Categories">

    <div class="grid gap-8 lg:grid-cols-3">

        {{-- Create form --}}
        <div class="lg:col-span-1">
            <div class="rounded-2xl bg-white shadow p-6">
                <h2 class="text-base font-semibold text-gray-800 mb-4">New Category</h2>

                @if ($errors->any())
                    <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.categories.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-1">Name</label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            maxlength="100"
                            placeholder="e.g. Forex"
                            class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-amber-400 focus:ring-amber-400"
                        >
                    </div>
                    <button type="submit"
                            class="w-full rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600 transition">
                        Create Category
                    </button>
                </form>
            </div>
        </div>

        {{-- List --}}
        <div class="lg:col-span-2">

            @if (session('success'))
                <div class="mb-4 rounded-lg bg-emerald-50 border border-emerald-200 px-4 py-3 text-sm text-emerald-700">
                    {{ session('success') }}
                </div>
            @endif

            <div class="overflow-hidden rounded-2xl bg-white shadow">
                @if ($categories->isEmpty())
                    <p class="px-6 py-10 text-center text-sm text-gray-400">No categories yet. Create one on the left.</p>
                @else
                    <table class="min-w-full divide-y divide-gray-100 text-sm">
                        <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                            <tr>
                                <th class="px-6 py-3">Name</th>
                                <th class="px-6 py-3">Slug</th>
                                <th class="px-6 py-3 text-center">Articles</th>
                                <th class="px-6 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach ($categories as $category)
                                @php
                                    $flags   = JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP;
                                    $catMsg  = $category->articles_count > 0
                                        ? "{$category->articles_count} article(s) will become uncategorised. This cannot be undone."
                                        : 'This cannot be undone.';
                                    $catVariant = $category->articles_count > 0 ? 'warning' : 'danger';
                                @endphp
                                <tr class="hover:bg-gray-50 transition"
                                    x-data="{
                                        deleteTitle: {{ json_encode('Delete category \'' . $category->name . '\'?', $flags) }},
                                        deleteMsg:   {{ json_encode($catMsg, $flags) }},
                                        deleteVariant: '{{ $catVariant }}'
                                    }"
                                >
                                    <td class="px-6 py-4 font-medium text-gray-800">{{ $category->name }}</td>
                                    <td class="px-6 py-4 text-gray-500 font-mono text-xs">{{ $category->slug }}</td>
                                    <td class="px-6 py-4 text-center text-gray-500">{{ $category->articles_count }}</td>
                                    <td class="px-6 py-4 text-right">
                                        <form
                                            id="delete-category-{{ $category->id }}"
                                            method="POST"
                                            action="{{ route('admin.categories.destroy', $category) }}"
                                            class="hidden"
                                        >
                                            @csrf @method('DELETE')
                                        </form>
                                        <button
                                            @click="$dispatch('confirm-action', {
                                                title: deleteTitle,
                                                message: deleteMsg,
                                                formId: 'delete-category-{{ $category->id }}',
                                                confirmText: 'Delete',
                                                variant: deleteVariant
                                            })"
                                            class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50"
                                        >
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                @endif
            </div>
        </div>

    </div>

</x-layouts.admin>
