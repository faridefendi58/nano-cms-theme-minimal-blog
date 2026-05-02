<?php

namespace Plugins\Shop\Services;

use Illuminate\Support\Collection;
use Plugins\Shop\Models\Product;

/**
 * Session-based shopping cart.
 *
 * Cart items are stored in the session under the key 'shop_cart' as an
 * associative array keyed by product ID:
 *
 *   [
 *     1 => ['product_id' => 1, 'name' => '...', 'slug' => '...', 'price' => 9.99,
 *           'image' => '...', 'quantity' => 2, 'type' => 'physical'],
 *   ]
 */
class CartService
{
    private const SESSION_KEY = 'shop_cart';

    // -------------------------------------------------------------------------
    // Mutation
    // -------------------------------------------------------------------------

    /**
     * Add a product to the cart, merging quantity if already present.
     */
    public function add(Product $product, int $quantity = 1): void
    {
        if ($quantity < 1) {
            return;
        }

        $cart = $this->raw();
        $id   = $product->id;

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                'product_id' => $id,
                'name'       => $product->name,
                'slug'       => $product->slug,
                'price'      => $product->effectivePrice(),
                'image'      => $product->cover_image,
                'quantity'   => $quantity,
                'type'       => $product->type->value,
            ];
        }

        // Respect stock limit
        if ($product->stock !== null) {
            $cart[$id]['quantity'] = min($cart[$id]['quantity'], $product->stock);
        }

        session()->put(self::SESSION_KEY, $cart);
    }

    /**
     * Set the quantity for a cart item. Removes the item when quantity ≤ 0.
     */
    public function update(int $productId, int $quantity): void
    {
        $cart = $this->raw();

        if (! isset($cart[$productId])) {
            return;
        }

        if ($quantity <= 0) {
            unset($cart[$productId]);
        } else {
            $cart[$productId]['quantity'] = $quantity;
        }

        session()->put(self::SESSION_KEY, $cart);
    }

    /**
     * Remove a specific item from the cart.
     */
    public function remove(int $productId): void
    {
        $cart = $this->raw();
        unset($cart[$productId]);
        session()->put(self::SESSION_KEY, $cart);
    }

    /**
     * Empty the entire cart.
     */
    public function clear(): void
    {
        session()->forget(self::SESSION_KEY);
    }

    // -------------------------------------------------------------------------
    // Read
    // -------------------------------------------------------------------------

    /**
     * Return all cart items as a Collection.
     *
     * @return Collection<int, array{product_id: int, name: string, slug: string, price: float, image: string|null, quantity: int, type: string}>
     */
    public function items(): Collection
    {
        /** @phpstan-ignore return.type */
        return collect($this->raw())->values();
    }

    /**
     * Total number of individual units in the cart.
     */
    public function count(): int
    {
        return (int) array_sum(array_column($this->raw(), 'quantity'));
    }

    public function isEmpty(): bool
    {
        return empty($this->raw());
    }

    /**
     * Sum of (price × quantity) for all items.
     */
    public function subtotal(): float
    {
        return (float) array_sum(
            array_map(
                fn (array $item) => $item['price'] * $item['quantity'],
                $this->raw(),
            ),
        );
    }

    /**
     * Grand total after applying discount and shipping.
     */
    public function total(float $discount = 0.0, float $shippingCost = 0.0): float
    {
        return max(0.0, $this->subtotal() - $discount + $shippingCost);
    }

    // -------------------------------------------------------------------------
    // Internal
    // -------------------------------------------------------------------------

    /**
     * @return array<int, array{product_id: int, name: string, slug: string, price: float, image: string|null, quantity: int, type: string}>
     */
    private function raw(): array
    {
        /** @var array<int, array{product_id: int, name: string, slug: string, price: float, image: string|null, quantity: int, type: string}> $data */
        $data = session()->get(self::SESSION_KEY, []);

        return $data;
    }
}
