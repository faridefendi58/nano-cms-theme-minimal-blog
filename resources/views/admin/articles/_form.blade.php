{{-- Admin article form — 2-column layout --}}

@pushOnce('head')
    <link href="https://cdn.jsdelivr.net/npm/quill@2/dist/quill.snow.css" rel="stylesheet">
    <style>
        #quill-editor .ql-toolbar.ql-snow {
            border-left: none; border-right: none;
            border-top: 1px solid #e5e7eb; border-bottom: 1px solid #e5e7eb;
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
            border-left: 4px solid #f59e0b; background: #fffbeb;
            padding: 0.5em 1em; margin: 1em 0; border-radius: 0 6px 6px 0;
        }
    </style>
@endPushOnce

@php
    $hasSeo = filled(old('seo_title', $article->seo_title ?? ''))
           || filled(old('seo_description', $article->seo_description ?? ''));
@endphp

<div
    x-data="{
        title: '{{ addslashes(old('title', $article->title ?? '')) }}',
        excerpt: '{{ addslashes(old('excerpt', $article->excerpt ?? '')) }}',
        seoTitle: '{{ addslashes(old('seo_title', $article->seo_title ?? '')) }}',
        seoDesc: '{{ addslashes(old('seo_description', $article->seo_description ?? '')) }}'
    }"
    class="grid grid-cols-1 lg:grid-cols-[1fr_320px] gap-6 items-start"
>

    {{-- ============================================================ --}}
    {{-- LEFT: Main content                                           --}}
    {{-- ============================================================ --}}
    <div class="space-y-5">

        {{-- Title & Excerpt --}}
        <div class="rounded-2xl bg-white shadow-sm border border-gray-100 p-6 space-y-5">

            <div>
                <label for="title" class="block text-sm font-semibold text-gray-700 mb-1.5">
                    Title <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    id="title"
                    name="title"
                    x-model="title"
                    required
                    autofocus
                    placeholder="Article title&hellip;"
                    class="w-full rounded-xl border-gray-300 text-base font-medium shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                >
                @error('title') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div>
                <div class="flex items-baseline justify-between mb-1.5">
                    <label for="excerpt" class="text-sm font-semibold text-gray-700">
                        Excerpt
                        <span class="text-gray-400 font-normal text-xs ml-1">&#8212; shown on cards &amp; used as SEO fallback</span>
                    </label>
                    <span
                        x-text="excerpt.length + '/500'"
                        :class="excerpt.length > 450 ? 'text-red-500' : 'text-gray-400'"
                        class="text-xs shrink-0 ml-3 tabular-nums"
                    ></span>
                </div>
                <textarea
                    id="excerpt"
                    name="excerpt"
                    rows="2"
                    maxlength="500"
                    x-model="excerpt"
                    placeholder="Short summary shown on article listings and in search results&hellip;"
                    class="w-full rounded-xl border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 resize-none"
                >{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
                @error('excerpt') <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

        </div>

        {{-- Content &#8212; Quill rich-text editor --}}
        <div class="rounded-2xl bg-white shadow-sm border border-gray-100 overflow-hidden">
            <div class="flex items-center gap-2 px-6 py-3.5 border-b border-gray-100">
                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                </svg>
                <span class="text-sm font-semibold text-gray-700">Content <span class="text-red-500">*</span></span>
            </div>
            <div id="quill-editor"></div>
            <textarea id="content-input" name="content" class="hidden">{{ old('content', $article->content ?? '') }}</textarea>
            @error('content') <p class="px-6 pb-4 mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

    </div>

    {{-- ============================================================ --}}
    {{-- RIGHT: Sidebar                                               --}}
    {{-- ============================================================ --}}
    <div class="space-y-4">

        {{-- Publish card --}}
        <div
            x-data="{
                isPremium: {{ old('is_premium', ($article->is_premium ?? false) ? '1' : '0') }} == 1,
                status: '{{ old('status', $article->status?->value ?? 'draft') }}'
            }"
            class="rounded-2xl bg-white shadow-sm border border-gray-100"
        >
            <div class="flex items-center gap-2 px-5 py-3.5 border-b border-gray-100">
                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8"/>
                </svg>
                <h3 class="text-sm font-semibold text-gray-700 flex-1">Publish</h3>
                <span
                    x-text="status === 'published' ? 'Published' : 'Draft'"
                    :class="status === 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500'"
                    class="rounded-full px-2.5 py-0.5 text-xs font-semibold"
                ></span>
            </div>

            <div class="px-5 py-4 space-y-4">

                <div>
                    <label for="status" class="block text-xs font-medium text-gray-500 mb-1">Status</label>
                    <select id="status" name="status" x-model="status"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400">
                        <option value="draft">Draft</option>
                        <option value="published">Published</option>
                    </select>
                    @error('status') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div x-show="status === 'published'" x-transition>
                    <label for="published_at" class="block text-xs font-medium text-gray-500 mb-1">Publish Date</label>
                    <input
                        type="datetime-local"
                        id="published_at"
                        name="published_at"
                        value="{{ old('published_at', isset($article->published_at) ? $article->published_at->format('Y-m-d\TH:i') : '') }}"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
                    >
                    @error('published_at') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-medium text-gray-500 mb-2">Access Level</label>
                    <div class="flex items-center gap-3">
                        <button
                            type="button"
                            @click="isPremium = !isPremium"
                            :class="isPremium ? 'bg-amber-400' : 'bg-gray-200'"
                            class="relative inline-flex h-6 w-11 shrink-0 rounded-full transition-colors focus:outline-none focus:ring-2 focus:ring-amber-400 focus:ring-offset-2"
                            role="switch"
                            :aria-checked="isPremium"
                        >
                            <span :class="isPremium ? 'translate-x-5' : 'translate-x-0.5'"
                                  class="mt-0.5 h-5 w-5 rounded-full bg-white shadow transition-transform"></span>
                        </button>
                        <div>
                            <p x-text="isPremium ? '&#9733; Premium' : 'Free'" class="text-sm font-medium text-gray-700"></p>
                            <p x-text="isPremium ? 'Active members only' : 'Visible to everyone'" class="text-xs text-gray-400"></p>
                        </div>
                    </div>
                    <input type="hidden" name="is_premium" :value="isPremium ? '1' : '0'">
                </div>

                @if (auth()->user()->isAdmin())
                <div>
                    <label for="author_id" class="block text-xs font-medium text-gray-500 mb-1">Author</label>
                    <select id="author_id" name="author_id"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400">
                        @foreach ($authors as $user)
                            <option value="{{ $user->id }}"
                                {{ old('author_id', $article->author_id ?? auth()->id()) == $user->id ? 'selected' : '' }}
                            >{{ $user->name }}</option>
                        @endforeach
                    </select>
                    @error('author_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                @endif

            </div>

            <div class="px-5 pb-5 flex flex-col gap-2">
                <button type="submit"
                    class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 active:bg-indigo-800 transition-colors">
                    {{ $submitLabel ?? 'Save Article' }}
                </button>
                <a href="{{ route('admin.articles.index') }}"
                    class="w-full rounded-xl border border-gray-200 px-4 py-2 text-sm text-center text-gray-500 hover:bg-gray-50 hover:text-gray-700 transition-colors">
                    Cancel
                </a>
            </div>
        </div>

        {{-- Cover Image card --}}
        <div
            x-data="{
                previewUrl: '{{ (isset($article) && $article->cover_image) ? Storage::url($article->cover_image) : '' }}',
                removeImage: false,
                onFileChange(e) {
                    const file = e.target.files[0];
                    if (!file) return;
                    this.previewUrl = URL.createObjectURL(file);
                    this.removeImage = false;
                },
                doRemove() {
                    this.previewUrl = '';
                    this.removeImage = true;
                    this.$refs.coverInput.value = '';
                }
            }"
            class="rounded-2xl bg-white shadow-sm border border-gray-100"
        >
            <div class="flex items-center gap-2 px-5 py-3.5 border-b border-gray-100">
                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
                <h3 class="text-sm font-semibold text-gray-700">Cover Image</h3>
            </div>

            <div class="px-5 py-4 space-y-3">

                <template x-if="previewUrl">
                    <div class="relative rounded-xl overflow-hidden bg-gray-100 aspect-video">
                        <img :src="previewUrl" alt="Cover preview" class="w-full h-full object-cover">
                        <button type="button" @click="doRemove()" title="Remove image"
                            class="absolute top-2 right-2 rounded-full bg-black/60 p-1.5 text-white hover:bg-black/80 transition">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </template>

                <template x-if="!previewUrl">
                    <label for="cover_image"
                        class="flex flex-col items-center justify-center gap-2 rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 px-4 py-7 cursor-pointer hover:border-indigo-400 hover:bg-indigo-50/40 transition">
                        <svg class="w-7 h-7 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        <span class="text-xs text-gray-500 text-center">
                            <span class="font-medium text-indigo-600">Click to upload</span><br>
                            <span class="text-gray-400">JPG, PNG or WebP &middot; max 2&nbsp;MB</span>
                        </span>
                    </label>
                </template>

                <template x-if="previewUrl">
                    <label for="cover_image"
                        class="flex items-center justify-center gap-1.5 w-full rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 cursor-pointer hover:bg-gray-50 transition">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                        </svg>
                        Change image
                    </label>
                </template>

                <input type="file" id="cover_image" name="cover_image"
                    accept="image/jpeg,image/png,image/webp"
                    x-ref="coverInput"
                    @change="onFileChange($event)"
                    class="hidden">
                <input type="hidden" name="remove_cover_image" :value="removeImage ? '1' : '0'">
                @error('cover_image') <p class="text-xs text-red-600">{{ $message }}</p> @enderror

            </div>
        </div>

        {{-- SEO card (collapsible) --}}
        <div
            x-data="{
                open: {{ $hasSeo ? 'true' : 'false' }},
                seoTitle: '{{ addslashes(old('seo_title', $article->seo_title ?? '')) }}',
                seoDesc: '{{ addslashes(old('seo_description', $article->seo_description ?? '')) }}'
            }"
            class="rounded-2xl bg-white shadow-sm border border-gray-100"
        >
            <button type="button" @click="open = !open"
                class="flex w-full items-center gap-2 px-5 py-3.5 text-left"
                :class="open ? 'border-b border-gray-100' : ''">
                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <h3 class="text-sm font-semibold text-gray-700 flex-1">SEO</h3>
                <span x-show="!open" class="text-xs text-gray-400 mr-1">Expand</span>
                <svg class="w-4 h-4 text-gray-400 transition-transform shrink-0" :class="open ? 'rotate-180' : ''"
                    fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>

            <div x-show="open" x-transition class="px-5 py-4 space-y-4">

                <p class="text-xs text-gray-400 -mt-1">Leave empty to use the article title and excerpt automatically.</p>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="seo_title" class="text-xs font-medium text-gray-600">SEO Title</label>
                        <span x-text="seoTitle.length + '/70'"
                            :class="seoTitle.length > 60 ? 'text-red-500' : seoTitle.length > 50 ? 'text-amber-500' : 'text-gray-400'"
                            class="text-xs tabular-nums"></span>
                    </div>
                    <input type="text" id="seo_title" name="seo_title"
                        x-model="seoTitle" maxlength="70"
                        placeholder="Override article title for search engines&hellip;"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400">
                    @error('seo_title') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="seo_description" class="text-xs font-medium text-gray-600">Meta Description</label>
                        <span x-text="seoDesc.length + '/160'"
                            :class="seoDesc.length > 155 ? 'text-red-500' : seoDesc.length > 130 ? 'text-amber-500' : 'text-gray-400'"
                            class="text-xs tabular-nums"></span>
                    </div>
                    <textarea id="seo_description" name="seo_description"
                        x-model="seoDesc" rows="3" maxlength="160"
                        placeholder="Override excerpt for search result descriptions&hellip;"
                        class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 resize-none"></textarea>
                    @error('seo_description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>

                <div>
                    <p class="text-xs font-medium text-gray-500 mb-2">Search result preview</p>
                    <div class="rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 space-y-0.5">
                        <p class="text-xs text-gray-500 truncate">
                            {{ parse_url(config('app.url'), PHP_URL_HOST) }} &rsaquo; articles
                            @isset($article->slug) &rsaquo; {{ $article->slug }} @endisset
                        </p>
                        <p class="text-sm font-medium text-blue-700 truncate leading-snug"
                            x-text="(seoTitle || title) || 'Article title will appear here'"></p>
                        <p class="text-xs text-gray-600 line-clamp-2 leading-snug"
                            x-text="(seoDesc || excerpt) || 'Description will appear here\u2026'"></p>
                    </div>
                </div>

            </div>
        </div>

        {{-- Category card --}}
        <div
            x-data="{
                newName: '',
                loading: false,
                error: '',
                async createCategory() {
                    if (!this.newName.trim()) return;
                    this.loading = true; this.error = '';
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
                    } catch (e) { this.error = 'Network error. Please try again.'; }
                    this.loading = false;
                }
            }"
            class="rounded-2xl bg-white shadow-sm border border-gray-100"
        >
            <div class="flex items-center gap-2 px-5 py-3.5 border-b border-gray-100">
                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M3 7a2 2 0 012-2h4l2 2h8a2 2 0 012 2v8a2 2 0 01-2 2H5a2 2 0 01-2-2V7z"/>
                </svg>
                <h3 class="text-sm font-semibold text-gray-700">Category</h3>
            </div>

            <div class="px-5 py-4">
                <select id="category_id" name="category_id"
                    class="w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400">
                    <option value="">&#8212; No category &#8212;</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}"
                            {{ old('category_id', $article->category_id ?? '') == $category->id ? 'selected' : '' }}
                        >{{ $category->name }}</option>
                    @endforeach
                </select>
                @error('category_id') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="px-5 py-3 bg-gray-50/70 border-t border-gray-100 rounded-b-2xl">
                <p class="mb-2 text-xs font-medium text-gray-500">New category</p>
                <div class="flex gap-2">
                    <input type="text" x-model="newName" @keydown.enter.prevent="createCategory()"
                        placeholder="Category name&hellip;" maxlength="100"
                        class="flex-1 min-w-0 rounded-lg border-gray-300 text-xs shadow-sm focus:border-indigo-400 focus:ring-indigo-400">
                    <button type="button" @click="createCategory()" :disabled="loading || !newName.trim()"
                        class="shrink-0 rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-700 disabled:opacity-40 transition">
                        <span x-show="!loading">Add</span><span x-show="loading">&hellip;</span>
                    </button>
                </div>
                <p x-show="error" x-text="error" x-cloak class="mt-1.5 text-xs text-red-600"></p>
            </div>
        </div>

        {{-- Tags card --}}
        <div
            x-data="{
                newName: '',
                loading: false,
                error: '',
                async createTag() {
                    if (!this.newName.trim()) return;
                    this.loading = true; this.error = '';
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
                    } catch (e) { this.error = 'Network error. Please try again.'; }
                    this.loading = false;
                }
            }"
            class="rounded-2xl bg-white shadow-sm border border-gray-100"
        >
            <div class="flex items-center gap-2 px-5 py-3.5 border-b border-gray-100">
                <svg class="w-4 h-4 text-gray-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/>
                </svg>
                <h3 class="text-sm font-semibold text-gray-700">Tags</h3>
            </div>

            <div class="px-5 py-3">
                @php $selectedTagIds = old('tags', isset($article) ? $article->tags->pluck('id')->toArray() : []); @endphp
                <div id="tags-list" class="max-h-52 overflow-y-auto space-y-0.5">
                    @forelse ($tags as $tag)
                        <label class="flex cursor-pointer items-center gap-2 py-1 text-sm text-gray-700 hover:text-indigo-600">
                            <input type="checkbox" name="tags[]" value="{{ $tag->id }}"
                                {{ in_array($tag->id, (array) $selectedTagIds) ? 'checked' : '' }}
                                class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-400">
                            {{ $tag->name }}
                        </label>
                    @empty
                        <p class="text-xs text-gray-400 py-1">No tags yet &#8212; add one below.</p>
                    @endforelse
                </div>
                @error('tags') <p class="mt-2 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="px-5 py-3 bg-gray-50/70 border-t border-gray-100 rounded-b-2xl">
                <p class="mb-2 text-xs font-medium text-gray-500">New tag</p>
                <div class="flex gap-2">
                    <input type="text" x-model="newName" @keydown.enter.prevent="createTag()"
                        placeholder="Tag name&hellip;" maxlength="100"
                        class="flex-1 min-w-0 rounded-lg border-gray-300 text-xs shadow-sm focus:border-indigo-400 focus:ring-indigo-400">
                    <button type="button" @click="createTag()" :disabled="loading || !newName.trim()"
                        class="shrink-0 rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-700 disabled:opacity-40 transition">
                        <span x-show="!loading">Add</span><span x-show="loading">&hellip;</span>
                    </button>
                </div>
                <p x-show="error" x-text="error" x-cloak class="mt-1.5 text-xs text-red-600"></p>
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
                placeholder: 'Write your article content here\u2026',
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

            const contentInput = document.getElementById('content-input');
            const existingHtml = contentInput.value.trim();
            if (existingHtml) {
                const delta = quill.clipboard.convert({ html: existingHtml });
                quill.setContents(delta, 'silent');
            }

            contentInput.closest('form').addEventListener('submit', function () {
                contentInput.value = quill.getSemanticHTML();
            });
        }());
    </script>
@endPushOnce
