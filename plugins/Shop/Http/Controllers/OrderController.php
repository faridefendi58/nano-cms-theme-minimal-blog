<?php

namespace Plugins\Shop\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Plugins\Shop\Models\Order;

class OrderController extends Controller
{
    public function index(Request $request): View
    {
        $orders = Order::where('user_id', $request->user()?->id)
            ->with('items')
            ->latest()
            ->paginate(15);

        /** @phpstan-ignore argument.type */
        return view('shop::orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        $this->authorize('view', $order);

        $order->load('items.product');

        /** @phpstan-ignore argument.type */
        return view('shop::orders.show', compact('order'));
    }

    public function uploadProof(Request $request, Order $order): RedirectResponse
    {
        $this->authorize('uploadProof', $order);

        $request->validate([
            'payment_proof' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:4096'],
        ]);

        $path = $request->file('payment_proof')?->store('shop/payment-proofs', 'public');

        $order->update([
            'payment_proof'             => $path,
            'payment_proof_uploaded_at' => now(),
        ]);

        return back()->with('success', 'Payment proof uploaded. We will process your order shortly.');
    }
}
