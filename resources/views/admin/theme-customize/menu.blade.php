<x-layouts.admin :title="$theme->name() . ' — Navigation Menu'">

    {{-- Breadcrumb --}}
    <div class="mb-6">
        <div class="flex items-center gap-2 text-sm text-gray-500 mb-1">
            <a href="{{ route('admin.themes.index') }}" class="hover:text-gray-700">Themes</a>
            <span>/</span>
            <a href="{{ route('admin.theme-customize.index', $theme->slug()) }}" class="hover:text-gray-700">{{ $theme->name() }}</a>
            <span>/</span>
            <span>Navigation Menu</span>
        </div>
        <h2 class="text-xl font-bold text-gray-900">Navigation Menu</h2>
        <p class="text-sm text-gray-500 mt-0.5">Custom links for the <span class="font-medium">{{ $theme->name() }}</span> navigation bar.</p>
    </div>

    @if (session('success'))
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            <svg class="h-4 w-4 shrink-0 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">

        {{-- ── Custom links form ──────────────────────────────────────────── --}}
        <div class="xl:col-span-2">
            <form
                method="POST"
                action="{{ route('admin.theme-customize.menu.update', $theme->slug()) }}"
                x-data="{
                    items: {{ Js::from($items) }},
                    add() {
                        this.items.push({ label: '', url: '', open_new_tab: false });
                        this.$nextTick(() => {
                            const inputs = this.$el.querySelectorAll('[data-label-input]');
                            inputs[inputs.length - 1]?.focus();
                        });
                    },
                    remove(index) { this.items.splice(index, 1); },
                    moveUp(index) {
                        if (index === 0) return;
                        [this.items[index - 1], this.items[index]] = [this.items[index], this.items[index - 1]];
                    },
                    moveDown(index) {
                        if (index >= this.items.length - 1) return;
                        [this.items[index], this.items[index + 1]] = [this.items[index + 1], this.items[index]];
                    },
                }"
            >
                @csrf

                <div class="overflow-hidden rounded-2xl bg-white shadow">
                    <div class="border-b border-gray-100 px-6 py-4 flex items-center justify-between">
                        <div>
                            <h3 class="text-sm font-semibold text-gray-900">Custom Links</h3>
                            <p class="text-xs text-gray-400 mt-0.5">Appear in the nav bar alongside plugin-contributed links.</p>
                        </div>
                        <button type="button" @click="add()"
                                class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-50 border border-indigo-200 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-100 transition">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                            </svg>
                            Add link
                        </button>
                    </div>

                    <div class="divide-y divide-gray-50 px-4 py-2">

                        <template x-if="items.length === 0">
                            <div class="py-10 text-center text-sm text-gray-400">
                                No custom links yet. Click "Add link" to get started.
                            </div>
                        </template>

                        <template x-for="(item, index) in items" :key="index">
                            <div class="flex items-center gap-3 py-3">

                                {{-- Reorder --}}
                                <div class="flex flex-col gap-0.5 shrink-0">
                                    <button type="button" @click="moveUp(index)"
                                            :disabled="index === 0"
                                            :class="index === 0 ? 'opacity-20 cursor-not-allowed' : 'hover:text-gray-700'"
                                            class="p-0.5 text-gray-400 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                                        </svg>
                                    </button>
                                    <button type="button" @click="moveDown(index)"
                                            :disabled="index >= items.length - 1"
                                            :class="index >= items.length - 1 ? 'opacity-20 cursor-not-allowed' : 'hover:text-gray-700'"
                                            class="p-0.5 text-gray-400 transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>
                                    </button>
                                </div>

                                {{-- Label --}}
                                <div class="w-36 shrink-0">
                                    <input type="text" :name="`items[${index}][label]`" x-model="item.label"
                                           data-label-input placeholder="Label" maxlength="60"
                                           class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400">
                                </div>

                                {{-- URL --}}
                                <div class="flex-1 min-w-0">
                                    <input type="text" :name="`items[${index}][url]`" x-model="item.url"
                                           placeholder="/about or https://..." maxlength="500"
                                           class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400">
                                </div>

                                {{-- New tab --}}
                                <label class="flex items-center gap-1.5 cursor-pointer shrink-0" title="Open in new tab">
                                    <input type="checkbox" :name="`items[${index}][open_new_tab]`"
                                           x-model="item.open_new_tab" value="1"
                                           class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-400">
                                    <span class="text-xs text-gray-500 whitespace-nowrap">New tab</span>
                                </label>

                                {{-- Remove --}}
                                <button type="button" @click="remove(index)"
                                        class="shrink-0 p-1.5 text-gray-400 hover:text-red-500 hover:bg-red-50 rounded-lg transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                    </svg>
                                </button>

                            </div>
                        </template>

                    </div>

                    <div class="border-t border-gray-100 px-6 py-3 flex items-center justify-between">
                        <a href="{{ route('admin.theme-customize.index', $theme->slug()) }}"
                           class="text-sm text-gray-500 hover:text-gray-700 transition-colors">
                            ← Back to Workspace
                        </a>
                        <button type="submit"
                                class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition">
                            Save Menu
                        </button>
                    </div>

                </div>

                @if ($errors->any())
                    <div class="mt-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3">
                        <ul class="list-inside list-disc text-xs text-red-700 space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

            </form>
        </div>

        {{-- ── Plugin links (read-only) ────────────────────────────────────── --}}
        <div class="space-y-4">
            <div class="overflow-hidden rounded-2xl bg-white shadow">
                <div class="border-b border-gray-100 px-6 py-4">
                    <h3 class="text-sm font-semibold text-gray-900">Plugin Links</h3>
                    <p class="text-xs text-gray-400 mt-0.5">Registered by active plugins — read-only.</p>
                </div>
                <div class="divide-y divide-gray-50 px-4 py-2">
                    @forelse ($pluginItems as $item)
                        <div class="flex items-center gap-3 py-3">
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-700 truncate">{{ $item['label'] }}</p>
                                <p class="text-xs text-gray-400 truncate">{{ $item['route'] }}</p>
                            </div>
                            @if (!empty($item['authOnly']))
                                <span class="shrink-0 rounded-full bg-gray-100 border border-gray-200 px-2 py-0.5 text-[10px] font-medium text-gray-500">Auth only</span>
                            @endif
                        </div>
                    @empty
                        <div class="py-8 text-center text-sm text-gray-400">No active plugins contribute nav links.</div>
                    @endforelse
                </div>
            </div>

            <div class="rounded-xl border border-amber-100 bg-amber-50 px-4 py-3 text-xs text-amber-700">
                <p class="font-semibold mb-1">Theme-scoped</p>
                <p>These links are saved to this theme only. Switching to a different theme uses its own menu settings.</p>
            </div>
        </div>

    </div>

</x-layouts.admin>
