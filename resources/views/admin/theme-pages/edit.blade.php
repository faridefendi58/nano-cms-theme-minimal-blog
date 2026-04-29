<x-layouts.admin :title="$theme->name() . ' — Edit Page'">

    <div class="mb-6">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-1">
            <a href="{{ route('admin.themes.index') }}" class="hover:text-gray-700">Themes</a>
            <span>/</span>
            <a href="{{ route('admin.theme-pages.index', $theme->slug()) }}" class="hover:text-gray-700">{{ $theme->name() }} — Pages</a>
            <span>/</span>
            <span class="font-medium text-gray-700">{{ $page->title }}</span>
        </div>
        <h2 class="text-xl font-bold text-gray-900">Edit Page</h2>
    </div>

    <form method="POST" action="{{ route('admin.theme-pages.update', [$theme->slug(), $page->slug]) }}" class="space-y-6">
        @csrf
        @method('PATCH')

        <div class="grid gap-6 lg:grid-cols-3">

            {{-- Main content column --}}
            <div class="lg:col-span-2 space-y-6">

                {{-- Title --}}
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-1.5">Page Title</label>
                    <input
                        type="text"
                        id="title"
                        name="title"
                        value="{{ old('title', $page->title) }}"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 @error('title') border-red-400 @enderror"
                        required
                    >
                    @error('title')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Content (Markdown) --}}
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                    <div class="mb-1.5 flex items-center justify-between">
                        <label for="content" class="block text-sm font-semibold text-gray-700">Content</label>
                        <span class="text-xs text-gray-400">Markdown supported</span>
                    </div>
                    <textarea
                        id="content"
                        name="content"
                        rows="22"
                        class="w-full rounded-lg border border-gray-300 px-3 py-2 font-mono text-sm shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 @error('content') border-red-400 @enderror"
                        placeholder="## Heading&#10;&#10;Your content here..."
                    >{{ old('content', $page->content) }}</textarea>
                    @error('content')
                        <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-2 text-xs text-gray-400">
                        Use <code class="bg-gray-100 px-1 rounded"># H1</code>,
                        <code class="bg-gray-100 px-1 rounded">**bold**</code>,
                        <code class="bg-gray-100 px-1 rounded">*italic*</code>,
                        <code class="bg-gray-100 px-1 rounded">[link](url)</code>,
                        <code class="bg-gray-100 px-1 rounded">- list item</code>
                    </p>
                </div>
            </div>

            {{-- Sidebar column --}}
            <div class="space-y-5">

                {{-- Publish --}}
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4">Publish</h3>

                    <label class="flex items-center gap-3 cursor-pointer">
                        <input
                            type="hidden"
                            name="is_published"
                            value="0"
                        >
                        <input
                            type="checkbox"
                            name="is_published"
                            value="1"
                            {{ old('is_published', $page->is_published) ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                        >
                        <span class="text-sm text-gray-700">Published (visible on site)</span>
                    </label>

                    <div class="mt-5">
                        <p class="text-xs text-gray-500 mb-1">Public URL</p>
                        <a href="{{ route('page.show', $page->slug) }}"
                           target="_blank"
                           class="text-xs text-indigo-600 hover:underline break-all">
                            {{ route('page.show', $page->slug) }}
                        </a>
                    </div>

                    <div class="mt-5 flex gap-2">
                        <button type="submit"
                                class="flex-1 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition">
                            Save
                        </button>
                        <a href="{{ route('admin.theme-pages.index', $theme->slug()) }}"
                           class="flex-1 rounded-lg border border-gray-200 px-4 py-2 text-center text-sm font-medium text-gray-600 hover:bg-gray-50 transition">
                            Cancel
                        </a>
                    </div>
                </div>

                {{-- SEO --}}
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4">SEO</h3>

                    <div class="space-y-4">
                        <div>
                            <label for="meta_title" class="block text-xs font-medium text-gray-600 mb-1">Meta Title</label>
                            <input
                                type="text"
                                id="meta_title"
                                name="meta_title"
                                value="{{ old('meta_title', $page->meta_title) }}"
                                maxlength="255"
                                class="w-full rounded-lg border border-gray-300 px-3 py-1.5 text-sm shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500"
                                placeholder="Defaults to page title"
                            >
                        </div>
                        <div>
                            <label for="meta_description" class="block text-xs font-medium text-gray-600 mb-1">Meta Description</label>
                            <textarea
                                id="meta_description"
                                name="meta_description"
                                rows="3"
                                maxlength="255"
                                class="w-full rounded-lg border border-gray-300 px-3 py-1.5 text-sm shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500"
                                placeholder="Brief description for search engines"
                            >{{ old('meta_description', $page->meta_description) }}</textarea>
                        </div>
                    </div>
                </div>

                {{-- Page info --}}
                <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                    <h3 class="text-sm font-semibold text-gray-700 mb-3">Info</h3>
                    <dl class="space-y-2 text-xs text-gray-500">
                        <div class="flex justify-between">
                            <dt>Slug</dt>
                            <dd class="font-mono font-medium text-gray-700">{{ $page->slug }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>Theme</dt>
                            <dd class="font-medium text-gray-700">{{ $theme->name() }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt>Last saved</dt>
                            <dd>{{ $page->updated_at?->diffForHumans() ?? '—' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>
    </form>

</x-layouts.admin>
