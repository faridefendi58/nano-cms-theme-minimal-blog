<x-app-layout>
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <h1 class="text-2xl font-bold text-gray-900 dark:text-white mb-8">Your Cart</h1>

        @if(session('success'))
            <div class="mb-4 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 px-4 py-3 text-green-700 dark:text-green-300 text-sm">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 px-4 py-3 text-red-700 dark:text-red-300 text-sm">{{ session('error') }}</div>
        @endif

        @if($items->isEmpty())
            <div class="text-center py-20 text-gray-500 dark:text-gray-400">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-300 dark:text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                </svg>
                <p class="text-lg font-medium">Your cart is empty.</p>
                <a href="{{ route('shop.index') }}" class="mt-4 inline-block text-indigo-600 hover:underline">Continue shopping</a>
            </div>
        @else
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <div class="lg:col-span-2">
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 overflow-hidden">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 uppercase text-xs tracking-wide">
                                <tr>
                                    <th class="px-4 py-3 text-left" colspan="2">Product</th>
                                    <th class="px-4 py-3 text-center">Qty</th>
                                    <th class="px-4 py-3 text-right">Total</th>
                                    <th class="px-4 py-3"></th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                                @foreach($items as $item)
                                    <tr>
                                        <td class="px-4 py-4 w-16">
                                            @if($item['image'])
                                                <img src="{{ Storage::url($item['image']) }}" alt="{{ $item['name'] }}" class="w-14 h-14 object-cover rounded-lg">
                                            @else
                                                <div class="w-14 h-14 bg-gray-100 dark:bg-gray-700 rounded-lg"></div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-4">
                                            <a href="{{ route('shop.show', $item['slug']) }}" class="font-medium text-gray-900 dark:text-white hover:text-indigo-600">{{ $item['name'] }}</a>
                                            <p class="text-xs text-gray-400 mt-0.5">{{ config('shop.currency_symbol') }}{{ number_format($item['price'], 2) }} each</p>
                                        </td>
                                        <td class="px-4 py-4">
                                            <form method="POST" action="{{ route('cart.update', $item['product_id']) }}" class="flex justify-center">
                                                @csrf
                                                @method('PATCH')
                                                <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" onchange="this.form.submit()"
                                                    class="w-16 text-center rounded border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 text-sm py-1">
                                            </form>
                                        </td>
                                        <td class="px-4 py-4 text-right font-semibold text-gray-900 dark:text-white">
                                            {{ config('shop.currency_symbol') }}{{ number_format($item['price'] * $item['quantity'], 2) }}
                                        </td>
                                        <td class="px-4 py-4">
                                            <form method="POST" action="{{ route('cart.remove', $item['product_id']) }}">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-gray-400 hover:text-red-500 transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                    </svg>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="mt-4 flex justify-between items-center text-sm">
                        <a href="{{ route('shop.index') }}" class="text-indigo-600 hover:underline">← Continue shopping</a>
                        <form method="POST" action="{{ route('cart.clear') }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-500 hover:text-red-700 text-xs">Clear cart</button>
                        </form>
                    </div>
                </div>

                {{-- Order summary --}}
                <div class="space-y-4">
                    {{-- Coupon --}}
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4">
                        <h3 class="text-sm font-semibold text-gray-900 dark:text-white mb-3">Coupon Code</h3>
                        @if($coupon)
                            <div class="flex items-center justify-between text-sm">
                                <span class="text-green-600 font-medium">{{ $coupon->code }}</span>
                                <form method="POST" action="{{ route('cart.coupon.remove') }}">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-xs text-red-500 hover:text-red-700">Remove</button>
                                </form>
                            </div>
                            <p class="text-xs text-gray-400 mt-1">−{{ config('shop.currency_symbol') }}{{ number_format((float)$discount, 2) }} discount applied</p>
                        @else
                            <form method="POST" action="{{ route('cart.coupon.apply') }}" class="flex gap-2">
                                @csrf
                                <input type="text" name="code" placeholder="Enter code" class="flex-1 rounded-lg border border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-700 px-3 py-2 text-sm">
                                <button type="submit" class="px-3 py-2 bg-gray-900 dark:bg-white dark:text-gray-900 text-white rounded-lg text-sm font-medium hover:opacity-80 transition">Apply</button>
                            </form>
                        @endif
                    </div>

                    {{-- Totals --}}
                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm border border-gray-200 dark:border-gray-700 p-4 space-y-3 text-sm">
                        <h3 class="font-semibold text-gray-900 dark:text-white">Order Summary</h3>
                        <div class="flex justify-between text-gray-600 dark:text-gray-400">
                            <span>Subtotal</span>
                            <span>{{ config('shop.currency_symbol') }}{{ number_format($subtotal, 2) }}</span>
                        </div>
                        @if($discount > 0)
                            <div class="flex justify-between text-green-600">
                                <span>Discount</span>
                                <span>−{{ config('shop.currency_symbol') }}{{ number_format((float)$discount, 2) }}</span>
                            </div>
                        @endif
                        <div class="border-t border-gray-100 dark:border-gray-700 pt-3 flex justify-between font-bold text-base text-gray-900 dark:text-white">
                            <span>Total</span>
                            <span>{{ config('shop.currency_symbol') }}{{ number_format(max(0, $subtotal - (float)$discount), 2) }}</span>
                        </div>
                        <a href="{{ route('checkout.index') }}" class="block w-full text-center py-3 bg-indigo-600 hover:bg-indigo-700 text-white font-semibold rounded-lg transition mt-2">
                            Proceed to Checkout
                        </a>
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-app-layout>
