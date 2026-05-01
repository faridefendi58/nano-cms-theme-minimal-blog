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

        <div class="flex items-center gap-4">
            <p class="text-sm text-gray-400">{{ $users->total() }} users total</p>
            <a href="{{ route('admin.users.create') }}"
               class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                + New User
            </a>
        </div>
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
                        @php
                            $articleCount  = (int) ($articleCounts->get($user->id, 0));
                            $deleteMessage = $articleCount > 0
                                ? "This user has {$articleCount} article(s) that will become authorless. This action cannot be undone."
                                : 'This action cannot be undone.';
                            $flags = JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP;
                        @endphp
                        <tr class="hover:bg-gray-50"
                            x-data="{
                                deleteTitle: {{ json_encode('Delete ' . $user->name . '?', $flags) }},
                                deleteMsg:   {{ json_encode($deleteMessage, $flags) }},
                                deleteVariant: '{{ $articleCount > 0 ? 'warning' : 'danger' }}'
                            }"
                        >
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
                                {{-- Hidden delete form --}}
                                @if ($user->id !== Auth::id())
                                    <form
                                        id="delete-user-{{ $user->id }}"
                                        method="POST"
                                        action="{{ route('admin.users.destroy', $user) }}"
                                        class="hidden"
                                    >
                                        @csrf
                                        @method('DELETE')
                                    </form>
                                @endif

                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.users.edit', $user) }}"
                                       class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 hover:bg-gray-50">
                                        Edit
                                    </a>

                                    @if ($user->id !== Auth::id())
                                        <button
                                            @click="$dispatch('confirm-action', {
                                                title: deleteTitle,
                                                message: deleteMsg,
                                                formId: 'delete-user-{{ $user->id }}',
                                                confirmText: 'Delete',
                                                variant: deleteVariant
                                            })"
                                            class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50"
                                        >
                                            Delete
                                        </button>
                                    @endif
                                </div>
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
