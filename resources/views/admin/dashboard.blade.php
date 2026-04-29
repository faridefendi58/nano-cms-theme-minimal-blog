<x-layouts.admin title="Dashboard">

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-6">
        @if (Auth::user()->isAdmin())
        <x-admin.stat-card
            label="Total Users"
            :value="$stats['total_users']"
            color="indigo"
        />
        <x-admin.stat-card
            label="Active Members"
            :value="$stats['active_members']"
            color="green"
        />
        <x-admin.stat-card
            label="Pending Payments"
            :value="$stats['pending_payments']"
            color="yellow"
        />
        @endif
        <x-admin.stat-card
            label="Total Articles"
            :value="$stats['total_articles']"
            color="indigo"
        />
        <x-admin.stat-card
            label="Published"
            :value="$stats['published_articles']"
            color="green"
        />
        <x-admin.stat-card
            label="Premium"
            :value="$stats['premium_articles']"
            color="yellow"
        />
    </div>

    {{-- Quick links --}}
    <div class="mt-8 grid gap-4 sm:grid-cols-3">
        @if ($stats['pending_payments'] > 0 && Route::has('admin.payments.index'))
            <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}"
               class="flex items-center gap-4 rounded-2xl bg-yellow-50 p-5 shadow hover:bg-yellow-100 transition">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-yellow-200 text-yellow-700 text-lg font-bold">
                    {{ $stats['pending_payments'] }}
                </div>
                <div>
                    <p class="font-semibold text-yellow-800">Payments awaiting review</p>
                    <p class="text-xs text-yellow-600">Click to review</p>
                </div>
            </a>
        @endif

        @if (Auth::user()->isAdmin())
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
                <p class="text-xs text-gray-400">Edit roles & memberships</p>
            </div>
        </a>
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
