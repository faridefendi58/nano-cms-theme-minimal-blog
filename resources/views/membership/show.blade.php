<x-app-layout>

    {{-- =========================================================
         PAGE HERO
         ========================================================= --}}
    <div class="bg-gray-50 dark:bg-gradient-to-r dark:from-gray-950 dark:to-gray-900 border-b border-gray-200 dark:border-white/5 pt-24 pb-7">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between flex-wrap gap-4">
            <div>
                <p class="text-xs font-semibold text-amber-500 dark:text-amber-400 uppercase tracking-widest mb-1">Account</p>
                <h1 class="text-2xl font-bold text-gray-900 dark:text-white">My Membership</h1>
            </div>
            @if (!($membership && ($membership->isActive() || $membership->isPending())))
                <a href="{{ route('membership.create') }}"
                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-sm font-semibold text-gray-950 shadow-sm shadow-amber-500/20 transition-all">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"/>
                    </svg>
                    Submit Payment Proof
                </a>
            @endif
        </div>
    </div>

    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        {{-- =========================================================
             FLASH MESSAGES
             ========================================================= --}}
        @foreach (['success', 'info', 'error'] as $flash)
            @if (session($flash))
                <div @class([
                    'rounded-xl px-4 py-3 text-sm font-medium border',
                    'bg-emerald-50 dark:bg-emerald-500/10 text-emerald-700 dark:text-emerald-400 border-emerald-200 dark:border-emerald-500/20' => $flash === 'success',
                    'bg-blue-50 dark:bg-blue-500/10 text-blue-700 dark:text-blue-400 border-blue-200 dark:border-blue-500/20'                   => $flash === 'info',
                    'bg-red-50 dark:bg-red-500/10 text-red-700 dark:text-red-400 border-red-200 dark:border-red-500/20'                         => $flash === 'error',
                ])>{{ session($flash) }}</div>
            @endif
        @endforeach

        {{-- =========================================================
             MEMBERSHIP STATUS CARD
             ========================================================= --}}
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-white/5">
                <h2 class="text-base font-semibold text-gray-900 dark:text-gray-100">Membership Status</h2>
            </div>

            <div class="px-6 py-6">
                @if ($membership && $membership->isActive())
                    {{-- Active --}}
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-emerald-100 dark:bg-emerald-500/15 flex items-center justify-center">
                            <svg class="w-6 h-6 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M9 12l2 2 4-4M7.835 4.697a3.42 3.42 0 001.946-.806 3.42 3.42 0 014.438 0 3.42 3.42 0 001.946.806 3.42 3.42 0 013.138 3.138 3.42 3.42 0 00.806 1.946 3.42 3.42 0 010 4.438 3.42 3.42 0 00-.806 1.946 3.42 3.42 0 01-3.138 3.138 3.42 3.42 0 00-1.946.806 3.42 3.42 0 01-4.438 0 3.42 3.42 0 00-1.946-.806 3.42 3.42 0 01-3.138-3.138 3.42 3.42 0 00-.806-1.946 3.42 3.42 0 010-4.438 3.42 3.42 0 00.806-1.946 3.42 3.42 0 013.138-3.138z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 border border-emerald-200 dark:border-emerald-500/25">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 dark:bg-emerald-400 animate-pulse"></span>
                                    Active
                                </span>
                            </div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                You have full access to all premium content.
                            </p>
                            @if ($membership->end_date)
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-1">
                                    Expires <span class="font-medium text-gray-600 dark:text-gray-300">{{ $membership->end_date->format('M j, Y') }}</span>
                                </p>
                            @endif
                            @if ($membership->start_date)
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">
                                    Started <span class="font-medium text-gray-600 dark:text-gray-300">{{ $membership->start_date->format('M j, Y') }}</span>
                                </p>
                            @endif
                            @if ($membership->plan)
                                <p class="text-xs text-gray-400 dark:text-gray-500 mt-0.5">
                                    Plan <span class="font-medium text-gray-600 dark:text-gray-300">{{ $membership->plan->name }}</span>
                                </p>
                            @endif
                        </div>
                    </div>

                @elseif ($membership && $membership->isPending())
                    {{-- Pending --}}
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-amber-100 dark:bg-amber-500/15 flex items-center justify-center">
                            <svg class="w-6 h-6 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="flex items-center gap-2 mb-1">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-amber-100 dark:bg-amber-500/15 text-amber-700 dark:text-amber-400 border border-amber-200 dark:border-amber-500/25">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 dark:bg-amber-400 animate-pulse"></span>
                                    Pending Review
                                </span>
                            </div>
                            <p class="text-sm text-gray-500 dark:text-gray-400">
                                Your payment proof has been submitted and is awaiting admin approval.
                                This usually takes less than 24 hours.
                            </p>
                        </div>
                    </div>

                @else
                    {{-- Inactive / none --}}
                    <div class="flex items-start gap-4">
                        <div class="flex-shrink-0 w-12 h-12 rounded-xl bg-gray-100 dark:bg-white/5 flex items-center justify-center">
                            <svg class="w-6 h-6 text-gray-400 dark:text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <div class="flex-1">
                            <div class="flex items-start justify-between gap-4 flex-wrap">
                                <div>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gray-100 dark:bg-white/5 text-gray-500 dark:text-gray-400 border border-gray-200 dark:border-white/10 mb-1">
                                        Inactive
                                    </span>
                                    <p class="text-sm text-gray-500 dark:text-gray-400">
                                        Subscribe to unlock premium articles and trading strategies.
                                    </p>
                                </div>
                                <a href="{{ route('membership.create') }}"
                                   class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 text-sm font-semibold text-gray-950 shadow-sm shadow-amber-500/20 transition-all whitespace-nowrap">
                                    Get Started
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            </div>
        </div>

        {{-- =========================================================
             PAYMENT HISTORY
             ========================================================= --}}
        @if ($payments->isNotEmpty())
            <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-white/5">
                    <h2 class="text-base font-semibold text-gray-900 dark:text-gray-100">Payment History</h2>
                </div>
                <ul class="divide-y divide-gray-100 dark:divide-white/5">
                    @foreach ($payments as $payment)
                        <li class="flex items-center justify-between px-6 py-4 gap-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="flex-shrink-0 w-9 h-9 rounded-lg flex items-center justify-center
                                    @if($payment->isApproved()) bg-emerald-100 dark:bg-emerald-500/15
                                    @elseif($payment->isPending()) bg-amber-100 dark:bg-amber-500/15
                                    @else bg-red-100 dark:bg-red-500/15
                                    @endif">
                                    @if($payment->isApproved())
                                        <svg class="w-4 h-4 text-emerald-600 dark:text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    @elseif($payment->isPending())
                                        <svg class="w-4 h-4 text-amber-600 dark:text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    @else
                                        <svg class="w-4 h-4 text-red-600 dark:text-red-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                        </svg>
                                    @endif
                                </div>
                                <div class="min-w-0">
                                    <p class="text-sm font-semibold text-gray-900 dark:text-gray-100">
                                        ${{ number_format($payment->amount, 2) }}
                                    </p>
                                    <p class="text-xs text-gray-400 dark:text-gray-500">
                                        {{ $payment->created_at->format('M j, Y · g:i A') }}
                                    </p>
                                    @if ($payment->notes)
                                        <p class="mt-1 text-xs text-red-600 dark:text-red-400">
                                            Note: {{ $payment->notes }}
                                        </p>
                                    @endif
                                </div>
                            </div>
                            <span @class([
                                'flex-shrink-0 inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold border',
                                'bg-amber-100 dark:bg-amber-500/15 text-amber-700 dark:text-amber-400 border-amber-200 dark:border-amber-500/25' => $payment->isPending(),
                                'bg-emerald-100 dark:bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 border-emerald-200 dark:border-emerald-500/25' => $payment->isApproved(),
                                'bg-red-100 dark:bg-red-500/15 text-red-700 dark:text-red-400 border-red-200 dark:border-red-500/25' => !$payment->isPending() && !$payment->isApproved(),
                            ])>
                                {{ ucfirst($payment->status->value) }}
                            </span>
                        </li>
                    @endforeach
                </ul>
            </div>
        @else
            <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 px-6 py-10 text-center">
                <p class="text-sm text-gray-400 dark:text-gray-500">No payment history yet.</p>
            </div>
        @endif

    </div>
</x-app-layout>
