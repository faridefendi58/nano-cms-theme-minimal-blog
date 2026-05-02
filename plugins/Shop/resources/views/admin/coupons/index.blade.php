<x-layouts.admin title="Coupons">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-xl font-bold text-gray-900">Coupons</h1>
    </div>

    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-50 border border-green-200 px-4 py-3 text-green-700 text-sm">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="mb-4 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-red-700 text-sm">{{ session('error') }}</div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

        {{-- Create form --}}
        <div class="bg-white rounded-xl border border-gray-200 shadow-sm p-5 h-fit">
            <h2 class="text-sm font-semibold text-gray-900 mb-4">New Coupon</h2>
            <form method="POST" action="{{ route('admin.shop.coupons.store') }}" class="space-y-3 text-sm">
                @csrf
                <div>
                    <label class="block font-medium text-gray-700 mb-1">Code <span class="text-red-500">*</span></label>
                    <input type="text" name="code" value="{{ old('code') }}" required placeholder="SUMMER20"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm font-mono uppercase focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('code')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Type</label>
                        <select name="type" class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="percentage" @selected(old('type') === 'percentage')>Percentage %</option>
                            <option value="fixed"      @selected(old('type') === 'fixed')>Fixed $</option>
                        </select>
                    </div>
                    <div>
                        <label class="block font-medium text-gray-700 mb-1">Value <span class="text-red-500">*</span></label>
                        <input type="number" name="value" value="{{ old('value') }}" min="0.01" step="0.01" required
                            class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                        @error('value')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div>
                    <label class="block font-medium text-gray-700 mb-1">Min. Order Amount</label>
                    <input type="number" name="minimum_order" value="{{ old('minimum_order') }}" min="0" step="0.01"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block font-medium text-gray-700 mb-1">Max Uses <small class="text-gray-400">(blank = unlimited)</small></label>
                    <input type="number" name="max_uses" value="{{ old('max_uses') }}" min="1"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                </div>
                <div>
                    <label class="block font-medium text-gray-700 mb-1">Expires At</label>
                    <input type="datetime-local" name="expires_at" value="{{ old('expires_at') }}"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500">
                    @error('expires_at')<p class="mt-1 text-xs text-red-500">{{ $message }}</p>@enderror
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" id="is_active" name="is_active" value="1" class="rounded" @checked(old('is_active', true))>
                    <label for="is_active" class="text-sm text-gray-700">Active</label>
                </div>
                <button type="submit" class="w-full py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-medium rounded-lg transition text-sm">
                    Create Coupon
                </button>
            </form>
        </div>

        {{-- Coupon list --}}
        <div class="lg:col-span-2">
            @if($coupons->isEmpty())
                <p class="text-gray-500 text-sm py-10 text-center">No coupons yet.</p>
            @else
                <div class="bg-white rounded-xl border border-gray-200 shadow-sm overflow-hidden text-sm">
                    <table class="w-full">
                        <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wide">
                            <tr>
                                <th class="px-4 py-3 text-left">Code</th>
                                <th class="px-4 py-3 text-left hidden sm:table-cell">Type / Value</th>
                                <th class="px-4 py-3 text-center">Uses</th>
                                <th class="px-4 py-3 text-center">Status</th>
                                <th class="px-4 py-3 text-left hidden lg:table-cell">Expires</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($coupons as $coupon)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-4 py-3 font-mono font-semibold text-gray-900">{{ $coupon->code }}</td>
                                    <td class="px-4 py-3 text-gray-600 hidden sm:table-cell">
                                        @if($coupon->type->value === 'percentage')
                                            {{ $coupon->value }}% off
                                        @else
                                            {{ config('shop.currency_symbol') }}{{ number_format((float)$coupon->value, 2) }} off
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-center text-gray-500">
                                        {{ $coupon->uses_count }}{{ $coupon->max_uses ? '/'.$coupon->max_uses : '' }}
                                    </td>
                                    <td class="px-4 py-3 text-center">
                                        <form method="POST" action="{{ route('admin.shop.coupons.toggle', $coupon) }}">
                                            @csrf @method('PATCH')
                                            <button type="submit" class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium cursor-pointer
                                                {{ $coupon->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                                                {{ $coupon->is_active ? 'Active' : 'Inactive' }}">
                                            </button>
                                        </form>
                                    </td>
                                    <td class="px-4 py-3 text-gray-500 hidden lg:table-cell">
                                        {{ $coupon->expires_at ? $coupon->expires_at->format('M j, Y') : '—' }}
                                    </td>
                                    <td class="px-4 py-3 text-right">
                                        <form method="POST" action="{{ route('admin.shop.coupons.destroy', $coupon) }}" onsubmit="return confirm('Delete coupon?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-xs text-red-500 hover:text-red-700">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="mt-4">{{ $coupons->links() }}</div>
            @endif
        </div>
    </div>
</x-layouts.admin>
