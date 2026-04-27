<?php

namespace App\Services;

use App\Enums\MembershipStatus;
use App\Enums\Role;
use App\Enums\SubscriptionStatus;
use App\Models\Membership;
use App\Models\User;

class MembershipService
{
    private const MEMBERSHIP_DAYS = 30;

    /**
     * Create a new pending membership record for the user.
     */
    public function createPending(User $user): Membership
    {
        return Membership::create([
            'user_id' => $user->id,
            'status'  => SubscriptionStatus::Pending,
        ]);
    }

    /**
     * Activate a membership: set dates, update the user's cached status,
     * and promote guests to the member role automatically.
     */
    public function activate(Membership $membership): void
    {
        $start = now()->toDateString();
        $end   = now()->addDays(self::MEMBERSHIP_DAYS)->toDateString();

        $membership->update([
            'status'     => SubscriptionStatus::Active,
            'start_date' => $start,
            'end_date'   => $end,
        ]);

        $user = $membership->user;

        $user->membership_status = MembershipStatus::Active;

        // Promote a guest to member when their first payment is approved.
        if ($user->hasRole(Role::Guest)) {
            $user->role = Role::Member;
        }

        $user->save();
    }

    /**
     * Expire a membership and reset the user's cached status to inactive.
     */
    public function expire(Membership $membership): void
    {
        $membership->update(['status' => SubscriptionStatus::Expired]);

        $membership->user->update([
            'membership_status' => MembershipStatus::Inactive,
        ]);
    }
}
