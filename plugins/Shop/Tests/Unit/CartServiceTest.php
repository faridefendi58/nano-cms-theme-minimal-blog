<?php

namespace Plugins\Shop\Tests\Unit;

use PHPUnit\Framework\Attributes\Test;
use Plugins\Shop\Database\Factories\ProductFactory;
use Plugins\Shop\Services\CartService;
use Plugins\Shop\Tests\ShopTestCase;

class CartServiceTest extends ShopTestCase
{
    private CartService $cart;

    protected function setUp(): void
    {
        parent::setUp();
        $this->cart = new CartService();
        $this->cart->clear();
    }

    #[Test]
    public function cartIsEmptyInitially(): void
    {
        $this->assertTrue($this->cart->isEmpty());
        $this->assertSame(0, $this->cart->count());
    }

    #[Test]
    public function addingProductPutsItInCart(): void
    {
        $product = ProductFactory::new()->active()->create(['price' => 10.00, 'sale_price' => null, 'stock' => null]);

        $this->cart->add($product);

        $this->assertFalse($this->cart->isEmpty());
        $this->assertSame(1, $this->cart->count());
    }

    #[Test]
    public function addingTheSameProductMergesQuantity(): void
    {
        $product = ProductFactory::new()->active()->create(['price' => 10.00, 'sale_price' => null, 'stock' => null]);

        $this->cart->add($product, 2);
        $this->cart->add($product, 3);

        $this->assertSame(5, $this->cart->count());
    }

    #[Test]
    public function addRespectStockLimit(): void
    {
        $product = ProductFactory::new()->active()->create(['price' => 10.00, 'sale_price' => null, 'stock' => 3]);

        $this->cart->add($product, 10);

        $this->assertSame(3, $this->cart->count());
    }

    #[Test]
    public function removeDeletesItemFromCart(): void
    {
        $product = ProductFactory::new()->active()->create(['price' => 10.00, 'sale_price' => null, 'stock' => null]);
        $this->cart->add($product);

        $this->cart->remove($product->id);

        $this->assertTrue($this->cart->isEmpty());
    }

    #[Test]
    public function updateToZeroRemovesItem(): void
    {
        $product = ProductFactory::new()->active()->create(['price' => 10.00, 'sale_price' => null, 'stock' => null]);
        $this->cart->add($product, 3);

        $this->cart->update($product->id, 0);

        $this->assertTrue($this->cart->isEmpty());
    }

    #[Test]
    public function subtotalCalculatesCorrectly(): void
    {
        $a = ProductFactory::new()->active()->create(['price' => 10.00, 'sale_price' => null, 'stock' => null]);
        $b = ProductFactory::new()->active()->create(['price' => 5.00, 'sale_price' => null, 'stock' => null]);

        $this->cart->add($a, 2); // 20.00
        $this->cart->add($b, 1); // 5.00

        $this->assertEqualsWithDelta(25.00, $this->cart->subtotal(), 0.001);
    }

    #[Test]
    public function totalAppliesDiscountAndShipping(): void
    {
        $product = ProductFactory::new()->active()->create(['price' => 100.00, 'sale_price' => null, 'stock' => null]);
        $this->cart->add($product);

        $total = $this->cart->total(discount: 10.00, shippingCost: 5.00);

        $this->assertEqualsWithDelta(95.00, $total, 0.001);
    }

    #[Test]
    public function clearEmptiesCart(): void
    {
        $product = ProductFactory::new()->active()->create(['price' => 10.00, 'sale_price' => null, 'stock' => null]);
        $this->cart->add($product);

        $this->cart->clear();

        $this->assertTrue($this->cart->isEmpty());
    }
}
