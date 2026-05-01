<x-layouts.admin title="Dashboard">

    {{-- Welcome banner --}}
    @php
        $hour = now()->hour;
        $greeting = match(true) {
            $hour < 12 => 'Good morning',
            $hour < 17 => 'Good afternoon',
            default    => 'Good evening',
        };
        $authUser = Auth::user();
        $roleColors = [
            'admin'  => 'indigo',
            'author' => 'blue',
            'member' => 'green',
            'guest'  => 'gray',
        ];
        $roleColor = $roleColors[$authUser?->role?->value ?? 'guest'] ?? 'gray';
    @endphp

    <div class="mb-8 flex flex-wrap items-center justify-between gap-3">
        <div>
            <h1 class="text-2xl font-bold text-gray-800">{{ $greeting }}, {{ $authUser?->name }}!</h1>
            <p class="mt-1 text-sm text-gray-500">{{ now()->format('l, F j, Y') }}</p>
        </div>
        <span class="inline-flex items-center rounded-full bg-{{ $roleColor }}-100 px-3 py-1 text-xs font-semibold text-{{ $roleColor }}-700 capitalize">
            {{ $authUser?->role?->value ?? 'guest' }}
        </span>
    </div>

    {{-- Stats grid --}}
    @if ($totalUsers !== null || count($widgets) > 0)
        <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">

            @if ($totalUsers !== null)
                <x-admin.stat-card label="Total Users" :value="$totalUsers" color="indigo" />
            @endif

            @foreach ($widgets as $widget)
                @if ($widget->urgent && $widget->href)
                    <a href="{{ $widget->href }}"
                       class="flex flex-col justify-between rounded-2xl bg-yellow-50 p-6 shadow hover:bg-yellow-100 transition">
                        <p class="text-sm font-medium text-yellow-700">{{ $widget->label }}</p>
                        <p class="mt-2 text-3xl font-bold text-yellow-600">{{ $widget->value }}</p>
                        @if ($widget->description)
                            <p class="mt-1 text-xs text-yellow-500">{{ $widget->description }}</p>
                        @endif
                    </a>
                @else
                    <x-admin.stat-card
                        :label="$widget->label"
                        :value="$widget->value"
                        :color="$widget->color"
                    >
                        @if ($widget->description)
                            <x-slot name="sub">{{ $widget->description }}</x-slot>
                        @endif
                    </x-admin.stat-card>
                @endif
            @endforeach

        </div>
    @else
        <p class="text-sm text-gray-400">No active plugins with dashboard widgets.</p>
    @endif

    {{-- Quick actions --}}
    <div class="mt-8 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">

        @if (Auth::user()?->isAdmin())
            <a href="{{ route('admin.users.index') }}"
               class="flex items-center gap-4 rounded-2xl bg-white p-5 shadow hover:bg-gray-50 transition">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-100 text-indigo-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M17 20h5v-1a4 4 0 00-5-3.87M9 20H4v-1a4 4 0 015-3.87m6-4a4 4 0 11-8 0 4 4 0 018 0zm6 0a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-800">Manage Users</p>
                    <p class="text-xs text-gray-400">Edit roles &amp; memberships</p>
                </div>
            </a>

            @if (Route::has('admin.plugins.index'))
                <a href="{{ route('admin.plugins.index') }}"
                   class="flex items-center gap-4 rounded-2xl bg-white p-5 shadow hover:bg-gray-50 transition">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-purple-100 text-purple-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M11 4a2 2 0 114 0v1a1 1 0 001 1h3a1 1 0 011 1v3a1 1 0 01-1 1h-1a2 2 0 100 4h1a1 1 0 011 1v3a1 1 0 01-1 1h-3a1 1 0 01-1-1v-1a2 2 0 10-4 0v1a1 1 0 01-1 1H7a1 1 0 01-1-1v-3a1 1 0 00-1-1H4a2 2 0 110-4h1a1 1 0 001-1V7a1 1 0 011-1h3a1 1 0 001-1V4z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Plugins</p>
                        <p class="text-xs text-gray-400">Activate &amp; manage plugins</p>
                    </div>
                </a>
            @endif

            @if (Route::has('admin.themes.index'))
                <a href="{{ route('admin.themes.index') }}"
                   class="flex items-center gap-4 rounded-2xl bg-white p-5 shadow hover:bg-gray-50 transition">
                    <div class="flex h-10 w-10 items-center justify-center rounded-full bg-pink-100 text-pink-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/>
                        </svg>
                    </div>
                    <div>
                        <p class="font-semibold text-gray-800">Themes</p>
                        <p class="text-xs text-gray-400">Switch or upload themes</p>
                    </div>
                </a>
            @endif
        @endif

        @if (Route::has('admin.articles.index'))
            <a href="{{ route('admin.articles.index') }}"
               class="flex items-center gap-4 rounded-2xl bg-white p-5 shadow hover:bg-gray-50 transition">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-100 text-indigo-600">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                              d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0119 9.414V19a2 2 0 01-2 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="font-semibold text-gray-800">Manage Articles</p>
                    <p class="text-xs text-gray-400">Edit, publish, delete</p>
                </div>
            </a>
        @endif

    </div>

</x-layouts.admin>
