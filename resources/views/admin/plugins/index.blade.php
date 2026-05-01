<x-layouts.admin title="Plugins">

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Plugins</h2>
            <p class="text-sm text-gray-500 mt-0.5">
                {{ $discovered->count() }} plugin{{ $discovered->count() !== 1 ? 's' : '' }} discovered
            </p>
        </div>
    </div>

    @if ($discovered->isEmpty())
        <div class="rounded-xl border border-dashed border-gray-200 bg-gray-50 py-20 text-center">
            <p class="text-gray-400 text-sm">No plugins found in the <code>plugins/</code> directory.</p>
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
