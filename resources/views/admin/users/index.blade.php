<x-layouts.admin title="Users">

    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        {{-- Search form --}}
        <form method="GET" action="{{ route('admin.users.index') }}" class="flex gap-2">
            <input
                type="search"
                name="search"
                value="{{ $search }}"
                placeholder="Search name or email…"
                class="rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400"
            >
            <button type="submit"
                    class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                Search
            </button>
            @if ($search)
                <a href="{{ route('admin.users.index') }}"
                   class="rounded-lg border border-gray-300 px-4 py-2 text-sm text-gray-600 hover:bg-gray-50">
                    Clear
                </a>
            @endif
        </form>

        <p class="text-sm text-gray-400">{{ $users->total() }} users total</p>
    </div>

    <div class="overflow-hidden rounded-2xl bg-white shadow">
        @if ($users->isEmpty())
            <p class="px-6 py-10 text-center text-sm text-gray-400">No users found.</p>
        @else
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-6 py-3">User</th>
                        <th class="px-6 py-3">Role</th>
                        <th class="px-6 py-3">Membership</th>
                        <th class="px-6 py-3">Joined</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($users as $user)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <p class="font-medium text-gray-800">{{ $user->name }}</p>
                                <p class="text-xs text-gray-400">{{ $user->email }}</p>
                            </td>
                            <td class="px-6 py-4">
                                <x-admin.badge :color="match($user->role->value) {
                                    'admin'  => 'indigo',
                                    'author' => 'indigo',
                                    'member' => 'green',
                                    default  => 'gray',
                                }">
                                    {{ ucfirst($user->role->value) }}
                                </x-admin.badge>
                            </td>
                            <td class="px-6 py-4">
                                <x-admin.badge :color="$user->hasActiveMembership() ? 'green' : 'gray'">
                                    {{ ucfirst($user->membership_status->value) }}
                                </x-admin.badge>
                            </td>
                            <td class="px-6 py-4 text-gray-500">
                                {{ $user->created_at->format('M j, Y') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div x-data="{ open: false }" class="relative inline-block">
                                    <button
                                        @click="open = !open"
                                        @keydown.escape="open = false"
                                        class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 hover:bg-gray-100"
                                    >
                                        Actions ▾
                                    </button>

                                    <div
                                        x-show="open"
                                        @click.outside="open = false"
                                        x-transition
                                        class="absolute right-0 z-10 mt-1 w-36 rounded-xl bg-white py-1 shadow-lg ring-1 ring-black/5"
                                    >
                                        <a href="{{ route('admin.users.edit', $user) }}"
                                           class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">
                                            Edit Role
                                        </a>

                                        @if ($user->id !== Auth::id())
                                            <button
                                                @click="open = false; $dispatch('open-modal', 'del-user-{{ $user->id }}')"
                                                class="block w-full px-4 py-2 text-left text-sm text-red-600 hover:bg-gray-50"
                                            >
                                                Delete
                                            </button>
                                        @endif
                                    </div>
                                </div>

                                {{-- Delete confirm modal --}}
                                @if ($user->id !== Auth::id())
                                    <x-admin.confirm-modal
                                        :id="'del-user-' . $user->id"
                                        title="Delete User"
                                        :message="'Delete ' . $user->name . '? This action cannot be undone.'"
                                        :action="route('admin.users.destroy', $user)"
                                        method="DELETE"
                                        confirm-label="Delete"
                                        :danger="true"
                                    />
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-6 py-4">
                {{ $users->links() }}
            </div>
        @endif
    </div>

</x-layouts.admin>
