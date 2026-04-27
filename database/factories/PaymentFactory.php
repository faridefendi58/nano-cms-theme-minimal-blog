<?php

namespace Database\Factories;

use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'amount'  => fake()->randomFloat(2, 10, 500),
            'proof'   => 'private/payments/test/proof.jpg',
            'status'  => \App\Enums\PaymentStatus::Pending,
        ];
    }
}
