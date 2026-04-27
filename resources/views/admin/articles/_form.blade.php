{{-- Admin article form — 2-column layout (WordPress-style) --}}

@pushOnce('head')
    <link href="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.snow.css" rel="stylesheet">
    <style>
        /* Integrate Quill snow theme into the card */
        #quill-editor .ql-toolbar.ql-snow {
            border-left: none; border-right: none; border-top: 1px solid #e5e7eb; border-bottom: 1px solid #e5e7eb;
            border-radius: 0; padding: 10px 16px;
        }
        #quill-editor .ql-container.ql-snow {
            border: none; font-size: 0.9375rem; font-family: inherit; line-height: 1.75;
        }
        #quill-editor .ql-editor { min-height: 460px; padding: 20px 24px; }
        #quill-editor .ql-editor p { margin-bottom: 0.75em; }
        #quill-editor .ql-editor h2 { font-size: 1.375rem; font-weight: 700; margin: 1.25em 0 0.5em; }
        #quill-editor .ql-editor h3 { font-size: 1.15rem; font-weight: 600; margin: 1em 0 0.5em; }
        #quill-editor .ql-editor h4 { font-size: 1rem; font-weight: 600; margin: 0.75em 0 0.4em; }
        #quill-editor .ql-editor blockquote {
            border-left: 4px solid #f59e0b; background: #fffbeb; padding: 0.5em 1em; margin: 1em 0; border-radius: 0 6px 6px 0;
        }
    </style>
@endPushOnce

<div class="grid grid-cols-1 lg:grid-cols-[1fr_300px] gap-6 items-start">

    {{-- ============================================================ --}}
    {{-- LEFT: Main content                                           --}}
    {{-- ============================================================ --}}
    <div class="space-y-5">

        {{-- Title & Excerpt --}}
        <div class="rounded-2xl bg-white shadow p-6 space-y-5">
            <div>
                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                    Title <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    value="{{ old('title', $article->title ?? '') }}"
                    required
                    autofocus
                    placeholder="Article title…"
                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                >
                @error('title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <label for="excerpt" class="block text-sm font-medium text-gray-700 mb-1">
                    Excerpt
                    <span class="text-gray-400 font-normal text-xs ml-1">(optional — shown in article listings)</span>
                </label>
                <textarea
                    id="excerpt"
                    name="excerpt"
                    rows="2"
                    maxlength="500"
                    placeholder="Short summary…"
                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                >{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
                @error('excerpt') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        {{-- Content — Quill rich-text editor --}}
        <div class="rounded-2xl bg-white shadow overflow-hidden">
            <div class="px-6 pt-5 pb-2">
                <label class="block text-sm font-medium text-gray-700">
                    Content <span class="text-red-500">*</span>
                </label>
            </div>
            {{-- Quill attaches its toolbar + editor here --}}
            <div id="quill-editor"></div>
            {{-- Hidden textarea — populated by JS on submit --}}
            <textarea id="content-input" name="content" class="hidden">{{ old('content', $article->content ?? '') }}</textarea>
            @error('content') <p class="px-6 pb-4 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

    </div>

    {{-- ============================================================ --}}
    {{-- RIGHT: Sidebar                                               --}}
    {{-- ============================================================ --}}
    <div class="space-y-4">

        {{-- ── Publish card ── --}}
        <div
            x-data="{
                isPremium: {{ old('is_premium', ($article->is_premium ?? false) ? '1' : '0') }} == 1,
                status: '{{ old('status', $article->status?->value ?? 'draft') }}'
            }"
            class="rounded-2xl bg-white shadow divide-y divide-gray-100"
        >
            <div class="px-5 py-3">
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Publish</h3>
            </div>

            <div class="px-5 py-4 space-y-4">

                {{-- Status --}}
                <div>
                    <label for="status" class="block text-xs font-medium text-gray-600 mb-1">Status</label>
                    <select
                        id="status"
                        name="status"
                        x-model="status"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                    >
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                    </select>
                    @error('status') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Publish date (only when Published) --}}
                <div x-show="status === 'published'" x-transition>
                    <label for="published_at" class="block text-xs font-medium text-gray-600 mb-1">Publish Date</label>
                    <input
                        type="datetime-local"
                        id="published_at"
                        name="published_at"
                        value="{{ old('published_at', isset($article->published_at) ? $article->published_at->format('Y-m-d\TH:i') : '') }}"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                    >
                    @error('published_at') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                {{-- Access / Premium toggle --}}
                <div>
                    <label class="block text-xs font-medium text-gray-600 mb-2">Access</label>
                    <label class="flex cursor-pointer items-center gap-3">
                        <div
                            @click="isPremium = !isPremium"
                            :class="isPremium ? 'bg-amber-400' : 'bg-gray-200'"
                            class="relative h-6 w-11 rounded-full transition-colors"
                        >
                            <span
                                :class="isPremium ? 'translate-x-5' : 'translate-x-0'"
                                class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow transition-transform"
                            ></span>
                        </div>
                        <span x-text="isPremium ? '★ Premium' : 'Free'" class="text-sm text-gray-700"></span>
                    </label>
                    <input type="hidden" name="is_premium" :value="isPremium ? '1' : '0'">
                </div>

                {{-- Author --}}
                <div>
                    <label for="author_id" class="block text-xs font-medium text-gray-600 mb-1">Author</label>
                    <select
                        id="author_id"
                        name="author_id"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                    >
                        @foreach ($authors as $user)
                            <option
                                value="{{ $user->id }}"
                                {{ old('author_id', $article->author_id ?? auth()->id()) == $user->id ? 'selected' : '' }}
                            >{{ $user->name }}</option>
                        @endforeach
                    </select>
                    @error('author_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

            </div>

            {{-- Actions --}}
            <div class="px-5 py-4 flex flex-col gap-2">
                <button
                    type="submit"
                    class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition"
                >
                    {{ $submitLabel ?? 'Save Article' }}
                </button>
                <a
                    href="{{ route('admin.articles.index') }}"
                    class="w-full rounded-lg border border-gray-300 px-4 py-2 text-sm text-center text-gray-600 hover:bg-gray-50 transition"
                >
                    Cancel
                </a>
            </div>
        </div>

        {{-- ── Category card ── --}}
        <div
            x-data="{
                newName: '',
                loading: false,
                error: '',
                async createCategory() {
                    if (!this.newName.trim()) return;
                    this.loading = true;
                    this.error = '';
                    try {
                        const res = await fetch('{{ route('admin.categories.store') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                            },
                            body: JSON.stringify({ name: this.newName })
                        });
                        const data = await res.json();
                        if (!res.ok) {
                            this.error = data.errors?.name?.[0] ?? 'Failed to create category.';
                        } else {
                            const sel = document.getElementById('category_id');
                            sel.add(new Option(data.name, data.id, true, true));
                            this.newName = '';
                        }
                    } catch (e) {
                        this.error = 'Network error. Please try again.';
                    }
                    this.loading = false;
                }
            }"
            class="rounded-2xl bg-white shadow divide-y divide-gray-100"
        >
            <div class="px-5 py-3">
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Category</h3>
            </div>

            <div class="px-5 py-4">
                <select
                    id="category_id"
                    name="category_id"
                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                >
                    <option value="">— No category —</option>
                    @foreach ($categories as $category)
                        <option
                            value="{{ $category->id }}"
                            {{ old('category_id', $article->category_id ?? '') == $category->id ? 'selected' : '' }}
                        >{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Inline create --}}
            <div class="px-5 py-3 bg-gray-50 rounded-b-2xl">
                <p class="mb-2 text-xs font-medium text-gray-500">Add new category</p>
                <div class="flex gap-2">
                    <input
                        type="text"
                        x-model="newName"
                        @keydown.enter.prevent="createCategory()"
                        placeholder="Category name…"
                        maxlength="100"
                        class="flex-1 min-w-0 rounded-lg border-gray-300 text-xs shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                    >
                    <button
                        type="button"
                        @click="createCategory()"
                        :disabled="loading || !newName.trim()"
                        class="shrink-0 rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-700 disabled:opacity-40 transition"
                    >
                        <span x-show="!loading">Add</span>
                        <span x-show="loading">…</span>
                    </button>
                </div>
                <p x-show="error" x-text="error" x-cloak class="mt-1 text-xs text-red-600"></p>
            </div>
        </div>

        {{-- ── Tags card ── --}}
        <div
            x-data="{
                newName: '',
                loading: false,
                error: '',
                async createTag() {
                    if (!this.newName.trim()) return;
                    this.loading = true;
                    this.error = '';
                    try {
                        const res = await fetch('{{ route('admin.tags.store') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content
                            },
                            body: JSON.stringify({ name: this.newName })
                        });
                        const data = await res.json();
                        if (!res.ok) {
                            this.error = data.errors?.name?.[0] ?? 'Failed to create tag.';
                        } else {
                            const list = document.getElementById('tags-list');
                            const label = document.createElement('label');
                            label.className = 'flex cursor-pointer items-center gap-2 py-1 text-sm text-gray-700 hover:text-indigo-600';
                            const cb = document.createElement('input');
                            cb.type = 'checkbox'; cb.name = 'tags[]'; cb.value = data.id; cb.checked = true;
                            cb.className = 'rounded border-gray-300 text-indigo-600 focus:ring-indigo-400';
                            label.appendChild(cb);
                            label.append(' ' + data.name);
                            list.appendChild(label);
                            this.newName = '';
                        }
                    } catch (e) {
                        this.error = 'Network error. Please try again.';
                    }
                    this.loading = false;
                }
            }"
            class="rounded-2xl bg-white shadow divide-y divide-gray-100"
        >
            <div class="px-5 py-3">
                <h3 class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Tags</h3>
            </div>

            <div class="px-5 py-3">
                @php $selectedTagIds = old('tags', isset($article) ? $article->tags->pluck('id')->toArray() : []); @endphp
                <div id="tags-list" class="max-h-52 overflow-y-auto space-y-0.5">
                    @forelse ($tags as $tag)
                        <label class="flex cursor-pointer items-center gap-2 py-1 text-sm text-gray-700 hover:text-indigo-600">
                            <input
                                type="checkbox"
                                name="tags[]"
                                value="{{ $tag->id }}"
                                {{ in_array($tag->id, (array) $selectedTagIds) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-400"
                            >
                            {{ $tag->name }}
                        </label>
                    @empty
                        <p class="text-xs text-gray-400 py-1">No tags yet — add one below.</p>
                    @endforelse
                </div>
                @error('tags') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            {{-- Inline create --}}
            <div class="px-5 py-3 bg-gray-50 rounded-b-2xl">
                <p class="mb-2 text-xs font-medium text-gray-500">Add new tag</p>
                <div class="flex gap-2">
                    <input
                        type="text"
                        x-model="newName"
                        @keydown.enter.prevent="createTag()"
                        placeholder="Tag name…"
                        maxlength="100"
                        class="flex-1 min-w-0 rounded-lg border-gray-300 text-xs shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                    >
                    <button
                        type="button"
                        @click="createTag()"
                        :disabled="loading || !newName.trim()"
                        class="shrink-0 rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-700 disabled:opacity-40 transition"
                    >
                        <span x-show="!loading">Add</span>
                        <span x-show="loading">…</span>
                    </button>
                </div>
                <p x-show="error" x-text="error" x-cloak class="mt-1 text-xs text-red-600"></p>
            </div>
        </div>

    </div>
</div>

@pushOnce('scripts')
    <script src="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.js"></script>
    <script>
        (function () {
            const quill = new Quill('#quill-editor', {
                theme: 'snow',
                placeholder: 'Write your article content here…',
                modules: {
                    toolbar: [
                        [{ header: [2, 3, 4, false] }],
                        ['bold', 'italic', 'underline', 'strike'],
                        [{ list: 'ordered' }, { list: 'bullet' }],
                        ['blockquote', 'code-block'],
                        ['link'],
                        [{ align: [] }],
                        ['clean'],
                    ],
                },
            });

            // Load existing content (textarea.value is decoded by the browser)
            const contentInput = document.getElementById('content-input');
            const existingHtml = contentInput.value.trim();
            if (existingHtml) {
                const delta = quill.clipboard.convert({ html: existingHtml });
                quill.setContents(delta, 'silent');
            }

            // On form submit, write Quill HTML into the hidden textarea
            contentInput.closest('form').addEventListener('submit', function () {
                contentInput.value = quill.getSemanticHTML();
            });
        }());
    </script>
@endPushOnce
