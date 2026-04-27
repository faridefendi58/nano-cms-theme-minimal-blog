<x-app-layout>
    <x-slot name="header">
        <h2 class="text-xl font-semibold leading-tight text-gray-800">
            {{ __('Submit Payment Proof') }}
        </h2>
    </x-slot>

    <div class="py-10">
        <div class="mx-auto max-w-lg sm:px-6 lg:px-8">
            <div class="overflow-hidden rounded-2xl bg-white p-8 shadow">

                <p class="mb-6 text-sm text-gray-600">
                    Transfer the membership fee to our account and upload your payment receipt below.
                    An admin will review and activate your membership within 24 hours.
                </p>

                <form
                    method="POST"
                    action="{{ route('membership.store') }}"
                    enctype="multipart/form-data"
                    x-data="proofForm()"
                >
                    @csrf

                    {{-- Amount --}}
                    <div class="mb-5">
                        <x-input-label for="amount" :value="__('Amount Paid')" />
                        <div class="relative mt-1">
                            <span class="pointer-events-none absolute inset-y-0 left-3 flex items-center text-gray-400">$</span>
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
                        <x-input-label for="proof" :value="__('Payment Proof (JPG, PNG or PDF · max 5 MB)')" />

                        <label
                            for="proof"
                            class="mt-1 flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-300 px-6 py-8 text-center transition hover:border-indigo-400"
                            :class="fileName ? 'border-indigo-400 bg-indigo-50' : ''"
                        >
                            <svg class="mb-2 h-8 w-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                      d="M3 16l4-4m0 0l5-5 5 5M7 12v8m10-4v4m-4-4v4"/>
                            </svg>
                            <span class="text-sm text-gray-600" x-text="fileName || 'Click to upload or drag & drop'"></span>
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

                    <div class="flex items-center justify-end gap-4">
                        <a href="{{ route('membership.show') }}" class="text-sm text-gray-600 hover:underline">Cancel</a>
                        <x-primary-button>{{ __('Submit Proof') }}</x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function proofForm() {
            return {
                fileName: '',
            };
        }
    </script>
</x-app-layout>
