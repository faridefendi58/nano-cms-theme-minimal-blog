<x-app-layout>

    {{-- =========================================================
         PAGE HERO
         ========================================================= --}}
    <div class="bg-gray-50 dark:bg-gradient-to-r dark:from-gray-950 dark:to-gray-900 border-b border-gray-200 dark:border-white/5 pt-24 pb-7">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between flex-wrap gap-3">
            <div>
                <p class="text-xs font-semibold text-amber-500 dark:text-amber-400 uppercase tracking-widest mb-1">Membership</p>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Invoice</h1>
            </div>
            <button onclick="window.print()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg border border-gray-300 dark:border-white/10 text-sm font-medium text-gray-600 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-white/5 transition-colors print:hidden">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                </svg>
                Print Invoice
            </button>
        </div>
    </div>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        {{-- Flash messages --}}
        @foreach (['success', 'info', 'error'] as $flash)
            @if (session($flash))
                <div @class([
                    'rounded-xl px-4 py-3 text-sm font-medium border print:hidden',
                    'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border-emerald-200 dark:border-emerald-500/20' => $flash === 'success',
                    'bg-blue-50 dark:bg-blue-500/10 text-blue-700 dark:text-blue-400 border-blue-200 dark:border-blue-500/20'                   => $flash === 'info',
                    'bg-red-50 dark:bg-red-500/10 text-red-700 dark:text-red-400 border-red-200 dark:border-red-500/20'                         => $flash === 'error',
                ])>{{ session($flash) }}</div>
            @endif
        @endforeach

        {{-- =========================================================
             INVOICE CARD
             ========================================================= --}}
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 overflow-hidden print:border-gray-300">

            {{-- Invoice header --}}
            <div class="px-6 py-6 border-b border-gray-100 dark:border-white/5 flex items-start justify-between gap-4 flex-wrap">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <span class="flex items-center justify-center w-8 h-8 rounded-lg bg-gradient-to-br from-amber-400 to-orange-500 shadow-sm">
                            <svg class="w-4 h-4 text-gray-950" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M3 17l4-8 4 4 4-6 4 10H3z"/>
                            </svg>
                        </span>
                        <span class="font-bold text-gray-900 dark:text-white text-lg">TraderMentor</span>
                    </div>
                    <p class="text-xs text-gray-400 dark:text-gray-500">Invoice Date</p>
                    <p class="text-sm font-medium text-gray-700 dark:text-gray-300">{{ $membership->created_at->format('M j, Y') }}</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-gray-400 dark:text-gray-500 mb-0.5">Invoice Number</p>
                    <p class="text-lg font-bold font-mono text-amber-600 dark:text-amber-400">
                        {{ $membership->invoice_number ?? 'N/A' }}
                    </p>
                    <div class="mt-2">
                        @if ($payment?->isApproved())
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/25">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Paid
                            </span>
                        @elseif ($payment)
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 dark:bg-amber-500/15 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-500/25">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                Awaiting Verification
                            </span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 dark:bg-white/5 text-gray-500 dark:text-gray-400 border border-gray-200 dark:border-white/10">
                                Awaiting Payment
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Billed to --}}
            <div class="px-6 py-4 border-b border-gray-100 dark:border-white/5">
                <p class="text-xs text-gray-400 dark:text-gray-500 mb-1">Billed To</p>
                <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">{{ auth()->user()->name }}</p>
                <p class="text-sm text-gray-500 dark:text-gray-400">{{ auth()->user()->email }}</p>
            </div>

            {{-- Line items --}}
            <div class="px-6 py-4 border-b border-gray-100 dark:border-white/5">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-left text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider">
                            <th class="pb-3">Description</th>
                            <th class="pb-3 text-right">Amount</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td class="py-2">
                                <p class="font-medium text-gray-800 dark:text-gray-200">
                                    {{ $membership->plan?->name ?? 'Membership' }} Plan
                                </p>
                                <p class="text-xs text-gray-400 dark:text-gray-500">
                                    {{ $membership->plan?->duration_days ?? 30 }} days access
                                </p>
                            </td>
                            <td class="py-2 text-right font-semibold text-gray-800 dark:text-gray-200">
                                @if ($membership->plan)
                                    {{ $membership->plan->formattedPrice() }}
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    </tbody>
                    <tfoot class="border-t border-gray-100 dark:border-white/5">
                        <tr>
                            <td class="pt-3 font-semibold text-gray-800 dark:text-gray-200">Total</td>
                            <td class="pt-3 text-right font-bold text-lg text-gray-900 dark:text-white">
                                @if ($membership->plan)
                                    {{ $membership->plan->formattedPrice() }}
                                @else
                                    —
                                @endif
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- Payment instructions --}}
            @if ($membership->plan?->payment_instructions)
                <div class="px-6 py-5 border-b border-gray-100 dark:border-white/5">
                    <p class="text-xs font-semibold text-gray-400 dark:text-gray-500 uppercase tracking-wider mb-3">
                        How to Pay
                    </p>
                    <pre class="text-sm text-gray-700 dark:text-gray-300 whitespace-pre-wrap font-sans leading-relaxed">{{ $membership->plan->payment_instructions }}</pre>
                    @if ($membership->invoice_number)
                        <div class="mt-3 p-3 rounded-lg bg-amber-50 dark:bg-amber-500/10 border border-amber-200 dark:border-amber-500/20">
                            <p class="text-xs font-semibold text-amber-700 dark:text-amber-400">
                                Your reference number:
                                <span class="font-mono text-sm ml-1">{{ $membership->invoice_number }}</span>
                            </p>
                        </div>
                    @endif
                </div>
            @endif

            {{-- Note --}}
            <div class="px-6 py-4 text-center">
                <p class="text-xs text-gray-400 dark:text-gray-500">
                    Questions? Contact us at <span class="font-medium">support@tradermentor.com</span>
                </p>
            </div>
        </div>

        {{-- =========================================================
             PROOF UPLOAD SECTION
             ========================================================= --}}
        @if (!$payment)
            <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 overflow-hidden print:hidden">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-white/5">
                    <h2 class="text-base font-semibold text-gray-900 dark:text-gray-100">Upload Payment Proof</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">
                        Upload your bank transfer receipt to start the verification process.
                    </p>
                </div>

                <div class="px-6 py-6">
                    <form method="POST"
                          action="{{ route('membership.submitProof', $membership) }}"
                          enctype="multipart/form-data"
                          x-data="{ fileName: '' }">
                        @csrf

                        <div class="mb-5">
                            <x-input-label for="proof" :value="__('Payment Receipt')" />
                            <p class="text-xs text-gray-400 dark:text-gray-500 mb-2">JPG, PNG or PDF · max 5 MB</p>

                            <label for="proof"
                                   class="mt-1 flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed px-6 py-8 text-center transition-colors
                                          border-gray-300 dark:border-white/10 hover:border-amber-400 dark:hover:border-amber-500/50
                                          bg-gray-50 dark:bg-gray-800/50"
                                   :class="fileName ? 'border-amber-400 dark:border-amber-500/60 bg-amber-50 dark:bg-amber-500/5' : ''">
                                <div class="w-12 h-12 rounded-xl mb-3 flex items-center justify-center transition-colors"
                                     :class="fileName ? 'bg-amber-100 dark:bg-amber-500/20' : 'bg-gray-100 dark:bg-white/5'">
                                    <svg class="h-6 w-6 transition-colors"
                                         :class="fileName ? 'text-amber-500 dark:text-amber-400' : 'text-gray-400 dark:text-gray-500'"
                                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                              d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                                    </svg>
                                </div>
                                <span class="text-sm font-medium transition-colors"
                                      :class="fileName ? 'text-amber-600 dark:text-amber-400' : 'text-gray-600 dark:text-gray-400'"
                                      x-text="fileName || 'Click to upload'">
                                </span>
                                <span class="text-xs text-gray-400 dark:text-gray-500 mt-1" x-show="!fileName">
                                    or drag and drop here
                                </span>
                            </label>

                            <input id="proof" name="proof" type="file"
                                   accept=".jpg,.jpeg,.png,.pdf"
                                   class="sr-only"
                                   @change="fileName = $event.target.files[0]?.name ?? ''">
                            <x-input-error :messages="$errors->get('proof')" class="mt-2" />
                        </div>

                        <div class="flex items-center justify-between gap-4">
                            <a href="{{ route('membership.show') }}"
                               class="text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 transition-colors">
                                ← Back to membership
                            </a>
                            <x-primary-button>Submit Proof</x-primary-button>
                        </div>
                    </form>
                </div>
            </div>
        @elseif ($payment->isPending())
            <div class="rounded-2xl bg-white dark:bg-gray-900 border border-amber-200 dark:border-amber-500/20 px-6 py-5 print:hidden">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-amber-100 dark:bg-amber-500/15 flex items-center justify-center flex-shrink-0">
                        <svg class="w-5 h-5 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-gray-800 dark:text-gray-200">Payment proof received</p>
                        <p class="text-xs text-gray-500 dark:text-gray-400 mt-0.5">
                            Submitted {{ $payment->created_at->diffForHumans() }}. Your membership will activate within 24 hours.
                        </p>
                    </div>
                </div>
            </div>
        @endif

    </div>
</x-app-layout>
