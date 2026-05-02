<x-layouts.admin title="Shop Settings">

    <div class="mb-6">
        <h2 class="text-xl font-bold text-gray-900">Shop Settings</h2>
        <p class="text-sm text-gray-500 mt-0.5">Configure currency, pagination, checkout behaviour, and shipping defaults.</p>
    </div>

    @if (session('success'))
        <div class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-800">
            <svg class="h-4 w-4 shrink-0 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            <ul class="list-disc list-inside space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.shop.settings.update') }}" class="space-y-6">
        @csrf

        {{-- ── General ───────────────────────────────────────────────── --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow">
            <div class="border-b border-gray-100 px-6 py-4">
                <h3 class="text-sm font-semibold text-gray-900">General</h3>
                <p class="text-xs text-gray-400 mt-0.5">Basic display settings for your shop.</p>
            </div>
            <div class="px-6 py-5 space-y-5">

                {{-- Products per page --}}
                <div class="grid grid-cols-1 gap-2 sm:grid-cols-3 sm:gap-6 sm:items-start">
                    <div>
                        <label for="per_page" class="block text-sm font-medium text-gray-700">Products per page</label>
                        <p class="mt-0.5 text-xs text-gray-400">How many products are shown on the shop listing page.</p>
                    </div>
                    <div class="sm:col-span-2">
                        <input
                            type="number"
                            id="per_page"
                            name="per_page"
                            value="{{ old('per_page', $perPage) }}"
                            min="1"
                            max="100"
                            class="w-32 rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 @error('per_page') border-red-400 @enderror"
                        >
                        @error('per_page')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                {{-- Guest checkout --}}
                <div class="grid grid-cols-1 gap-2 sm:grid-cols-3 sm:gap-6 sm:items-start">
                    <div>
                        <span class="block text-sm font-medium text-gray-700">Guest checkout</span>
                        <p class="mt-0.5 text-xs text-gray-400">Allow customers to purchase without creating an account.</p>
                    </div>
                    <div class="sm:col-span-2 flex items-center pt-1">
                        <label class="flex cursor-pointer items-center gap-3">
                            <div class="relative">
                                <input type="hidden" name="guest_checkout" value="0">
                                <input type="checkbox" id="guest_checkout" name="guest_checkout" value="1"
                                       class="sr-only peer" {{ $guestCheckout ? 'checked' : '' }}>
                                <div class="h-6 w-11 rounded-full bg-gray-200 peer-checked:bg-indigo-600 transition-colors"></div>
                                <div class="absolute left-0.5 top-0.5 h-5 w-5 rounded-full bg-white shadow transition-transform peer-checked:translate-x-5"></div>
                            </div>
                            <span class="text-sm text-gray-700">Enable guest checkout</span>
                        </label>
                    </div>
                </div>

            </div>
        </div>

        {{-- ── Currency ──────────────────────────────────────────────── --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow">
            <div class="border-b border-gray-100 px-6 py-4">
                <h3 class="text-sm font-semibold text-gray-900">Currency</h3>
                <p class="text-xs text-gray-400 mt-0.5">Currency code and symbol displayed on all prices.</p>
            </div>
            <div class="px-6 py-5 space-y-5">

                <div class="grid grid-cols-1 gap-2 sm:grid-cols-3 sm:gap-6 sm:items-start">
                    <div>
                        <label for="currency" class="block text-sm font-medium text-gray-700">Currency code</label>
                        <p class="mt-0.5 text-xs text-gray-400">ISO 4217 code, e.g. <code class="font-mono">USD</code>, <code class="font-mono">EUR</code>.</p>
                    </div>
                    <div class="sm:col-span-2">
                        <input
                            type="text"
                            id="currency"
                            name="currency"
                            value="{{ old('currency', $currency) }}"
                            maxlength="3"
                            placeholder="USD"
                            class="w-28 rounded-lg border-gray-300 text-sm font-mono uppercase shadow-sm focus:border-indigo-400 focus:ring-indigo-400 @error('currency') border-red-400 @enderror"
                        >
                        @error('currency')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-2 sm:grid-cols-3 sm:gap-6 sm:items-start">
                    <div>
                        <label for="currency_symbol" class="block text-sm font-medium text-gray-700">Currency symbol</label>
                        <p class="mt-0.5 text-xs text-gray-400">Symbol prepended to all prices, e.g. <code class="font-mono">$</code>, <code class="font-mono">€</code>.</p>
                    </div>
                    <div class="sm:col-span-2">
                        <input
                            type="text"
                            id="currency_symbol"
                            name="currency_symbol"
                            value="{{ old('currency_symbol', $currencySymbol) }}"
                            maxlength="5"
                            placeholder="$"
                            class="w-20 rounded-lg border-gray-300 text-sm font-mono shadow-sm focus:border-indigo-400 focus:ring-indigo-400 @error('currency_symbol') border-red-400 @enderror"
                        >
                        @error('currency_symbol')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

            </div>
        </div>

        {{-- ── Shipping ──────────────────────────────────────────────── --}}
        <div class="overflow-hidden rounded-2xl bg-white shadow">
            <div class="border-b border-gray-100 px-6 py-4">
                <h3 class="text-sm font-semibold text-gray-900">Shipping</h3>
                <p class="text-xs text-gray-400 mt-0.5">Flat-rate shipping and free-shipping threshold.</p>
            </div>
            <div class="px-6 py-5 space-y-5">

                <div class="grid grid-cols-1 gap-2 sm:grid-cols-3 sm:gap-6 sm:items-start">
                    <div>
                        <label for="shipping_rate" class="block text-sm font-medium text-gray-700">Flat shipping rate</label>
                        <p class="mt-0.5 text-xs text-gray-400">Applied to every order that does not qualify for free shipping.</p>
                    </div>
                    <div class="sm:col-span-2">
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-gray-500">{{ $currencySymbol }}</span>
                            <input
                                type="number"
                                id="shipping_rate"
                                name="shipping_rate"
                                value="{{ old('shipping_rate', $shippingRate) }}"
                                min="0"
                                step="0.01"
                                class="w-32 rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 @error('shipping_rate') border-red-400 @enderror"
                            >
                        </div>
                        @error('shipping_rate')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-2 sm:grid-cols-3 sm:gap-6 sm:items-start">
                    <div>
                        <label for="free_shipping_threshold" class="block text-sm font-medium text-gray-700">Free shipping threshold</label>
                        <p class="mt-0.5 text-xs text-gray-400">Orders above this amount qualify for free shipping. Leave blank to disable.</p>
                    </div>
                    <div class="sm:col-span-2">
                        <div class="flex items-center gap-2">
                            <span class="text-sm text-gray-500">{{ $currencySymbol }}</span>
                            <input
                                type="number"
                                id="free_shipping_threshold"
                                name="free_shipping_threshold"
                                value="{{ old('free_shipping_threshold', $freeShippingThreshold) }}"
                                min="0"
                                step="0.01"
                                placeholder="(none)"
                                class="w-32 rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-400 focus:ring-indigo-400 @error('free_shipping_threshold') border-red-400 @enderror"
                            >
                        </div>
                        @error('free_shipping_threshold')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

            </div>
        </div>

        {{-- ── Submit ────────────────────────────────────────────────── --}}
        <div class="flex justify-end">
            <button type="submit"
                    class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-400 focus:ring-offset-2 transition-colors">
                Save settings
            </button>
        </div>

    </form>

</x-layouts.admin>
