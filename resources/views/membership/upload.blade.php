<x-app-layout>

    {{-- =========================================================
         PAGE HERO
         ========================================================= --}}
    <div class="bg-gray-50 dark:bg-gradient-to-r dark:from-gray-950 dark:to-gray-900 border-b border-gray-200 dark:border-white/5 pt-24 pb-7">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <p class="text-xs font-semibold text-amber-500 dark:text-amber-400 uppercase tracking-widest mb-1">Membership</p>
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Submit Payment Proof</h1>
        </div>
    </div>

    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        {{-- Info banner --}}
        <div class="rounded-xl bg-amber-50 dark:bg-amber-500/10 border border-amber-200 dark:border-amber-500/20 px-5 py-4 mb-6 flex gap-3">
            <svg class="flex-shrink-0 w-5 h-5 text-amber-500 dark:text-amber-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <p class="text-sm text-amber-700 dark:text-amber-300">
                Transfer the membership fee to our bank account, then upload your payment receipt below.
                An admin will review and activate your membership within <strong>24 hours</strong>.
            </p>
        </div>

        {{-- Form card --}}
        <div class="rounded-2xl bg-white dark:bg-gray-900 border border-gray-100 dark:border-white/5 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-100 dark:border-white/5">
                <h2 class="text-base font-semibold text-gray-900 dark:text-gray-100">Upload Receipt</h2>
            </div>

            <div class="px-6 py-6">
                <form
                    method="POST"
                    action="{{ route('membership.store') }}"
                    enctype="multipart/form-data"
                    x-data="{ fileName: '' }"
                >
                    @csrf

                    {{-- Amount --}}
                    <div class="mb-5">
                        <x-input-label for="amount" :value="__('Amount Paid')" />
                        <div class="relative mt-1">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400 dark:text-gray-500 text-sm">$</span>
                            <x-text-input
                                id="amount"
                                name="amount"
                                type="number"
                                step="0.01"
                                min="0.01"
                                class="block w-full pl-7"
                                :value="old('amount')"
                                required
                            />
                        </div>
                        <x-input-error :messages="$errors->get('amount')" class="mt-2" />
                    </div>

                    {{-- File upload --}}
                    <div class="mb-6">
                        <x-input-label for="proof" :value="__('Payment Proof')" />
                        <p class="text-xs text-gray-400 dark:text-gray-500 mb-2">JPG, PNG or PDF · max 5 MB</p>

                        <label
                            for="proof"
                            class="mt-1 flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed px-6 py-8 text-center transition-colors
                                   border-gray-300 dark:border-white/10 hover:border-amber-400 dark:hover:border-amber-500/50
                                   bg-gray-50 dark:bg-gray-800/50"
                            :class="fileName ? 'border-amber-400 dark:border-amber-500/60 bg-amber-50 dark:bg-amber-500/5' : ''"
                        >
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
                                  x-text="fileName || 'Click to upload or drag & drop'">
                            </span>
                            <span class="text-xs text-gray-400 dark:text-gray-500 mt-1" x-show="!fileName">
                                or drag and drop here
                            </span>
                        </label>

                        <input
                            id="proof"
                            name="proof"
                            type="file"
                            accept=".jpg,.jpeg,.png,.pdf"
                            class="sr-only"
                            @change="fileName = $event.target.files[0]?.name ?? ''"
                        >
                        <x-input-error :messages="$errors->get('proof')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-between gap-4 pt-1">
                        <a href="{{ route('membership.show') }}"
                           class="text-sm text-gray-500 dark:text-gray-400 hover:text-gray-700 dark:hover:text-gray-200 transition-colors">
                            ← Back
                        </a>
                        <x-primary-button>{{ __('Submit Proof') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>

    </div>
</x-app-layout>
