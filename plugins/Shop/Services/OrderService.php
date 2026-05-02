<?php

namespace Plugins\Shop\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Plugins\Shop\Models\Coupon;
use Plugins\Shop\Models\Order;
use Plugins\Shop\Models\Product;

class OrderService
{
    /**
     * Create an Order (and its OrderItems) from the current cart in a transaction.
     *
     * @param CartService                                                                                                    $cart
     * @param array{name: string, email: string, phone?: string, address: string, city: string, state?: string, postal_code?: string, country: string, notes?: string} $shipping
     * @param Coupon|null                                                                                                    $coupon
     * @param User|null                                                                                                      $user
     */
    public function createFromCart(
        CartService $cart,
        array $shipping,
        ?Coupon $coupon,
        ?User $user,
    ): Order {
        $subtotal     = $cart->subtotal();
        $discount     = $coupon?->calculateDiscount($subtotal) ?? 0.0;
        $shippingCost = $this->calculateShipping($cart, $subtotal - $discount);
        $total        = $cart->total($discount, $shippingCost);

        return DB::transaction(function () use (
            $cart,
            $shipping,
            $coupon,
            $user,
            $subtotal,
            $discount,
            $shippingCost,
            $total,
        ): Order {
            /** @var Order $order */
            $order = Order::create([
                'user_id'              => $user?->id,
                'order_number'         => $this->generateOrderNumber(),
                'status'               => 'pending_payment',
                'subtotal'             => $subtotal,
                'discount'             => $discount,
                'shipping_cost'        => $shippingCost,
                'total'                => $total,
                'coupon_id'            => $coupon?->id,
                'coupon_code'          => $coupon?->code,
                'shipping_name'        => $shipping['name'],
                'shipping_email'       => $shipping['email'],
                'shipping_phone'       => $shipping['phone'] ?? null,
                'shipping_address'     => $shipping['address'],
                'shipping_city'        => $shipping['city'],
                'shipping_state'       => $shipping['state'] ?? null,
                'shipping_postal_code' => $shipping['postal_code'] ?? null,
                'shipping_country'     => $shipping['country'],
                'notes'                => $shipping['notes'] ?? null,
            ]);

            foreach ($cart->items() as $item) {
                $order->items()->create([
                    'product_id'   => $item['product_id'],
                    'product_name' => $item['name'],
                    'product_sku'  => null,
                    'product_type' => $item['type'],
                    'unit_price'   => $item['price'],
                    'quantity'     => $item['quantity'],
                    'total'        => $item['price'] * $item['quantity'],
                ]);

                // Decrement stock for physical products
                Product::where('id', $item['product_id'])
                    ->where('type', 'physical')
                    ->whereNotNull('stock')
                    ->decrement('stock', $item['quantity']);
            }

            // Increment coupon usage
            if ($coupon !== null) {
                $coupon->increment('uses_count');
            }

            return $order;
        });
    }

    /**
     * Validate a coupon code against the current subtotal and return the Coupon
     * model when valid, or null with an error message.
     *
     * @return array{coupon: Coupon, discount: float}|array{error: string}
     */
    public function resolveCoupon(string $code, float $subtotal): array
    {
        $coupon = Coupon::where('code', strtoupper(trim($code)))->first();

        if ($coupon === null) {
            return ['error' => 'Coupon code not found.'];
        }

        if (! $coupon->isApplicableTo($subtotal)) {
            if (! $coupon->isUsable()) {
                return ['error' => 'This coupon is no longer valid.'];
            }

            return ['error' => sprintf(
                'A minimum order of %s is required to use this coupon.',
                number_format((float) $coupon->minimum_order, 2),
            )];
        }

        return [
            'coupon'   => $coupon,
            'discount' => $coupon->calculateDiscount($subtotal),
        ];
    }

    public function generateOrderNumber(): string
    {
        do {
            $number = 'ORD-' . strtoupper(Str::random(8));
        } while (Order::where('order_number', $number)->exists());

        return $number;
    }

    private function calculateShipping(CartService $cart, float $subtotalAfterDiscount): float
    {
        // If all items are digital, no shipping applies.
        $hasPhysical = $cart->items()->contains(fn (array $i) => $i['type'] === 'physical');

        if (! $hasPhysical) {
            return 0.0;
        }

        /** @var float|null $threshold */
        $threshold = config('shop.free_shipping_threshold');

        if ($threshold !== null && $subtotalAfterDiscount >= $threshold) {
            return 0.0;
        }

        return (float) config('shop.shipping_rate', 0.0);
    }
}
