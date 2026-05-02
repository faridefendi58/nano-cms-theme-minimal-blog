<x-app-layout>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10">

        <div class="flex items-center justify-between mb-8">
            <h1 class="text-2xl font-bold text-gray-900 dark:text-white">Order {{ $order->order_number }}</h1>
            <a href="{{ route('orders.index') }}" class="text-sm text-indigo-600 hover:underline">← Back to orders</a>
        </div>

        @if(session('success'))
            <div class="mb-4 rounded-lg bg-green-50 dark:bg-green-900/20 border border-green-200 dark:border-green-800 px-4 py-3 text-green-700 dark:text-green-300 text-sm">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="mb-4 rounded-lg bg-red-50 dark:bg-red-900/20 border border-red-200 dark:border-red-800 px-4 py-3 text-red-700 dark:text-red-300 text-sm">{{ session('error') }}</div>
        @endif

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6 text-sm">
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-4">
                <h2 class="font-semibold text-gray-900 dark:text-white mb-3">Order Details</h2>
                <dl class="space-y-1 text-gray-600 dark:text-gray-400">
                    <div class="flex justify-between">
                        <dt>Status</dt>
                        <dd><span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium {{ $order->status->color() }}">{{ $order->status->label() }}</span></dd>
                    </div>
                    <div class="flex justify-between">
                        <dt>Date</dt>
                        <dd>{{ $order->created_at->format('M j, Y H:i') }}</dd>
                    </div>
                    @if($order->coupon_code)
                        <div class="flex justify-between">
                            <dt>Coupon</dt>
                            <dd>{{ $order->coupon_code }}</dd>
                        </div>
                    @endif
                </dl>
            </div>
            <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-4">
                <h2 class="font-semibold text-gray-900 dark:text-white mb-3">Shipping To</h2>
                <address class="not-italic text-gray-600 dark:text-gray-400 space-y-0.5 text-sm">
                    <p class="font-medium text-gray-800 dark:text-gray-200">{{ $order->shipping_name }}</p>
                    <p>{{ $order->shipping_email }}</p>
                    @if($order->shipping_phone)
                        <p>{{ $order->shipping_phone }}</p>
                    @endif
                    <p>{{ $order->shipping_address }}</p>
                    <p>{{ $order->shipping_city }}@if($order->shipping_state), {{ $order->shipping_state }}@endif @if($order->shipping_postal_code) {{ $order->shipping_postal_code }}@endif</p>
                    <p>{{ $order->shipping_country }}</p>
                </address>
            </div>
        </div>

        {{-- Items --}}
        <div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden mb-6">
            <table class="w-full text-sm">
                <thead class="bg-gray-50 dark:bg-gray-700 text-gray-500 dark:text-gray-400 text-xs uppercase">
                    <tr>
                        <th class="px-4 py-3 text-left">Product</th>
                        <th class="px-4 py-3 text-center">Qty</th>
                        <th class="px-4 py-3 text-right">Price</th>
                        <th class="px-4 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-700">
                    @foreach($order->items as $item)
                        <tr>
                            <td class="px-4 py-3 text-gray-900 dark:text-white">
                                {{ $item->product_name }}
                                @if($item->product_sku)
                                    <span class="block text-xs text-gray-400">SKU: {{ $item->product_sku }}</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-center text-gray-500">{{ $item->quantity }}</td>
                            <td class="px-4 py-3 text-right text-gray-600 dark:text-gray-400">{{ config('shop.currency_symbol') }}{{ number_format((float)$item->unit_price, 2) }}</td>
                            <td class="px-4 py-3 text-right font-medium text-gray-900 dark:text-white">{{ config('shop.currency_symbol') }}{{ number_format((float)$item->total, 2) }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot class="text-sm">
                    <tr>
                        <td colspan="3" class="px-4 py-2 text-right text-gray-500">Subtotal</td>
                        <td class="px-4 py-2 text-right">{{ config('shop.currency_symbol') }}{{ number_format((float)$order->subtotal, 2) }}</td>
                    </tr>
                    @if($order->discount > 0)
                        <tr>
                            <td colspan="3" class="px-4 py-2 text-right text-green-600">Discount</td>
                            <td class="px-4 py-2 text-right text-green-600">−{{ config('shop.currency_symbol') }}{{ number_format((float)$order->discount, 2) }}</td>
                        </tr>
                    @endif
                    @if($order->shipping_cost > 0)
                        <tr>
                            <td colspan="3" class="px-4 py-2 text-right text-gray-500">Shipping</td>
                            <td class="px-4 py-2 text-right">{{ config('shop.currency_symbol') }}{{ number_format((float)$order->shipping_cost, 2) }}</td>
                        </tr>
                    @endif
                    <tr class="font-bold text-base">
                        <td colspan="3" class="px-4 py-3 text-right text-gray-900 dark:text-white border-t border-gray-100 dark:border-gray-700">Total</td>
                        <td class="px-4 py-3 text-right text-gray-900 dark:text-white border-t border-gray-100 dark:border-gray-700">{{ config('shop.currency_symbol') }}{{ number_format((float)$order->total, 2) }}</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Payment proof upload --}}
        @can('uploadProof', $order)
            <div class="bg-yellow-50 dark:bg-yellow-900/20 border border-yellow-200 dark:border-yellow-800 rounded-xl p-6">
                <h2 class="text-sm font-semibold text-yellow-800 dark:text-yellow-300 mb-3">Upload Payment Proof</h2>
                @if($order->payment_proof)
                    <p class="text-sm text-yellow-700 dark:text-yellow-400 mb-3">Payment proof already uploaded on {{ $order->payment_proof_uploaded_at?->format('M j, Y H:i') }}.</p>
                @endif
                <form method="POST" action="{{ route('orders.proof', $order->order_number) }}" enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-3">
                    @csrf
                    <input type="file" name="payment_proof" accept=".jpg,.jpeg,.png,.pdf" required
                        class="flex-1 text-sm text-gray-600 dark:text-gray-400 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-yellow-100 dark:file:bg-yellow-900 file:text-yellow-800 dark:file:text-yellow-200 file:text-sm file:font-medium hover:file:bg-yellow-200">
                    <button type="submit" class="px-5 py-2 bg-yellow-600 hover:bg-yellow-700 text-white rounded-lg text-sm font-medium transition">Upload</button>
                </form>
                @error('payment_proof')
                    <p class="mt-2 text-xs text-red-500">{{ $message }}</p>
                @enderror
            </div>
        @endcan
    </div>
</x-app-layout>
