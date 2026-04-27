<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitPaymentProofRequest;
use App\Services\PaymentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MembershipController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    /**
     * Show the user's current membership status and payment history.
     */
    public function show(Request $request): View
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        $membership = $user->membership;
        $payments   = $user->payments()->latest()->get();

        return view('membership.show', compact('membership', 'payments'));
    }

    /**
     * Show the payment proof upload form.
     */
    public function create(Request $request): View|RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        if ($user->hasActiveMembership()) {
            return redirect()->route('membership.show')
                ->with('info', 'Your membership is already active.');
        }

        return view('membership.upload');
    }

    /**
     * Handle the proof submission.
     */
    public function store(SubmitPaymentProofRequest $request): RedirectResponse
    {
        /** @var \App\Models\User $user */
        $user = $request->user();

        try {
            $this->paymentService->submit(
                $user,
                $request->file('proof'),
                (float) $request->validated('amount'),
            );
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }

        return redirect()->route('membership.show')
            ->with('success', 'Payment proof submitted. Please wait for admin approval.');
    }
}
