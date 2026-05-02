<?php

namespace Plugins\Shop\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Plugins\Shop\Models\Product;
use Plugins\Shop\Services\CartService;
use Plugins\Shop\Services\OrderService;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cart,
        private readonly OrderService $orderService,
    ) {
    }

    public function index(): View
    {
        $items = $this->cart->items();

        /** @phpstan-ignore argument.type */
        return view('shop::cart', [
            'items'        => $items,
            'subtotal'     => $this->cart->subtotal(),
            'coupon'       => session('shop_coupon'),
            'discount'     => session('shop_discount', 0.0),
        ]);
    }

    public function add(Request $request, Product $product): RedirectResponse|JsonResponse
    {
        $this->authorize('view', $product);

        $quantity = max(1, (int) $request->input('quantity', 1));

        if (! $product->isInStock()) {
            if ($request->expectsJson()) {
                return response()->json(['error' => 'This product is out of stock.'], 422);
            }

            return back()->with('error', 'This product is out of stock.');
        }

        $this->cart->add($product, $quantity);

        if ($request->expectsJson()) {
            return response()->json([
                'message' => "{$product->name} added to cart.",
                'count'   => $this->cart->count(),
            ]);
        }

        return back()->with('success', "{$product->name} added to your cart.");
    }

    public function update(Request $request, int $productId): RedirectResponse
    {
        $quantity = (int) $request->input('quantity', 0);
        $this->cart->update($productId, $quantity);

        return back()->with('success', 'Cart updated.');
    }

    public function remove(int $productId): RedirectResponse
    {
        $this->cart->remove($productId);

        return back()->with('success', 'Item removed from cart.');
    }

    public function clear(): RedirectResponse
    {
        $this->cart->clear();
        session()->forget(['shop_coupon', 'shop_discount']);

        return redirect()->route('shop.index')->with('success', 'Cart cleared.');
    }

    public function applyCoupon(Request $request): RedirectResponse
    {
        $request->validate(['code' => ['required', 'string', 'max:50']]);

        $code   = $request->input('code', '');
        $result = $this->orderService->resolveCoupon($code, $this->cart->subtotal());

        if (isset($result['error'])) {
            return back()->with('error', $result['error']);
        }

        session()->put('shop_coupon', $result['coupon']);
        session()->put('shop_discount', $result['discount']);

        return back()->with('success', 'Coupon applied successfully.');
    }

    public function removeCoupon(): RedirectResponse
    {
        session()->forget(['shop_coupon', 'shop_discount']);

        return back()->with('success', 'Coupon removed.');
    }
}
