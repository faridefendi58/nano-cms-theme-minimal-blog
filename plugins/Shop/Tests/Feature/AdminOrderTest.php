<?php

namespace Plugins\Shop\Tests\Feature;

use App\Enums\Role;
use App\Models\User;
use Database\Factories\UserFactory;
use PHPUnit\Framework\Attributes\Test;
use Plugins\Shop\Database\Factories\OrderFactory;
use Plugins\Shop\Enums\OrderStatus;
use Plugins\Shop\Tests\ShopTestCase;

class AdminOrderTest extends ShopTestCase
{

    private function admin(): User
    {
        return UserFactory::new()->create(['role' => Role::Admin]);
    }

    // -------------------------------------------------------------------------
    // Access control
    // -------------------------------------------------------------------------

    #[Test]
    public function guestIsRedirectedFromAdminOrders(): void
    {
        $this->get(route('admin.shop.orders.index'))->assertRedirect(route('login'));
    }

    // -------------------------------------------------------------------------
    // Listing
    // -------------------------------------------------------------------------

    #[Test]
    public function adminCanViewOrdersList(): void
    {
        OrderFactory::new()->count(3)->create();

        $this->actingAs($this->admin())
            ->get(route('admin.shop.orders.index'))
            ->assertOk();
    }

    #[Test]
    public function adminCanViewOrderDetail(): void
    {
        $order = OrderFactory::new()->create();

        $this->actingAs($this->admin())
            ->get(route('admin.shop.orders.show', $order))
            ->assertOk()
            ->assertSee($order->order_number);
    }

    // -------------------------------------------------------------------------
    // Status transitions
    // -------------------------------------------------------------------------

    #[Test]
    public function adminCanTransitionOrderStatus(): void
    {
        $order = OrderFactory::new()->pendingPayment()->create();

        $this->actingAs($this->admin())
            ->patch(route('admin.shop.orders.status', $order), ['status' => 'processing'])
            ->assertRedirect();

        $this->assertDatabaseHas('orders', [
            'id'     => $order->id,
            'status' => OrderStatus::Processing->value,
        ]);
    }

    #[Test]
    public function adminCannotTransitionToDisallowedStatus(): void
    {
        // A PendingPayment order cannot jump directly to Delivered.
        $order = OrderFactory::new()->pendingPayment()->create();

        $this->actingAs($this->admin())
            ->patch(route('admin.shop.orders.status', $order), ['status' => 'delivered'])
            ->assertRedirect();

        // Status must remain unchanged
        $this->assertDatabaseHas('orders', [
            'id'     => $order->id,
            'status' => OrderStatus::PendingPayment->value,
        ]);
    }

    #[Test]
    public function ordersCanBeFilteredByStatus(): void
    {
        OrderFactory::new()->pendingPayment()->create();
        OrderFactory::new()->create(['status' => OrderStatus::Shipped]);

        $response = $this->actingAs($this->admin())
            ->get(route('admin.shop.orders.index', ['status' => 'pending_payment']));

        $response->assertOk();
    }
}
