<?php

namespace Plugins\Shop\Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Plugins\Shop\Enums\OrderStatus;
use Plugins\Shop\Models\Order;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    public function definition(): array
    {
        $subtotal = $this->faker->randomFloat(2, 10, 500);

        return [
            'user_id'          => null,
            'order_number'     => 'ORD-' . strtoupper(\Illuminate\Support\Str::random(8)),
            'status'           => OrderStatus::Processing,
            'subtotal'         => $subtotal,
            'discount'         => 0.00,
            'shipping_cost'    => 5.00,
            'total'            => $subtotal + 5.00,
            'coupon_id'        => null,
            'coupon_code'      => null,
            'shipping_name'    => $this->faker->name(),
            'shipping_email'   => $this->faker->safeEmail(),
            'shipping_phone'   => $this->faker->optional()->phoneNumber(),
            'shipping_address' => $this->faker->streetAddress(),
            'shipping_city'    => $this->faker->city(),
            'shipping_state'   => $this->faker->optional()->word(),
            'shipping_postal_code' => $this->faker->optional()->postcode(),
            'shipping_country' => 'US',
            'notes'            => null,
            'payment_proof'    => null,
            'payment_proof_uploaded_at' => null,
            'shipped_at'       => null,
            'delivered_at'     => null,
        ];
    }

    public function pendingPayment(): static
    {
        return $this->state(['status' => OrderStatus::PendingPayment]);
    }

    public function shipped(): static
    {
        return $this->state(['status' => OrderStatus::Shipped, 'shipped_at' => now()]);
    }

    public function delivered(): static
    {
        return $this->state(['status' => OrderStatus::Delivered, 'shipped_at' => now()->subDays(3), 'delivered_at' => now()]);
    }
}
