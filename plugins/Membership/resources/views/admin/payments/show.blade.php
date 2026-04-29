<x-layouts.admin title="Payment #{{ $payment->id }}">

    <div class="mb-4">
        <a href="{{ route('admin.payments.index') }}" class="text-sm text-indigo-600 hover:underline">← Back to Payments</a>
    </div>

    <div class="mx-auto max-w-3xl space-y-6">

            {{-- Details card --}}
            <div class="overflow-hidden rounded-2xl bg-white p-6 shadow">
                <dl class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="font-medium text-gray-500">User</dt>
                        <dd class="mt-1 text-gray-800">{{ $payment->user->name }}</dd>
                        <dd class="text-xs text-gray-400">{{ $payment->user->email }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Amount</dt>
                        <dd class="mt-1 text-gray-800">${{ number_format($payment->amount, 2) }}</dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Status</dt>
                        <dd class="mt-1">
                            <span @class([
                                'inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold',
                                'bg-yellow-100 text-yellow-800' => $payment->isPending(),
                                'bg-green-100 text-green-800'   => $payment->isApproved(),
                                'bg-red-100 text-red-800'       => ! $payment->isPending() && ! $payment->isApproved(),
                            ])>
                                {{ ucfirst($payment->status->value) }}
                            </span>
                        </dd>
                    </div>
                    <div>
                        <dt class="font-medium text-gray-500">Submitted</dt>
                        <dd class="mt-1 text-gray-800">{{ $payment->created_at->format('M j, Y · g:i A') }}</dd>
                    </div>
                    @if ($payment->reviewer)
                        <div>
                            <dt class="font-medium text-gray-500">Reviewed by</dt>
                            <dd class="mt-1 text-gray-800">{{ $payment->reviewer->name }}</dd>
                        </div>
                        <div>
                            <dt class="font-medium text-gray-500">Reviewed at</dt>
                            <dd class="mt-1 text-gray-800">{{ $payment->reviewed_at?->format('M j, Y · g:i A') }}</dd>
                        </div>
                    @endif
                    @if ($payment->notes)
                        <div class="col-span-2">
                            <dt class="font-medium text-gray-500">Admin Notes</dt>
                            <dd class="mt-1 text-red-700">{{ $payment->notes }}</dd>
                        </div>
                    @endif
                </dl>
            </div>

            {{-- Proof preview --}}
            <div class="overflow-hidden rounded-2xl bg-white p-6 shadow">
                <h3 class="mb-4 font-semibold text-gray-800">Payment Proof</h3>
                <a href="{{ route('admin.payments.proof', $payment) }}" target="_blank"
                   class="block overflow-hidden rounded-xl border border-gray-200">
                    @php
                        $ext = strtolower(pathinfo($payment->proof, PATHINFO_EXTENSION));
                    @endphp
                    @if (in_array($ext, ['jpg', 'jpeg', 'png']))
                        <img
                            src="{{ route('admin.payments.proof', $payment) }}"
                            alt="Payment proof"
                            class="w-full object-contain"
                        >
                    @else
                        <div class="flex items-center justify-center bg-gray-50 px-6 py-12 text-sm text-gray-600">
                            <svg class="mr-2 h-5 w-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414A1 1 0 0119 9.414V19a2 2 0 01-2 2z"/>
                            </svg>
                            PDF Document — click to open
                        </div>
                    @endif
                </a>
            </div>

            {{-- Actions (only for pending payments) --}}
            @if ($payment->isPending())
                <div
                    x-data="{ showReject: false }"
                    class="overflow-hidden rounded-2xl bg-white p-6 shadow"
                >
                    <h3 class="mb-4 font-semibold text-gray-800">Actions</h3>

                    <div class="flex flex-wrap gap-3">
                        {{-- Approve --}}
                        <form
                            method="POST"
                            action="{{ route('admin.payments.approve', $payment) }}"
                            x-data
                            @submit.prevent="if(confirm('Approve this payment and activate the membership?')) $el.submit()"
                        >
                            @csrf
                            @method('PATCH')
                            <button type="submit"
                                    class="inline-flex items-center rounded-lg bg-green-600 px-5 py-2 text-sm font-semibold text-white hover:bg-green-700">
                                ✓ Approve
                            </button>
                        </form>

                        {{-- Reject toggle --}}
                        <button
                            @click="showReject = !showReject"
                            class="inline-flex items-center rounded-lg border border-red-300 px-5 py-2 text-sm font-semibold text-red-700 hover:bg-red-50"
                        >
                            ✕ Reject
                        </button>
                    </div>

                    {{-- Reject form (hidden by default) --}}
                    <div x-show="showReject" x-transition class="mt-4">
                        <form method="POST" action="{{ route('admin.payments.reject', $payment) }}">
                            @csrf
                            @method('PATCH')

                            <div class="mb-3">
                                <x-input-label for="notes" :value="__('Rejection reason (optional)')" />
                                <textarea
                                    id="notes"
                                    name="notes"
                                    rows="3"
                                    maxlength="1000"
                                    class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-red-400 focus:ring-red-400 text-sm"
                                    placeholder="Describe why this payment is rejected…"
                                >{{ old('notes') }}</textarea>
                                <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                            </div>

                            <x-danger-button type="submit">Confirm Rejection</x-danger-button>
                        </form>
                    </div>
                </div>
            @endif

    </div>

</x-layouts.admin>
