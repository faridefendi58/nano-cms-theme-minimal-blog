<?php

namespace Plugins\Shop\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;
use Plugins\Shop\Http\Requests\StoreCheckoutRequest;
use Plugins\Shop\Models\Coupon;
use Plugins\Shop\Models\Order;
use Plugins\Shop\Services\CartService;
use Plugins\Shop\Services\OrderService;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
        private readonly OrderService $orderService,
    ) {
    }

    public function index(): View|RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
        }

        /** @var \Plugins\Shop\Models\Coupon|null $coupon */
        $coupon   = session('shop_coupon');
        $discount = (float) session('shop_discount', 0.0);
        $subtotal = $this->cart->subtotal();
        $items    = $this->cart->items();

        /** @phpstan-ignore argument.type */
        return view('shop::checkout', compact('items', 'subtotal', 'coupon', 'discount'));
    }

    public function store(StoreCheckoutRequest $request): RedirectResponse
    {
        if ($this->cart->isEmpty()) {
            return redirect()->route('shop.index')->with('error', 'Your cart is empty.');
        }

        /** @var \Plugins\Shop\Models\Coupon|null $coupon */
        $coupon = session('shop_coupon');

        // Re-validate coupon if present
        if ($coupon instanceof Coupon && ! $coupon->isApplicableTo($this->cart->subtotal())) {
            session()->forget(['shop_coupon', 'shop_discount']);
            $coupon = null;
        }

        /** @var \App\Models\User|null $user */
        $user = $request->user();

        $order = $this->orderService->createFromCart(
            $this->cart,
            $request->validated(),
            $coupon,
            $user,
        );

        // Clear cart and coupon session after successful order
        $this->cart->clear();
        session()->forget(['shop_coupon', 'shop_discount']);

        return redirect()
            ->route('checkout.success', $order->order_number)
            ->with('success', 'Order placed successfully!');
    }

    public function success(Order $order): View|RedirectResponse
    {
        // Only the order owner (or admin) may view the success page.
        $user = request()->user();

        if ($order->user_id !== null && ($user === null || ($user->id !== $order->user_id && ! $user->isAdmin()))) {
            abort(403);
        }

        $order->load('items');

        /** @phpstan-ignore argument.type */
        return view('shop::checkout-success', compact('order'));
    }
}
