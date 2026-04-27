<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class PaymentService
{
    public function __construct(private readonly MembershipService $membershipService)
    {
    }

    /**
     * Store the uploaded proof, create a pending membership, and record the payment.
     *
     * @throws ValidationException
     */
    public function submit(User $user, UploadedFile $proof, float $amount): Payment
    {
        // Guard: block double-submission if a pending payment already exists.
        $hasPending = $user->payments()->where('status', PaymentStatus::Pending)->exists();

        if ($hasPending) {
            throw ValidationException::withMessages([
                'proof' => 'You already have a payment awaiting review.',
            ]);
        }

        // Guard: block submission if membership is already active.
        if ($user->hasActiveMembership()) {
            throw ValidationException::withMessages([
                'proof' => 'Your membership is already active.',
            ]);
        }

        $path = $this->storeProof($user, $proof);

        $membership = $this->membershipService->createPending($user);

        return Payment::create([
            'user_id'       => $user->id,
            'membership_id' => $membership->id,
            'amount'        => $amount,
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
