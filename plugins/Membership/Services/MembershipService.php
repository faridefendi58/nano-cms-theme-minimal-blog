<?php

namespace Plugins\Membership\Services;

use App\Enums\MembershipStatus;
use App\Enums\Role;
use App\Models\User;
use Plugins\Membership\Enums\SubscriptionStatus;
use Plugins\Membership\Models\Membership;
use Plugins\Membership\Models\Plan;

class MembershipService
{
    private const DEFAULT_DAYS = 30;

    /**
     * Create a new pending membership for the user on the given plan,
     * and generate a unique invoice number.
     */
    public function createPending(User $user, Plan $plan): Membership
    {
        $membership = Membership::create([
            'user_id' => $user->id,
            'plan_id' => $plan->id,
            'status'  => SubscriptionStatus::Pending,
        ]);

        $membership->update([
            'invoice_number' => sprintf('TM-%s-%05d', now()->format('Ymd'), $membership->id),
        ]);

        $membership->refresh();

        return $membership;
    }

    /**
     * Activate a membership: set dates using the linked plan duration,
     * update the user's cached status, and promote guests to member role.
     */
    public function activate(Membership $membership): void
    {
        $days  = $membership->plan !== null ? $membership->plan->duration_days : self::DEFAULT_DAYS;
        $start = now()->toDateString();
        $end   = now()->addDays($days)->toDateString();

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
