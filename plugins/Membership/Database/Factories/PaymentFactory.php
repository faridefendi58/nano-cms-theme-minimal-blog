<?php

namespace Plugins\Membership\Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Plugins\Membership\Enums\PaymentStatus;
use Plugins\Membership\Models\Payment;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    protected $model = Payment::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'amount'  => fake()->randomFloat(2, 10, 500),
            'proof'   => 'private/payments/test/proof.jpg',
            'status'  => PaymentStatus::Pending,
        ];
    }
}
