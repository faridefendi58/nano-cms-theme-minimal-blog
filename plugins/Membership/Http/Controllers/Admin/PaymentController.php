<?php

namespace Plugins\Membership\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Plugins\Membership\Http\Requests\Admin\RejectPaymentRequest;
use Plugins\Membership\Models\Payment;
use Plugins\Membership\Services\PaymentService;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $paymentService)
    {
    }

    /**
     * List all payments, filterable by status.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');

        $payments = Payment::query()
            ->with(['user:id,name,email', 'reviewer:id,name'])
            ->when(
                in_array($status, ['pending', 'approved', 'rejected'], true),
                fn ($q) => $q->where('status', $status),
            )
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('membership::admin.payments.index', compact('payments', 'status'));
    }

    /**
     * Show a single payment with proof and action buttons.
     */
    public function show(Payment $payment): View
    {
        $payment->load(['user', 'membership', 'reviewer']);

        return view('membership::admin.payments.show', compact('payment'));
    }

    /**
     * Stream the proof image/file to the admin browser inline.
     */
    public function proof(Payment $payment): Response
    {
        $path = $payment->proof;

        abort_unless(Storage::disk('local')->exists($path), 404);

        $content  = Storage::disk('local')->get($path);
        $mimeType = Storage::disk('local')->mimeType($path) ?: 'application/octet-stream';

        return response((string) $content, 200, [
            'Content-Type'        => $mimeType,
            'Content-Disposition' => 'inline; filename="' . basename($path) . '"',
        ]);
    }

    /**
     * Approve a payment.
     */
    public function approve(Request $request, Payment $payment): RedirectResponse
    {
        abort_unless($payment->isPending(), 422, 'Payment is not pending.');

        /** @var User $admin */
        $admin = $request->user();

        $this->paymentService->approve($payment, $admin);

        return redirect()->route('admin.payments.index')
            ->with('success', "Payment #{$payment->id} approved. Membership activated.");
    }

    /**
     * Reject a payment with optional admin notes.
     */
    public function reject(RejectPaymentRequest $request, Payment $payment): RedirectResponse
    {
        abort_unless($payment->isPending(), 422, 'Payment is not pending.');

        /** @var User $admin */
        $admin = $request->user();

        $this->paymentService->reject($payment, $admin, $request->validated('notes'));

        return redirect()->route('admin.payments.index')
            ->with('success', "Payment #{$payment->id} rejected.");
    }
}
