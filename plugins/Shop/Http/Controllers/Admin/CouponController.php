<?php

namespace Plugins\Shop\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Plugins\Shop\Models\Coupon;

class CouponController extends Controller
{
    public function index(): View
    {
        $coupons = Coupon::latest()->paginate(20);

        /** @phpstan-ignore argument.type */
        return view('shop::admin.coupons.index', compact('coupons'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'code'          => ['required', 'string', 'max:50', 'unique:coupons,code'],
            'type'          => ['required', 'in:percentage,fixed'],
            'value'         => ['required', 'numeric', 'min:0.01'],
            'minimum_order' => ['nullable', 'numeric', 'min:0'],
            'max_uses'      => ['nullable', 'integer', 'min:1'],
            'is_active'     => ['boolean'],
            'expires_at'    => ['nullable', 'date', 'after:now'],
        ]);

        $data['code']      = strtoupper(trim($data['code']));
        $data['is_active'] = (bool) ($data['is_active'] ?? false);

        Coupon::create($data);

        return back()->with('success', 'Coupon created.');
    }

    public function destroy(Coupon $coupon): RedirectResponse
    {
        $coupon->delete();

        return back()->with('success', 'Coupon deleted.');
    }

    public function toggle(Coupon $coupon): RedirectResponse
    {
        $coupon->update(['is_active' => ! $coupon->is_active]);

        $state = $coupon->is_active ? 'enabled' : 'disabled';

        return back()->with('success', "Coupon {$state}.");
    }
}
