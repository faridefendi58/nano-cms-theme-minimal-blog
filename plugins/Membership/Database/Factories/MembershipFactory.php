<?php

namespace Plugins\Membership\Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Plugins\Membership\Enums\SubscriptionStatus;
use Plugins\Membership\Models\Membership;

/**
 * @extends Factory<Membership>
 */
class MembershipFactory extends Factory
{
    protected $model = Membership::class;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'status'  => SubscriptionStatus::Pending,
        ];
    }
}
