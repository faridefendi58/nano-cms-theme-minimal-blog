<x-layouts.admin title="Plugins">

    {{-- ------------------------------------------------------------------ --}}
    {{-- Page header                                                         --}}
    {{-- ------------------------------------------------------------------ --}}
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Plugins</h2>
            <p class="text-sm text-gray-500 mt-0.5">
                {{ $discovered->count() }} plugin{{ $discovered->count() !== 1 ? 's' : '' }} discovered
            </p>
        </div>

        {{-- Header actions --}}
        <div class="flex items-center gap-2" x-data="{ uploadOpen: false }">

            {{-- Upload Plugin button --}}
            <button
                type="button"
                @click="uploadOpen = true"
                class="inline-flex items-center gap-1.5 rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 transition"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                </svg>
                Upload Plugin
            </button>

            {{-- Add Plugin (marketplace) — shown only when route is registered --}}
            @if (Route::has('admin.plugins.marketplace'))
                <a
                    href="{{ route('admin.plugins.marketplace') }}"
                    class="inline-flex items-center gap-1.5 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 transition"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4v16m8-8H4"/>
                    </svg>
                    Add Plugin
                </a>
            @endif

            {{-- ---------------------------------------------------------- --}}
            {{-- Upload Modal                                                --}}
            {{-- ---------------------------------------------------------- --}}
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
                            <h3 class="text-base font-semibold text-gray-900">Upload Plugin</h3>
                            <p class="mt-0.5 text-sm text-gray-500">
                                Install a plugin from a ZIP archive. Max 20 MB.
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
                        action="{{ route('admin.plugins.upload') }}"
                        enctype="multipart/form-data"
                        x-data="dropzone()"
                    >
                        @csrf

                        <div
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
                                name="plugin_zip"
                                accept=".zip"
                                class="absolute inset-0 cursor-pointer opacity-0"
                                @change="handleFile($event)"
                                x-ref="fileInput"
                            >
                        </div>

                        @error('plugin_zip')
                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                        @enderror

                        <div class="mt-5 flex gap-2">
                            <button
                                type="submit"
                                class="flex-1 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition disabled:opacity-50"
                                :disabled="!fileName"
                            >
                                Install Plugin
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

    @if ($discovered->isEmpty())
        <div class="rounded-xl border border-dashed border-gray-200 bg-gray-50 py-20 text-center">
            <p class="text-gray-400 text-sm">No plugins found in the <code>plugins/</code> directory.</p>
            <p class="mt-2 text-sm text-gray-400">Upload a plugin ZIP above to get started.</p>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($discovered as $plugin)
                @php
                    $isActive  = in_array($plugin->slug(), $activeSlugs, true);
                    $blockers  = $dependents[$plugin->slug()] ?? [];
                    $canToggle = ! ($isActive && $blockers !== []);
                @endphp

                <div @class([
                    'flex flex-col rounded-2xl border bg-white shadow-sm transition-shadow hover:shadow-md',
                    'border-indigo-200 ring-1 ring-indigo-200' => $isActive,
                    'border-gray-200' => ! $isActive,
                ])>
                    {{-- Card header --}}
                    <div class="flex items-start justify-between p-5">
                        <div class="flex items-center gap-3">
                            <div @class([
                                'flex h-10 w-10 items-center justify-center rounded-xl text-lg font-bold',
                                'bg-indigo-100 text-indigo-600' => $isActive,
                                'bg-gray-100 text-gray-400' => ! $isActive,
                            ])>
                                {{ strtoupper(substr($plugin->name(), 0, 1)) }}
                            </div>
                            <div>
                                <p class="font-semibold text-gray-900 text-sm leading-tight">{{ $plugin->name() }}</p>
                                <p class="text-xs text-gray-400">v{{ $plugin->version() }}</p>
                            </div>
                        </div>

                        {{-- Active badge --}}
                        @if ($isActive)
                            <span class="inline-flex items-center gap-1 rounded-full bg-green-50 px-2.5 py-0.5 text-xs font-semibold text-green-700 border border-green-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                Active
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 rounded-full bg-gray-50 px-2.5 py-0.5 text-xs font-semibold text-gray-500 border border-gray-200">
                                Inactive
                            </span>
                        @endif
                    </div>

                    {{-- Requires --}}
                    @if ($plugin->requires())
                        <div class="mx-5 mb-3 rounded-lg bg-blue-50 px-3 py-2 text-xs text-blue-700">
                            Requires: {{ implode(', ', $plugin->requires()) }}
                        </div>
                    @endif

                    {{-- Dependency warning --}}
                    @if ($isActive && $blockers !== [])
                        <div class="mx-5 mb-3 rounded-lg bg-amber-50 px-3 py-2 text-xs text-amber-700">
                            Required by: {{ implode(', ', $blockers) }}
                        </div>
                    @endif

                    {{-- Action --}}
                    <div class="mt-auto border-t border-gray-100 px-5 py-3">
                        @if ($canToggle)
                            <form
                                id="plugin-toggle-{{ $plugin->slug() }}"
                                method="POST"
                                action="{{ route('admin.plugins.toggle', $plugin->slug()) }}"
                            >
                                @csrf
                                <button
                                    type="button"
                                    @click="$dispatch('confirm-action', {
                                        title:       '{{ $isActive ? 'Disable' : 'Enable' }} {{ addslashes($plugin->name()) }}',
                                        message:     '{{ $isActive
                                            ? 'Its routes and views will become unavailable until re-enabled.'
                                            : 'The plugin will be activated and its routes will become available.' }}',
                                        formId:      'plugin-toggle-{{ $plugin->slug() }}',
                                        confirmText: '{{ $isActive ? 'Disable' : 'Enable' }}',
                                        variant:     '{{ $isActive ? 'danger' : 'primary' }}',
                                    })"
                                    @class([
                                        'w-full rounded-lg px-4 py-2 text-sm font-medium transition',
                                        'bg-red-50 text-red-600 hover:bg-red-100' => $isActive,
                                        'bg-indigo-600 text-white hover:bg-indigo-700' => ! $isActive,
                                    ])
                                >
                                    {{ $isActive ? 'Disable' : 'Enable' }}
                                </button>
                            </form>
                        @else
                            <button type="button" disabled
                                    class="w-full cursor-not-allowed rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-400">
                                Required by active plugin
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</x-layouts.admin>
