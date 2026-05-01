<x-layouts.admin title="Plans">

    @if (session('success'))
        <div class="mb-6 rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm font-medium text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <div class="mb-6 flex items-center justify-between">
        <h2 class="text-lg font-semibold text-gray-700">Membership Plans</h2>
        <a href="{{ route('admin.plans.create') }}"
           class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700 transition">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
            </svg>
            New Plan
        </a>
    </div>

    <div class="overflow-hidden rounded-2xl bg-white shadow">
        @if ($plans->isEmpty())
            <p class="px-6 py-10 text-center text-sm text-gray-400">No plans yet. Create your first plan.</p>
        @else
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-6 py-3">Plan</th>
                        <th class="px-6 py-3">Price</th>
                        <th class="px-6 py-3">Duration</th>
                        <th class="px-6 py-3">Order</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Members</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($plans as $plan)
                        @php
                            $memberCount   = $plan->memberships()->count();
                            $flags         = JSON_HEX_QUOT | JSON_HEX_TAG | JSON_HEX_AMP;
                            $deleteMsg     = $memberCount > 0
                                ? "{$memberCount} member(s) are currently on this plan. This cannot be undone."
                                : 'This cannot be undone.';
                            $deleteVariant = $memberCount > 0 ? 'warning' : 'danger';
                        @endphp
                        <tr class="hover:bg-gray-50"
                            x-data="{
                                deleteTitle: {{ json_encode('Delete plan \'' . $plan->name . '\'?', $flags) }},
                                deleteMsg:   {{ json_encode($deleteMsg, $flags) }},
                                deleteVariant: '{{ $deleteVariant }}'
                            }"
                        >
                            <td class="px-6 py-4">
                                <p class="font-semibold text-gray-800">{{ $plan->name }}</p>
                                @if ($plan->description)
                                    <p class="text-xs text-gray-400 mt-0.5 max-w-xs truncate">{{ $plan->description }}</p>
                                @endif
                                <p class="text-xs text-gray-400 font-mono mt-0.5">{{ $plan->slug }}</p>
                            </td>
                            <td class="px-6 py-4 font-semibold text-gray-800">
                                {{ $plan->formattedPrice() }}
                            </td>
                            <td class="px-6 py-4 text-gray-600">
                                {{ $plan->duration_days }} days
                            </td>
                            <td class="px-6 py-4 text-gray-500">{{ $plan->sort_order }}</td>
                            <td class="px-6 py-4">
                                <x-admin.badge :color="$plan->is_active ? 'green' : 'gray'">
                                    {{ $plan->is_active ? 'Active' : 'Inactive' }}
                                </x-admin.badge>
                            </td>
                            <td class="px-6 py-4 text-gray-500">{{ $memberCount }}</td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <a href="{{ route('admin.plans.edit', $plan) }}"
                                       class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-600 hover:bg-gray-50">
                                        Edit
                                    </a>

                                    <form method="POST" action="{{ route('admin.plans.toggle', $plan) }}">
                                        @csrf @method('PATCH')
                                        <button type="submit"
                                                class="rounded-lg border px-3 py-1.5 text-xs font-medium transition
                                                       {{ $plan->is_active
                                                           ? 'border-amber-200 text-amber-600 hover:bg-amber-50'
                                                           : 'border-green-200 text-green-600 hover:bg-green-50' }}">
                                            {{ $plan->is_active ? 'Deactivate' : 'Activate' }}
                                        </button>
                                    </form>

                                    <form
                                        id="delete-plan-{{ $plan->id }}"
                                        method="POST"
                                        action="{{ route('admin.plans.destroy', $plan) }}"
                                        class="hidden"
                                    >
                                        @csrf @method('DELETE')
                                    </form>
                                    <button
                                        @click="$dispatch('confirm-action', {
                                            title: deleteTitle,
                                            message: deleteMsg,
                                            formId: 'delete-plan-{{ $plan->id }}',
                                            confirmText: 'Delete',
                                            variant: deleteVariant
                                        })"
                                        class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-medium text-red-600 hover:bg-red-50"
                                    >
                                        Delete
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>

</x-layouts.admin>
