<x-app-layout>

    {{-- =========================================================
         PAGE HERO
         ========================================================= --}}
    <div class="bg-gray-50 dark:bg-gradient-to-r dark:from-gray-950 dark:to-gray-900 border-b border-gray-200 dark:border-white/5 pt-24 pb-7">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold text-amber-500 dark:text-amber-400 uppercase tracking-widest mb-1">Membership</p>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Confirm Your Order</h1>
        </div>
    </div>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8 space-y-6">

        {{-- Plan summary card --}}
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-white/5">
                <h2 class="text-base font-semibold text-gray-900 dark:text-gray-100">Order Summary</h2>
            </div>

            <div class="px-6 py-6">
                <div class="flex items-start justify-between gap-4 mb-5">
                    <div>
                        <p class="text-lg font-bold text-gray-900 dark:text-white">{{ $plan->name }} Plan</p>
                        @if ($plan->description)
                            <p class="text-sm text-gray-500 dark:text-gray-400 mt-0.5">{{ $plan->description }}</p>
                        @endif
                        <p class="text-sm text-gray-400 dark:text-gray-500 mt-1">
                            Access duration: <span class="font-medium text-gray-600 dark:text-gray-300">{{ $plan->duration_days }} days</span>
                        </p>
                    </div>
                    <div class="text-right flex-shrink-0">
                        <p class="text-2xl font-extrabold text-gray-900 dark:text-white">
                            {{ $plan->formattedPrice() }}
                        </p>
                        @if (!$plan->isFree())
                            <p class="text-xs text-gray-400">one-time payment</p>
                        @endif
                    </div>
                </div>

                {{-- Feature list --}}
                <div class="border-t border-gray-100 dark:border-white/5 pt-4 space-y-2">
                    @foreach (\Plugins\Membership\Enums\PlanFeature::cases() as $feature)
                        @if ($plan->hasFeature($feature))
                            <div class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300">
                                <svg class="w-4 h-4 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                </svg>
                                {{ $feature->label() }}
                            </div>
                        @endif
                    @endforeach
                </div>
            </div>
        </div>

        {{-- Payment notice --}}
        <div class="rounded-xl bg-amber-50 dark:bg-amber-500/10 border border-amber-200 dark:border-amber-500/20 px-5 py-4 flex gap-3">
            <svg class="flex-shrink-0 w-5 h-5 text-amber-500 dark:text-amber-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-sm text-amber-700 dark:text-amber-300">
                After confirming, you will receive an invoice with bank transfer instructions.
                Your membership activates within <strong>24 hours</strong> of payment verification.
            </p>
        </div>

        {{-- Confirm button --}}
        <form method="POST" action="{{ route('membership.placeOrder', $plan) }}">
            @csrf
            <div class="flex items-center justify-between gap-4">
                <a href="{{ route('membership.plans') }}"
                   class="text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 transition-colors">
                    ← Change plan
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-400 hover:to-orange-400 font-semibold text-sm text-gray-950 shadow-sm shadow-amber-500/20 transition-all">
                    Confirm Order
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </button>
            </div>
        </form>

    </div>
</x-app-layout>
