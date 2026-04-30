<x-layouts.admin title="Themes">

    <div class="mb-6 flex items-center justify-between">
        <div>
            <h2 class="text-xl font-bold text-gray-900">Themes</h2>
            <p class="text-sm text-gray-500 mt-0.5">
                {{ $discovered->count() }} theme{{ $discovered->count() !== 1 ? 's' : '' }} discovered
            </p>
        </div>
    </div>

    @if ($discovered->isEmpty())
        <div class="rounded-xl border border-dashed border-gray-200 bg-gray-50 py-20 text-center">
            <p class="text-gray-400 text-sm">No themes found in the <code>themes/</code> directory.</p>
        </div>
    @else
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
            @foreach ($discovered as $theme)
                @php
                    $isActive = $theme->slug() === $activeSlug;
                    $db       = $dbThemes->get($theme->slug());
                @endphp

                <div @class([
                    'flex flex-col rounded-2xl border bg-white shadow-sm transition-shadow hover:shadow-md',
                    'border-amber-300 ring-1 ring-amber-300' => $isActive,
                    'border-gray-200' => ! $isActive,
                ])>
                    {{-- Card header --}}
                    <div class="flex items-start justify-between p-5">
                        <div class="flex items-center gap-3">
                            <div @class([
                                'flex h-10 w-10 items-center justify-center rounded-xl text-lg font-bold',
                                'bg-amber-100 text-amber-600' => $isActive,
                                'bg-gray-100 text-gray-400' => ! $isActive,
                            ])>
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                          d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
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

                        {{-- Active badge --}}
                        @if ($isActive)
                            <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 border border-amber-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                Active
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 rounded-full bg-gray-50 px-2.5 py-0.5 text-xs font-semibold text-gray-500 border border-gray-200">
                                Inactive
                            </span>
                        @endif
                    </div>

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

                    {{-- Action --}}
                    <div class="mt-auto border-t border-gray-100 px-5 py-3 flex gap-2">
                        @if ($isActive)
                            <a href="{{ route('admin.theme-customize.index', $theme->slug()) }}"
                               class="flex-1 text-center rounded-lg border border-indigo-200 bg-indigo-50 px-4 py-2 text-sm font-medium text-indigo-700 hover:bg-indigo-100 transition">
                                Customize
                            </a>
                        @else
                            <form method="POST" action="{{ route('admin.themes.activate', $theme->slug()) }}" class="flex-1">
                                @csrf
                                <button type="submit"
                                        class="w-full rounded-lg bg-amber-500 px-4 py-2 text-sm font-semibold text-white hover:bg-amber-600 transition"
                                        onclick="return confirm('Switch to &quot;{{ $theme->name() }}&quot;? The view cache will be cleared.')">
                                    Activate
                                </button>
                            </form>
                            <a href="{{ route('admin.theme-customize.index', $theme->slug()) }}"
                               class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50 transition"
                               title="Customize this theme">
                                Customize
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

</x-layouts.admin>
