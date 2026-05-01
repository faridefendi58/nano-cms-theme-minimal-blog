<x-layouts.admin title="Theme Marketplace">

    {{-- ------------------------------------------------------------------ --}}
    {{-- Page header                                                         --}}
    {{-- ------------------------------------------------------------------ --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.themes.index') }}"
                   class="text-sm text-gray-500 hover:text-gray-700 transition">Themes</a>
                <svg class="h-4 w-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                </svg>
                <span class="text-sm font-medium text-gray-900">Marketplace</span>
            </div>
            <h2 class="mt-1 text-xl font-bold text-gray-900">Theme Marketplace</h2>
            <p class="text-sm text-gray-500 mt-0.5">
                Browse and install themes from the official registry.
                <a href="{{ config('platform.theme_marketplace_url') }}" target="_blank" rel="noopener noreferrer"
                   class="ml-1 text-indigo-600 hover:underline text-xs">
                    View registry source ↗
                </a>
            </p>
        </div>

        {{-- Actions --}}
        <div class="flex items-center gap-2">
            {{-- Refresh cache --}}
            <form method="POST" action="{{ route('admin.themes.marketplace.refresh') }}">
                @csrf
                <button
                    type="submit"
                    class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-2
                           text-sm font-medium text-gray-600 shadow-sm hover:bg-gray-50 transition"
                    title="Refresh the cached registry"
                >
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003
                              8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Refresh
                </button>
            </form>

            <a href="{{ route('admin.themes.index') }}"
               class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-3 py-2
                      text-sm font-medium text-gray-600 shadow-sm hover:bg-gray-50 transition">
                ← Installed Themes
            </a>
        </div>
    </div>

    {{-- Flash messages --}}
    @if (session('success'))
        <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif
    @if (session('error'))
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    {{-- ------------------------------------------------------------------ --}}
    {{-- Content                                                             --}}
    {{-- ------------------------------------------------------------------ --}}
    @if ($available->isEmpty())
        <div class="rounded-xl border border-dashed border-gray-200 bg-gray-50 py-24 text-center">
            <svg class="mx-auto mb-4 h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                      d="M3 15a4 4 0 004 4h9a5 5 0 10-.1-9.999 5.002 5.002 0 10-9.78 2.096A4.001 4.001 0 003 15z"/>
            </svg>
            <p class="text-sm font-medium text-gray-600">No themes found in the marketplace</p>
            <p class="mt-1 text-xs text-gray-400">
                The registry may be unavailable or the
                <code class="rounded bg-gray-100 px-1 py-0.5">THEME_MARKETPLACE_URL</code>
                env variable is not configured.
            </p>
        </div>
    @else
        {{-- Search + filter bar --}}
        <div
            x-data="marketplaceSearch()"
            class="space-y-6"
        >
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">
                <div class="relative flex-1 max-w-sm">
                    <div class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
                        <svg class="h-4 w-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0"/>
                        </svg>
                    </div>
                    <input
                        type="text"
                        x-model="search"
                        placeholder="Search themes…"
                        class="block w-full rounded-lg border border-gray-200 bg-white py-2 pl-9 pr-4 text-sm
                               text-gray-700 placeholder-gray-400 shadow-sm focus:border-indigo-400
                               focus:ring-2 focus:ring-indigo-100 outline-none"
                    >
                </div>
                <p class="text-sm text-gray-500">
                    <span x-text="visibleCount()"></span> of {{ $available->count() }} themes
                </p>
            </div>

            <div class="grid gap-6 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($available as $theme)
                    @php
                        $slug        = $theme['slug'] ?? '';
                        $name        = $theme['name'] ?? $slug;
                        $description = $theme['description'] ?? '';
                        $version     = $theme['version'] ?? '';
                        $author      = $theme['author'] ?? '';
                        $previewUrl  = $theme['preview_url'] ?? '';
                        $requiresCms = $theme['requires_cms'] ?? '';
                        $tags        = $theme['tags'] ?? [];
                        $isInstalled = in_array($slug, $installedSlugs, true);
                    @endphp

                    <div
                        data-marketplace-name="{{ strtolower($name) }}"
                        data-marketplace-tags="{{ strtolower(implode(' ', is_array($tags) ? $tags : [])) }}"
                        x-show="isVisible($el)"
                        class="flex flex-col rounded-2xl border border-gray-200 bg-white shadow-sm
                               transition-shadow hover:shadow-md overflow-hidden"
                    >
                        {{-- Preview image --}}
                        @if ($previewUrl)
                            <div class="relative h-40 overflow-hidden bg-gray-100">
                                <img
                                    src="{{ $previewUrl }}"
                                    alt="{{ $name }} preview"
                                    class="h-full w-full object-cover"
                                    loading="lazy"
                                    onerror="this.parentElement.classList.add('hidden')"
                                >
                            </div>
                        @else
                            <div class="flex h-40 items-center justify-center bg-gradient-to-br from-gray-100 to-gray-200">
                                <svg class="h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                          d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0
                                          0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0
                                          012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                                </svg>
                            </div>
                        @endif

                        {{-- Card body --}}
                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <p class="truncate font-semibold text-gray-900 text-sm">{{ $name }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5">
                                        @if ($author) By {{ $author }} · @endif
                                        @if ($version) v{{ $version }} @endif
                                    </p>
                                </div>

                                @if ($isInstalled)
                                    <span class="shrink-0 inline-flex items-center gap-1 rounded-full bg-green-50
                                                 px-2.5 py-0.5 text-xs font-semibold text-green-700 border border-green-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                        Installed
                                    </span>
                                @endif
                            </div>

                            @if ($description)
                                <p class="mt-2 text-xs text-gray-500 leading-relaxed line-clamp-3">
                                    {{ $description }}
                                </p>
                            @endif

                            {{-- Tags --}}
                            @if (!empty($tags))
                                <div class="mt-3 flex flex-wrap gap-1.5">
                                    @foreach ((array) $tags as $tag)
                                        <span class="rounded-md bg-gray-100 px-2 py-0.5 text-xs text-gray-500">
                                            {{ $tag }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif

                            @if ($requiresCms)
                                <p class="mt-2 text-xs text-gray-400">Requires CMS {{ $requiresCms }}</p>
                            @endif

                            {{-- Action --}}
                            <div class="mt-auto pt-4">
                                @if ($isInstalled)
                                    <a href="{{ route('admin.themes.index') }}"
                                       class="block w-full text-center rounded-lg border border-gray-200 bg-gray-50
                                              px-4 py-2 text-sm font-medium text-gray-500 transition">
                                        View Installed
                                    </a>
                                @else
                                    <form
                                        method="POST"
                                        action="{{ route('admin.themes.marketplace.install', $slug) }}"
                                        x-data="{ loading: false }"
                                        @submit="loading = true"
                                    >
                                        @csrf
                                        <button
                                            type="submit"
                                            class="w-full rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold
                                                   text-white hover:bg-indigo-700 transition disabled:opacity-60"
                                            :disabled="loading"
                                        >
                                            <span x-show="!loading">Install Theme</span>
                                            <span x-show="loading" x-cloak>Installing…</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            {{-- Empty-search state --}}
            <p
                x-show="noResults"
                x-cloak
                class="py-16 text-center text-sm text-gray-400"
            >
                No themes match "<span x-text="search" class="font-medium text-gray-600"></span>".
            </p>
        </div>
    @endif

    @push('scripts')
    <script>
        function marketplaceSearch() {
            return {
                search: '',
                isVisible(el) {
                    if (this.search.trim() === '') return true;
                    const q     = this.search.toLowerCase().trim();
                    const name  = (el.dataset.marketplaceName || '').toLowerCase();
                    const tags  = (el.dataset.marketplaceTags || '').toLowerCase();
                    return name.includes(q) || tags.includes(q);
                },
                visibleCount() {
                    const cards = document.querySelectorAll('[data-marketplace-name]');
                    return [...cards].filter(el => this.isVisible(el)).length;
                },
                get noResults() {
                    return this.search.trim() !== '' && this.visibleCount() === 0;
                },
            };
        }
    </script>
    @endpush

</x-layouts.admin>
