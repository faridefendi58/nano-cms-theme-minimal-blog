<x-app-layout>
    <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-16 text-center">
        <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-green-100 dark:bg-green-900/30 mb-6">
            <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
            </svg>
        </div>
        <h1 class="text-3xl font-extrabold text-gray-900 dark:text-white mb-2">Order Placed!</h1>
        <p class="text-gray-500 dark:text-gray-400 mb-6">Thank you for your order. We've received it and will process it shortly.</p>

        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 shadow-sm text-left p-6 mb-8 text-sm">
            <div class="flex justify-between mb-4">
                <div>
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Order Number</p>
                    <p class="font-mono font-semibold text-gray-900 dark:text-white">{{ $order->order_number }}</p>
                </div>
                <div class="text-right">
                    <p class="text-xs text-gray-400 uppercase tracking-wide">Status</p>
                    <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium {{ $order->status->color() }}">{{ $order->status->label() }}</span>
                </div>
            </div>
            <table class="w-full text-sm">
                <thead>
                    <tr class="text-xs text-gray-400 uppercase">
                        <th class="py-1 text-left font-medium">Item</th>
                        <th class="py-1 text-center font-medium">Qty</th>
                        <th class="py-1 text-right font-medium">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="py-2 text-gray-700 dark:text-gray-300">{{ $item->product_name }}</td>
                            <td class="py-2 text-center text-gray-500">{{ $item->quantity }}</td>
                            <td class="py-2 text-right font-medium text-gray-900 dark:text-white">{{ config('shop.currency_symbol') }}{{ number_format((float)$item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" class="pt-3 text-right font-semibold text-gray-900 dark:text-white">Total</td>
                        <td class="pt-3 text-right font-bold text-gray-900 dark:text-white">{{ config('shop.currency_symbol') }}{{ number_format((float)$order->total, 2) }}</td>
                    </tr>
                </tfoot>
            </table>

            @if($order->status->value === 'pending_payment')
                <div class="mt-6 rounded-lg bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 p-4 text-yellow-800 dark:text-yellow-300 text-sm">
                    <p class="font-semibold mb-1">Payment required</p>
                    <p>Please <a href="{{ route('orders.show', $order->order_number) }}" class="underline">upload your payment proof</a> to confirm your order.</p>
                </div>
            @endif
        </div>

        <div class="flex justify-center gap-4">
            @auth
                <a href="{{ route('orders.index') }}" class="px-5 py-2.5 border border-gray-300 dark:border-gray-600 rounded-lg text-sm font-medium text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 transition">My Orders</a>
            @endauth
            <a href="{{ route('shop.index') }}" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-semibold transition">Continue Shopping</a>
        </div>
    </div>
</x-app-layout>
