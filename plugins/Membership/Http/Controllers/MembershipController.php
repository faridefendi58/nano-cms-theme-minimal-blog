<?php

namespace Plugins\Membership\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Plugins\Membership\Enums\SubscriptionStatus;
use Plugins\Membership\Http\Requests\SubmitPaymentProofRequest;
use Plugins\Membership\Models\Membership;
use Plugins\Membership\Models\Plan;
use Plugins\Membership\Services\MembershipService;
use Plugins\Membership\Services\PaymentService;

class MembershipController extends Controller
{
    public function __construct(
        private readonly PaymentService    $paymentService,
        private readonly MembershipService $membershipService,
    ) {
    }

    /**
     * Show the user's current membership status and payment history.
     */
    public function show(Request $request): View
    {
        /** @var User $user */
        $user       = $request->user();
        $membership = $user->memberships()->with('plan')->latest()->first();
        $payments   = $user->payments()->latest()->get();

        return view('membership::show', compact('membership', 'payments'));
    }

    /**
     * Redirect old upload route to the plans page.
     */
    public function create(): RedirectResponse
    {
        return redirect()->route('membership.plans');
    }

    /**
     * Redirect old proof-submission route to the plans page.
     */
    public function store(): RedirectResponse
    {
        return redirect()->route('membership.plans');
    }

    // -------------------------------------------------------------------------
    // Plan-based flow
    // -------------------------------------------------------------------------

    /**
     * List all active membership plans for the user to choose from.
     */
    public function plans(): View
    {
        $plans = Plan::active()->orderBy('sort_order')->orderBy('id')->get();

        return view('membership::plans', compact('plans'));
    }

    /**
     * Show order confirmation page for a specific plan.
     */
    public function order(Request $request, Plan $plan): View|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (!$plan->is_active) {
            return redirect()->route('membership.plans')
                ->with('error', 'This plan is no longer available.');
        }

        if ($user->hasActiveMembership()) {
            return redirect()->route('membership.show')
                ->with('info', 'Your membership is already active.');
        }

        return view('membership::order', compact('plan'));
    }

    /**
     * Confirm the order: create a pending membership and redirect to the invoice.
     */
    public function placeOrder(Request $request, Plan $plan): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        if (!$plan->is_active) {
            return redirect()->route('membership.plans')
                ->with('error', 'This plan is no longer available.');
        }

        if ($user->hasActiveMembership()) {
            return redirect()->route('membership.show')
                ->with('info', 'Your membership is already active.');
        }

        // Redirect to existing pending order to prevent duplicates.
        $existing = $user->memberships()
            ->where('status', SubscriptionStatus::Pending)
            ->latest()
            ->first();

        if ($existing !== null) {
            return redirect()->route('membership.invoice', $existing)
                ->with('info', 'You already have a pending order. Please complete your payment.');
        }

        $membership = $this->membershipService->createPending($user, $plan);

        return redirect()->route('membership.invoice', $membership)
            ->with('success', 'Order confirmed! Upload your payment proof to activate your membership.');
    }

    /**
     * Show the invoice and payment proof upload form.
     */
    public function invoice(Request $request, Membership $membership): View|RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        abort_unless($membership->user_id === $user->id, 403);

        if ($membership->isActive()) {
            return redirect()->route('membership.show')
                ->with('info', 'Your membership is already active.');
        }

        $membership->load('plan');
        $payment = $membership->payments()->latest()->first();

        return view('membership::invoice', compact('membership', 'payment'));
    }

    /**
     * Handle payment proof upload for an existing pending membership.
     */
    public function submitProof(SubmitPaymentProofRequest $request, Membership $membership): RedirectResponse
    {
        /** @var User $user */
        $user = $request->user();

        abort_unless($membership->user_id === $user->id, 403);

        /** @var \Illuminate\Http\UploadedFile $proof */
        $proof = $request->file('proof');

        try {
            $this->paymentService->submitForMembership($user, $membership, $proof);
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        return redirect()->route('membership.show')
            ->with('success', 'Payment proof submitted. Please wait for admin approval.');
    }
}
