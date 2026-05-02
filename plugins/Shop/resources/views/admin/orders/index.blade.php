<x-layouts.admin title="Orders">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-bold text-gray-900">Orders</h1>
    </div>

    {{-- Filters --}}
    <form method="GET" class="flex flex-wrap gap-3 mb-6">
        <input type="text" name="search" value="{{ $search }}" placeholder="Order #, name, email…"
            class="flex-1 min-w-48 rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm">
        <select name="status" class="rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm">
            <option value="">All statuses</option>
            @foreach($statuses as $s)
                <option value="{{ $s->value }}" @selected($status === $s->value)>{{ $s->label() }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-4 py-2 bg-gray-900 text-white rounded-lg text-sm font-medium">Filter</button>
    </form>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200 overflow-x-auto">
        <table class="w-full text-sm">
            <thead class="bg-gray-50 text-gray-500 uppercase text-xs tracking-wide">
                <tr>
                    <th class="px-4 py-3 text-left">Order #</th>
                    <th class="px-4 py-3 text-left hidden md:table-cell">Customer</th>
                    <th class="px-4 py-3 text-left hidden sm:table-cell">Date</th>
                    <th class="px-4 py-3 text-left">Status</th>
                    <th class="px-4 py-3 text-right">Total</th>
                    <th class="px-4 py-3"></th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($orders as $order)
                    <tr class="hover:bg-gray-50 transition">
                        <td class="px-4 py-3 font-mono text-gray-900">{{ $order->order_number }}</td>
                        <td class="px-4 py-3 hidden md:table-cell">
                            <p class="text-gray-800">{{ $order->shipping_name }}</p>
                            <p class="text-xs text-gray-400">{{ $order->shipping_email }}</p>
                        </td>
                        <td class="px-4 py-3 text-gray-500 hidden sm:table-cell">{{ $order->created_at->format('M j, Y') }}</td>
                        <td class="px-4 py-3">
                            <span class="inline-block px-2 py-0.5 rounded-full text-xs font-medium {{ $order->status->color() }}">{{ $order->status->label() }}</span>
                        </td>
                        <td class="px-4 py-3 text-right font-semibold text-gray-900">{{ config('shop.currency_symbol') }}{{ number_format((float)$order->total, 2) }}</td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.shop.orders.show', $order) }}" class="text-xs text-indigo-600 hover:underline">View</a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-12 text-center text-gray-400">No orders found.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $orders->links() }}</div>
</x-layouts.admin>
