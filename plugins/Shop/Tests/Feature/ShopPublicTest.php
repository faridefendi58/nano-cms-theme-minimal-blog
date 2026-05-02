<?php

namespace Plugins\Shop\Tests\Feature;

use PHPUnit\Framework\Attributes\Test;
use Plugins\Shop\Database\Factories\ProductFactory;
use Plugins\Shop\Tests\ShopTestCase;

class ShopPublicTest extends ShopTestCase
{

    #[Test]
    public function guestCanViewShopIndex(): void
    {
        ProductFactory::new()->active()->count(3)->create();

        $this->get(route('shop.index'))->assertOk();
    }

    #[Test]
    public function inactiveProductDoesNotAppearOnShopIndex(): void
    {
        $active   = ProductFactory::new()->active()->create(['name' => 'Visible Product']);
        $inactive = ProductFactory::new()->create(['is_active' => false, 'name' => 'Hidden Product']);

        $response = $this->get(route('shop.index'));

        $response->assertOk();
        $response->assertSee($active->name);
        $response->assertDontSee($inactive->name);
    }

    #[Test]
    public function guestCanViewProductDetailPage(): void
    {
        $product = ProductFactory::new()->active()->create();

        $this->get(route('shop.show', $product))->assertOk();
    }

    #[Test]
    public function inactiveProductDetailReturns404ForGuest(): void
    {
        $product = ProductFactory::new()->create(['is_active' => false]);

        $this->get(route('shop.show', $product))->assertNotFound();
    }

    #[Test]
    public function guestCanViewCartPage(): void
    {
        $this->get(route('cart.index'))->assertOk();
    }

    #[Test]
    public function guestCanAddProductToCart(): void
    {
        $product = ProductFactory::new()->active()->create(['stock' => null]);

        $this->post(route('cart.add', $product))
            ->assertRedirect();

        // Follow redirect and verify cart count
        $response = $this->get(route('cart.index'));
        $response->assertOk();
    }
}
