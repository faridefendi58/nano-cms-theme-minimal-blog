<?php

namespace Plugins\Membership\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Plugins\Membership\Enums\PaymentStatus;
use Plugins\Membership\Models\Membership;
use Plugins\Membership\Models\Payment;

class PaymentService
{
    public function __construct(private readonly MembershipService $membershipService)
    {
    }

    /**
     * Store the uploaded proof and record a payment against an existing pending membership.
     * Amount is sourced from the membership's plan price.
     *
     * @throws ValidationException
     */
    public function submitForMembership(User $user, Membership $membership, UploadedFile $proof): Payment
    {
        if (!$membership->isPending()) {
            throw ValidationException::withMessages([
                'proof' => 'This membership order is no longer pending.',
            ]);
        }

        $hasPending = $membership->payments()->where('status', PaymentStatus::Pending)->exists();

        if ($hasPending) {
            throw ValidationException::withMessages([
                'proof' => 'A payment proof is already awaiting review for this order.',
            ]);
        }

        $path = $this->storeProof($user, $proof);

        return Payment::create([
            'user_id'       => $user->id,
            'membership_id' => $membership->id,
            'amount'        => $membership->plan !== null ? $membership->plan->price : '0.00',
            'proof'         => $path,
            'status'        => PaymentStatus::Pending,
        ]);
    }

    /**
     * Approve a payment → activate its linked membership.
     */
    public function approve(Payment $payment, User $reviewer): void
    {
        $payment->update([
            'status'      => PaymentStatus::Approved,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
        ]);

        if ($payment->membership !== null) {
            $this->membershipService->activate($payment->membership);
        }
    }

    /**
     * Reject a payment → expire its linked membership.
     */
    public function reject(Payment $payment, User $reviewer, ?string $notes = null): void
    {
        $payment->update([
            'status'      => PaymentStatus::Rejected,
            'notes'       => $notes,
            'reviewed_by' => $reviewer->id,
            'reviewed_at' => now(),
        ]);

        if ($payment->membership !== null) {
            $this->membershipService->expire($payment->membership);
        }
    }

    // -------------------------------------------------------------------------
    // Internals
    // -------------------------------------------------------------------------

    private function storeProof(User $user, UploadedFile $proof): string
    {
        $folder   = 'private/payments/' . now()->format('Y/m') . '/' . $user->id;
        $filename = now()->format('His') . '_' . uniqid() . '.' . $proof->getClientOriginalExtension();

        Storage::disk('local')->putFileAs($folder, $proof, $filename);

        return $folder . '/' . $filename;
    }
}
