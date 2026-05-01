<x-layouts.admin title="Themes">

    {{-- ------------------------------------------------------------------ --}}
    {{-- Page header                                                         --}}
    {{-- ------------------------------------------------------------------ --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Themes</h2>
            <p class="text-sm text-gray-500 mt-0.5">
                {{ $discovered->count() }} theme{{ $discovered->count() !== 1 ? 's' : '' }} installed
            </p>
        </div>

        {{-- Header actions --}}
        <div class="flex items-center gap-2" x-data="{ uploadOpen: false }">

            {{-- Upload Theme button --}}
            <button
                type="button"
                @click="uploadOpen = true"
                class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 transition"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
                Upload Theme
            </button>

            {{-- Add Theme (marketplace) button --}}
            <a
                href="{{ route('admin.themes.marketplace') }}"
                class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M12 4v16m8-8H4"/>
                </svg>
                Add Theme
            </a>

            {{-- ---------------------------------------------------------------- --}}
            {{-- Upload Modal                                                      --}}
            {{-- ---------------------------------------------------------------- --}}
            <div
                x-show="uploadOpen"
                x-cloak
                class="fixed inset-0 z-50 flex items-center justify-center p-4"
                @keydown.escape.window="uploadOpen = false"
            >
                {{-- Backdrop --}}
                <div
                    class="absolute inset-0 bg-gray-900/50 backdrop-blur-sm"
                    @click="uploadOpen = false"
                ></div>

                {{-- Dialog --}}
                <div
                    class="relative z-10 w-full max-w-md rounded-2xl bg-white p-6 shadow-xl"
                    @click.stop
                >
                    <div class="mb-4 flex items-start justify-between">
                        <div>
                            <h3 class="text-base font-semibold text-gray-900">Upload Theme</h3>
                            <p class="mt-0.5 text-sm text-gray-500">
                                Install a theme from a ZIP archive. Max 20 MB.
                            </p>
                        </div>
                        <button
                            type="button"
                            @click="uploadOpen = false"
                            class="rounded-md p-1 text-gray-400 hover:text-gray-600 hover:bg-gray-100 transition"
                        >
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <form
                        method="POST"
                        action="{{ route('admin.themes.upload') }}"
                        enctype="multipart/form-data"
                    >
                        @csrf

                        <div
                            x-data="dropzone()"
                            class="relative flex flex-col items-center justify-center rounded-xl border-2 border-dashed px-6 py-10 transition"
                            :class="dragging ? 'border-indigo-400 bg-indigo-50' : 'border-gray-300 bg-gray-50 hover:border-gray-400'"
                            @dragover.prevent="dragging = true"
                            @dragleave.prevent="dragging = false"
                            @drop.prevent="handleDrop($event)"
                        >
                            <svg class="mb-3 h-10 w-10 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                            </svg>

                            <p class="text-sm font-medium text-gray-700" x-text="fileName || 'Drop ZIP here or click to browse'"></p>
                            <p class="mt-1 text-xs text-gray-400">Only .zip files are accepted</p>

                            <input
                                type="file"
                                name="theme_zip"
                                accept=".zip"
                                class="absolute inset-0 cursor-pointer opacity-0"
                                @change="handleFile($event)"
                                x-ref="fileInput"
                            >
                        </div>

                        @error('theme_zip')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <div class="mt-5 flex gap-2">
                            <button
                                type="submit"
                                class="flex-1 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition disabled:opacity-50"
                                :disabled="!fileName"
                            >
                                Install Theme
                            </button>
                            <button
                                type="button"
                                @click="uploadOpen = false"
                                class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50 transition"
                            >
                                Cancel
                            </button>
                        </div>
                    </form>
                </div>
            </div>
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

    {{-- Warning: active theme has unmet plugin dependencies --}}
    @if (! empty($activeDepsUnmet))
        <div class="mb-4 rounded-lg bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-800">
            <strong class="font-semibold">Plugin dependencies missing.</strong>
            The active theme requires the following plugins which are not installed:
            <span class="font-mono font-medium">{{ implode(', ', $activeDepsUnmet) }}</span>.
            Install them from the
            <a href="{{ route('admin.plugins.index') }}"
               class="underline decoration-amber-700/50 hover:decoration-amber-700 font-semibold">
                Plugins page
            </a>
            to ensure the theme works correctly.
        </div>
    @endif

    {{-- ------------------------------------------------------------------ --}}
    {{-- Search filter                                                       --}}
    {{-- ------------------------------------------------------------------ --}}
    <div
        x-data="themeSearch()"
        class="space-y-6"
    >
        @if ($discovered->isNotEmpty())
            <div class="relative max-w-sm">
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
                    class="block w-full rounded-lg border border-gray-200 bg-white py-2 pl-9 pr-4 text-sm text-gray-700
                           placeholder-gray-400 shadow-sm focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 outline-none"
                >
            </div>
        @endif

        @if ($discovered->isEmpty())
            <div class="rounded-xl border border-dashed border-gray-200 bg-gray-50 py-20 text-center">
                <p class="text-gray-400 text-sm">No themes found in the <code>themes/</code> directory.</p>
                <a href="{{ route('admin.themes.marketplace') }}"
                   class="mt-3 inline-flex items-center gap-1 text-sm font-medium text-indigo-600 hover:underline">
                    Browse the marketplace
                </a>
            </div>
        @else
            <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                @foreach ($discovered as $theme)
                    @php
                        $isActive = $theme->slug() === $activeSlug;
                        $db       = $dbThemes->get($theme->slug());
                    @endphp

                    <div
                        data-theme-name="{{ strtolower($theme->name()) }}"
                        x-show="isVisible($el)"
                        @class([
                            'flex flex-col rounded-2xl border bg-white shadow-sm transition-shadow hover:shadow-md overflow-hidden',
                            'border-amber-300 ring-1 ring-amber-300' => $isActive,
                            'border-gray-200' => ! $isActive,
                        ])
                    >
                        {{-- Screenshot preview --}}
                        <div class="relative h-44 overflow-hidden bg-gradient-to-br from-gray-100 to-gray-200">
                            <img
                                src="{{ route('admin.themes.screenshot', $theme->slug()) }}"
                                alt="{{ $theme->name() }} preview"
                                class="h-full w-full object-cover"
                                loading="lazy"
                                onerror="this.style.display='none'; this.nextElementSibling.classList.remove('hidden')"
                            >
                            {{-- Placeholder shown when no screenshot exists --}}
                            <div class="hidden absolute inset-0 flex flex-col items-center justify-center gap-2">
                                <svg class="h-10 w-10 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1"
                                          d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0
                                          0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0
                                          012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                                </svg>
                                <p class="text-xs text-gray-400">No preview available</p>
                            </div>
                            {{-- Active overlay badge --}}
                            @if ($isActive)
                                <div class="absolute top-2 right-2">
                                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-500 px-2.5 py-0.5
                                                 text-xs font-semibold text-white shadow">
                                        <span class="w-1.5 h-1.5 rounded-full bg-white opacity-80"></span>
                                        Active
                                    </span>
                                </div>
                            @endif
                        </div>

                        {{-- Card header --}}
                        <div class="flex items-start justify-between p-5">
                            <div class="flex items-center gap-3">
                                <div @class([
                                    'flex h-10 w-10 items-center justify-center rounded-xl text-lg font-bold shrink-0',
                                    'bg-amber-100 text-amber-600' => $isActive,
                                    'bg-gray-100 text-gray-400' => ! $isActive,
                                ])>
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                              d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4
                                              4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2
                                              2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                                    </svg>
                                </div>
                                <div>
                                    <p class="font-semibold text-gray-900 text-sm leading-tight">{{ $theme->name() }}</p>
                                    <p class="text-xs text-gray-400">v{{ $theme->version() }}
                                        @if ($db && $db->installed_at)
                                            · installed {{ \Carbon\Carbon::parse($db->installed_at)->diffForHumans() }}
                                        @endif
                                    </p>
                                </div>
                            </div>

                            {{-- Status badge (inactive only — active shown on image) --}}
                            @if (! $isActive)
                                <span class="inline-flex items-center gap-1 rounded-full bg-gray-50 px-2.5 py-0.5
                                             text-xs font-semibold text-gray-500 border border-gray-200 shrink-0">
                                    Inactive
                                </span>
                            @endif
                        </div>

                        {{-- Plugin dependencies --}}
                        @php $deps = $themeDeps[$theme->slug()] ?? []; @endphp
                        @if (! empty($deps))
                            <div class="mx-5 mb-3 flex flex-wrap items-center gap-1.5">
                                <span class="text-xs text-gray-400 font-medium shrink-0">Requires:</span>
                                @foreach ($deps as $pluginSlug => $depStatus)
                                    @php
                                        $dotColor  = match ($depStatus) {
                                            'active'      => 'bg-emerald-500',
                                            'will_enable' => 'bg-amber-400',
                                            default       => 'bg-red-400',
                                        };
                                        $textColor = match ($depStatus) {
                                            'active'      => 'text-emerald-700 bg-emerald-50 border-emerald-200',
                                            'will_enable' => 'text-amber-700 bg-amber-50 border-amber-200',
                                            default       => 'text-red-700 bg-red-50 border-red-200',
                                        };
                                        $tooltip = match ($depStatus) {
                                            'active'      => 'Active',
                                            'will_enable' => 'Will be auto-enabled on activation',
                                            default       => 'Not installed — activation blocked',
                                        };
                                    @endphp
                                    <span
                                        title="{{ $tooltip }}"
                                        class="inline-flex items-center gap-1 rounded-full border px-2 py-0.5
                                               text-xs font-medium {{ $textColor }}"
                                    >
                                        <span class="w-1.5 h-1.5 rounded-full {{ $dotColor }}"></span>
                                        {{ ucfirst($pluginSlug) }}
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        {{-- Theme config preview --}}
                        @if ($theme->config())
                            <div class="mx-5 mb-3 flex flex-wrap gap-2">
                                @foreach ($theme->config() as $key => $value)
                                    <span class="rounded-md bg-gray-50 border border-gray-200 px-2 py-0.5 text-xs text-gray-600">
                                        {{ $key }}: <span class="font-medium">{{ is_bool($value) ? ($value ? 'yes' : 'no') : $value }}</span>
                                    </span>
                                @endforeach
                            </div>
                        @endif

                        {{-- Actions --}}
                        <div class="mt-auto border-t border-gray-100 px-5 py-3 flex gap-2">
                            @if ($isActive)
                                <a href="{{ route('admin.theme-customize.index', $theme->slug()) }}"
                                   class="flex-1 text-center rounded-lg border border-indigo-200 bg-indigo-50 px-4 py-2
                                          text-sm font-medium text-indigo-700 hover:bg-indigo-100 transition">
                                    Customize
                                </a>
                            @else
                                <form
                                    id="activate-form-{{ $theme->slug() }}"
                                    method="POST"
                                    action="{{ route('admin.themes.activate', $theme->slug()) }}"
                                    class="flex-1"
                                >
                                    @csrf
                                    <button
                                        type="button"
                                        @click="$dispatch('confirm-action', {
                                            title:       'Activate theme',
                                            message:     'Switch to {{ addslashes($theme->name()) }}? The view cache will be cleared.',
                                            formId:      'activate-form-{{ $theme->slug() }}',
                                            confirmText: 'Activate',
                                            variant:     'warning',
                                        })"
                                        class="w-full rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white
                                               hover:bg-amber-600 transition"
                                    >
                                        Activate
                                    </button>
                                </form>
                                <a href="{{ route('admin.theme-customize.index', $theme->slug()) }}"
                                   class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-medium
                                          text-gray-600 hover:bg-gray-50 transition"
                                   title="Customize this theme">
                                    Customize
                                </a>
                            @endif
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
        @endif
    </div>

    @push('scripts')
    <script>
        function themeSearch() {
            return {
                search: '',
                isVisible(el) {
                    if (this.search.trim() === '') return true;
                    const name = (el.dataset.themeName || '').toLowerCase();
                    return name.includes(this.search.toLowerCase().trim());
                },
                get noResults() {
                    if (this.search.trim() === '') return false;
                    const cards = document.querySelectorAll('[data-theme-name]');
                    return [...cards].every(el => !this.isVisible(el));
                },
            };
        }

        function dropzone() {
            return {
                dragging: false,
                fileName: '',
                handleDrop(event) {
                    this.dragging = false;
                    const file = event.dataTransfer.files[0];
                    if (file) {
                        const dt = new DataTransfer();
                        dt.items.add(file);
                        this.$refs.fileInput.files = dt.files;
                        this.fileName = file.name;
                    }
                },
                handleFile(event) {
                    const file = event.target.files[0];
                    this.fileName = file ? file.name : '';
                },
            };
        }
    </script>
    @endpush

</x-layouts.admin>

