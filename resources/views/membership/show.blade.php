<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('My Membership') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-3xl space-y-8 sm:px-6 lg:px-8">

            @foreach (['success', 'info', 'error'] as $flash)
                @if (session($flash))
                    <div @class([
                        'rounded-lg px-4 py-3 text-sm',
                        'bg-green-50 text-green-800'  => $flash === 'success',
                        'bg-blue-50 text-blue-800'    => $flash === 'info',
                        'bg-red-50 text-red-800'      => $flash === 'error',
                    ])>{{ session($flash) }}</div>
                @endif
            @endforeach

            {{-- Membership status card --}}
            <div class="overflow-hidden rounded-2xl bg-white p-6 shadow">
                <h3 class="mb-4 text-lg font-semibold text-gray-800">Membership Status</h3>

                @if ($membership && $membership->isActive())
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center rounded-full bg-green-100 px-3 py-1 text-sm font-semibold text-green-800">
                            ✓ Active
                        </span>
                        <span class="text-sm text-gray-500">
                            Valid until {{ $membership->end_date?->format('M j, Y') }}
                        </span>
                    </div>
                @elseif ($membership && $membership->isPending())
                    <div class="flex items-center gap-3">
                        <span class="inline-flex items-center rounded-full bg-yellow-100 px-3 py-1 text-sm font-semibold text-yellow-800">
                            ⏳ Pending Review
                        </span>
                        <span class="text-sm text-gray-500">Your payment proof is being reviewed.</span>
                    </div>
                @else
                    <div class="flex items-center justify-between">
                        <span class="inline-flex items-center rounded-full bg-gray-100 px-3 py-1 text-sm font-semibold text-gray-600">
                            No Active Membership
                        </span>
                        <a href="{{ route('membership.create') }}"
                           class="inline-flex items-center rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                            Submit Payment Proof
                        </a>
                    </div>
                @endif
            </div>

            {{-- Payment history --}}
            @if ($payments->isNotEmpty())
                <div class="overflow-hidden rounded-2xl bg-white shadow">
                    <div class="border-b border-gray-100 px-6 py-4">
                        <h3 class="text-lg font-semibold text-gray-800">Payment History</h3>
                    </div>
                    <ul class="divide-y divide-gray-100">
                        @foreach ($payments as $payment)
                            <li class="flex items-center justify-between px-6 py-4">
                                <div>
                                    <p class="text-sm font-medium text-gray-800">
                                        ${{ number_format($payment->amount, 2) }}
                                    </p>
                                    <p class="text-xs text-gray-400">
                                        {{ $payment->created_at->format('M j, Y · g:i A') }}
                                    </p>
                                    @if ($payment->notes)
                                        <p class="mt-1 text-xs text-red-600">Note: {{ $payment->notes }}</p>
                                    @endif
                                </div>
                                <span @class([
                                    'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold',
                                    'bg-yellow-100 text-yellow-800' => $payment->isPending(),
                                    'bg-green-100 text-green-800'   => $payment->isApproved(),
                                    'bg-red-100 text-red-800'       => ! $payment->isPending() && ! $payment->isApproved(),
                                ])>
                                    {{ ucfirst($payment->status->value) }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
