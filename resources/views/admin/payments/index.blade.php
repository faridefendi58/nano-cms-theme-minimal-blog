<x-layouts.admin title="Payments">

    {{-- Status filter tabs --}}
    <div class="mb-6 flex gap-2">
        @foreach (['pending', 'approved', 'rejected'] as $tab)
            <a
                href="{{ route('admin.payments.index', ['status' => $tab]) }}"
                @class([
                    'rounded-lg px-4 py-2 text-sm font-medium transition',
                    'bg-indigo-600 text-white'                              => $status === $tab,
                    'bg-white text-gray-600 hover:bg-gray-50 shadow-sm border border-gray-200' => $status !== $tab,
                ])
            >
                {{ ucfirst($tab) }}
            </a>
        @endforeach
    </div>

    <div class="overflow-hidden rounded-2xl bg-white shadow">
        @if ($payments->isEmpty())
            <p class="px-6 py-10 text-center text-sm text-gray-400">No {{ $status }} payments.</p>
        @else
            <table class="min-w-full divide-y divide-gray-100 text-sm">
                <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                    <tr>
                        <th class="px-6 py-3">#</th>
                        <th class="px-6 py-3">User</th>
                        <th class="px-6 py-3">Amount</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Submitted</th>
                        <th class="px-6 py-3">Reviewed by</th>
                        <th class="px-6 py-3"></th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach ($payments as $payment)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4 text-gray-400">{{ $payment->id }}</td>
                            <td class="px-6 py-4">
                                <div class="font-medium text-gray-800">{{ $payment->user->name }}</div>
                                <div class="text-xs text-gray-400">{{ $payment->user->email }}</div>
                            </td>
                            <td class="px-6 py-4 font-medium">${{ number_format($payment->amount, 2) }}</td>
                            <td class="px-6 py-4">
                                <x-admin.badge :color="match(true) {
                                    $payment->isPending()  => 'yellow',
                                    $payment->isApproved() => 'green',
                                    default                => 'red',
                                }">
                                    {{ ucfirst($payment->status->value) }}
                                </x-admin.badge>
                            </td>
                            <td class="px-6 py-4 text-gray-500">{{ $payment->created_at->format('M j, Y') }}</td>
                            <td class="px-6 py-4 text-gray-500">{{ $payment->reviewer?->name ?? '—' }}</td>
                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('admin.payments.show', $payment) }}"
                                   class="font-medium text-indigo-600 hover:underline">
                                    Review
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="px-6 py-4">
                {{ $payments->links() }}
            </div>
        @endif
    </div>

</x-layouts.admin>

