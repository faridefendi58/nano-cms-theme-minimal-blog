<x-layouts.admin title="Order {{ $order->order_number }}">
    <div class="flex items-center gap-3 mb-6">
        <a href="{{ route('admin.shop.orders.index') }}" class="text-gray-400 hover:text-gray-600">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <h1 class="text-xl font-bold text-gray-900">Order {{ $order->order_number }}</h1>
        <span class="inline-block px-2.5 py-0.5 rounded-full text-xs font-medium {{ $order->status->color() }}">{{ $order->status->label() }}</span>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-green-700 text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-red-700 text-sm">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Left: items + totals --}}
        <div class="lg:col-span-2 space-y-5">

            <div class="bg-white rounded-xl border border-gray-200 overflow-hidden">
                <div class="px-4 py-3 border-b border-gray-100 text-sm font-semibold text-gray-900">Items</div>
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                        <tr>
                            <th class="px-4 py-2 text-left">Product</th>
                            <th class="px-4 py-2 text-center">Qty</th>
                            <th class="px-4 py-2 text-right">Unit</th>
                            <th class="px-4 py-2 text-right">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($order->items as $item)
                            <tr>
                                <td class="px-4 py-3">
                                    <p class="font-medium text-gray-900">{{ $item->product_name }}</p>
                                    @if($item->product_sku)
                                        <p class="text-xs text-gray-400">SKU: {{ $item->product_sku }}</p>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center text-gray-500">{{ $item->quantity }}</td>
                                <td class="px-4 py-3 text-right text-gray-600">{{ config('shop.currency_symbol') }}{{ number_format((float)$item->unit_price, 2) }}</td>
                                <td class="px-4 py-3 text-right font-medium text-gray-900">{{ config('shop.currency_symbol') }}{{ number_format((float)$item->total, 2) }}</td>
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
                                <td colspan="3" class="px-4 py-2 text-right text-green-600">Discount @if($order->coupon_code)({{ $order->coupon_code }})@endif</td>
                                <td class="px-4 py-2 text-right text-green-600">−{{ config('shop.currency_symbol') }}{{ number_format((float)$order->discount, 2) }}</td>
                            </tr>
                        @endif
                        @if($order->shipping_cost > 0)
                            <tr>
                                <td colspan="3" class="px-4 py-2 text-right text-gray-500">Shipping</td>
                                <td class="px-4 py-2 text-right">{{ config('shop.currency_symbol') }}{{ number_format((float)$order->shipping_cost, 2) }}</td>
                            </tr>
                        @endif
                        <tr class="font-bold">
                            <td colspan="3" class="px-4 py-3 text-right text-gray-900 border-t border-gray-100">Total</td>
                            <td class="px-4 py-3 text-right text-gray-900 border-t border-gray-100">{{ config('shop.currency_symbol') }}{{ number_format((float)$order->total, 2) }}</td>
                        </tr>
                    </tfoot>
                </table>
            </div>

            {{-- Payment proof --}}
            @if($order->payment_proof)
                <div class="bg-white rounded-xl border border-gray-200 p-4 text-sm">
                    <h3 class="font-semibold text-gray-900 mb-2">Payment Proof</h3>
                    <p class="text-gray-500 mb-2">Uploaded: {{ $order->payment_proof_uploaded_at?->format('M j, Y H:i') }}</p>
                    @if(str_ends_with($order->payment_proof, '.pdf'))
                        <a href="{{ Storage::url($order->payment_proof) }}" target="_blank" class="text-indigo-600 hover:underline">View PDF</a>
                    @else
                        <img src="{{ Storage::url($order->payment_proof) }}" class="max-w-sm rounded-lg border border-gray-200">
                    @endif
                </div>
            @endif

            @if($order->notes)
                <div class="bg-white rounded-xl border border-gray-200 p-4 text-sm">
                    <h3 class="font-semibold text-gray-900 mb-1">Notes</h3>
                    <p class="text-gray-600">{{ $order->notes }}</p>
                </div>
            @endif
        </div>

        {{-- Right sidebar --}}
        <div class="space-y-4 text-sm">

            {{-- Shipping --}}
            <div class="bg-white rounded-xl border border-gray-200 p-4">
                <h3 class="font-semibold text-gray-900 mb-3">Shipping To</h3>
                <address class="not-italic text-gray-600 space-y-0.5">
                    <p class="font-medium text-gray-800">{{ $order->shipping_name }}</p>
                    <p>{{ $order->shipping_email }}</p>
                    @if($order->shipping_phone)<p>{{ $order->shipping_phone }}</p>@endif
                    <p>{{ $order->shipping_address }}</p>
                    <p>{{ $order->shipping_city }}@if($order->shipping_state), {{ $order->shipping_state }}@endif</p>
                    <p>{{ $order->shipping_country }}@if($order->shipping_postal_code) {{ $order->shipping_postal_code }}@endif</p>
                </address>
            </div>

            {{-- Update status --}}
            @can('updateStatus', $order)
                @php $allowed = $order->status->allowedTransitions(); @endphp
                @if(count($allowed) > 0)
                    <div class="bg-white rounded-xl border border-gray-200 p-4">
                        <h3 class="font-semibold text-gray-900 mb-3">Update Status</h3>
                        <form method="POST" action="{{ route('admin.shop.orders.status', $order) }}" class="flex gap-2">
                            @csrf @method('PATCH')
                            <select name="status" class="flex-1 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm">
                                @foreach($allowed as $s)
                                    <option value="{{ $s->value }}">{{ $s->label() }}</option>
                                @endforeach
                            </select>
                            <button type="submit" class="px-3 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-medium transition">Save</button>
                        </form>
                    </div>
                @endif
            @endcan

            {{-- Timestamps --}}
            <div class="bg-white rounded-xl border border-gray-200 p-4 text-xs text-gray-500 space-y-1">
                <div class="flex justify-between"><span>Created</span><span>{{ $order->created_at->format('M j, Y H:i') }}</span></div>
                @if($order->shipped_at)
                    <div class="flex justify-between"><span>Shipped</span><span>{{ $order->shipped_at->format('M j, Y H:i') }}</span></div>
                @endif
                @if($order->delivered_at)
                    <div class="flex justify-between"><span>Delivered</span><span>{{ $order->delivered_at->format('M j, Y H:i') }}</span></div>
                @endif
            </div>
        </div>
    </div>
</x-layouts.admin>
