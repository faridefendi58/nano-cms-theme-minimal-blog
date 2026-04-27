{{-- Shared form partial used by create.blade.php and edit.blade.php --}}
<div class="space-y-6">

    {{-- Title --}}
    <div>
        <x-input-label for="title" :value="__('Title')" />
        <x-text-input
            id="title"
            name="title"
            type="text"
            class="mt-1 block w-full"
            :value="old('title', $article->title ?? '')"
            required
            autofocus
        />
        <x-input-error :messages="$errors->get('title')" class="mt-2" />
    </div>

    {{-- Excerpt --}}
    <div>
        <x-input-label for="excerpt" :value="__('Excerpt (optional)')" />
        <textarea
            id="excerpt"
            name="excerpt"
            rows="2"
            maxlength="500"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
        >{{ old('excerpt', $article->excerpt ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('excerpt')" class="mt-2" />
    </div>

    {{-- Content --}}
    <div>
        <x-input-label for="content" :value="__('Content')" />
        <textarea
            id="content"
            name="content"
            rows="14"
            class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            required
        >{{ old('content', $article->content ?? '') }}</textarea>
        <x-input-error :messages="$errors->get('content')" class="mt-2" />
    </div>

    {{-- Premium & Status row (Alpine.js for live interaction) --}}
    <div
        x-data="{
            isPremium: {{ old('is_premium', ($article->is_premium ?? false) ? '1' : '0') }} == 1,
            status: '{{ old('status', $article->status?->value ?? 'draft') }}'
        }"
        class="flex flex-wrap gap-8"
    >
        {{-- Premium toggle --}}
        <div>
            <x-input-label :value="__('Access')" />
            <label class="mt-2 flex cursor-pointer items-center gap-3">
                <div
                    @click="isPremium = !isPremium"
                    :class="isPremium ? 'bg-yellow-400' : 'bg-gray-200'"
                    class="relative h-6 w-11 rounded-full transition-colors"
                >
                    <span
                        :class="isPremium ? 'translate-x-5' : 'translate-x-0'"
                        class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow transition-transform"
                    ></span>
                </div>
                <span x-text="isPremium ? '★ Premium' : 'Free'" class="text-sm font-medium text-gray-700"></span>
            </label>
            {{-- Hidden input carries the actual value --}}
            <input type="hidden" name="is_premium" :value="isPremium ? '1' : '0'">
        </div>

        {{-- Status --}}
        <div>
            <x-input-label for="status" :value="__('Status')" />
            <select
                id="status"
                name="status"
                x-model="status"
                class="mt-1 rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
            >
                <option value="draft">Draft</option>
                <option value="published">Published</option>
            </select>
            <x-input-error :messages="$errors->get('status')" class="mt-2" />
        </div>

        {{-- Published at (shown only when status = published) --}}
        <div x-show="status === 'published'" x-transition>
            <x-input-label for="published_at" :value="__('Publish Date')" />
            <x-text-input
                id="published_at"
                name="published_at"
                type="datetime-local"
                class="mt-1 block"
                :value="old('published_at', isset($article->published_at) ? $article->published_at->format('Y-m-d\TH:i') : '')"
            />
            <x-input-error :messages="$errors->get('published_at')" class="mt-2" />
        </div>
    </div>

</div>
