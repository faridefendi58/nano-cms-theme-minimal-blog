<?php

namespace Plugins\Shop\Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Database\Factories\UserFactory;
use PHPUnit\Framework\Attributes\Test;
use Plugins\Shop\Database\Factories\ProductFactory;
use Plugins\Shop\Models\Product;
use Plugins\Shop\Tests\ShopTestCase;

class AdminProductTest extends ShopTestCase
{

    private function admin(): User
    {
        return UserFactory::new()->create(['role' => Role::Admin]);
    }

    private function regularUser(): User
    {
        return UserFactory::new()->create(['role' => Role::Guest]);
    }

    // -------------------------------------------------------------------------
    // Access control
    // -------------------------------------------------------------------------

    #[Test]
    public function guestIsRedirectedFromAdminProducts(): void
    {
        $this->get(route('admin.shop.products.index'))->assertRedirect(route('login'));
    }

    #[Test]
    public function regularUserCannotAccessAdminProducts(): void
    {
        $this->actingAs($this->regularUser())
            ->get(route('admin.shop.products.index'))
            ->assertForbidden();
    }

    #[Test]
    public function adminCanViewProductsList(): void
    {
        ProductFactory::new()->active()->count(3)->create();

        $this->actingAs($this->admin())
            ->get(route('admin.shop.products.index'))
            ->assertOk();
    }

    // -------------------------------------------------------------------------
    // CRUD
    // -------------------------------------------------------------------------

    #[Test]
    public function adminCanCreateProduct(): void
    {
        $admin = $this->admin();

        $response = $this->actingAs($admin)->post(route('admin.shop.products.store'), [
            'name'        => 'Test Widget',
            'slug'        => 'test-widget',
            'description' => 'A test product.',
            'type'        => 'physical',
            'price'       => '29.99',
            'is_active'   => '1',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('products', ['slug' => 'test-widget']);
    }

    #[Test]
    public function adminCanDeleteProduct(): void
    {
        $admin   = $this->admin();
        $product = ProductFactory::new()->active()->create();

        $this->actingAs($admin)
            ->delete(route('admin.shop.products.destroy', $product))
            ->assertRedirect();

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }

    #[Test]
    public function adminCanToggleProductActiveStatus(): void
    {
        $admin   = $this->admin();
        $product = ProductFactory::new()->active()->create();

        $this->actingAs($admin)
            ->patch(route('admin.shop.products.toggle', $product))
            ->assertRedirect();

        $this->assertDatabaseHas('products', ['id' => $product->id, 'is_active' => false]);
    }
}
