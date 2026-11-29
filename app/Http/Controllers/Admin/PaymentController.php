<?php

namespace App\Http\Controllers\Admin;

use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\RejectRequest;
use App\Models\Payment;
use App\Services\FileUploadService;
use App\Services\PaymentService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = VerificationStatus::tryFrom((string) $request->query('status'));

        $payments = Payment::with(['enrollment.user', 'enrollment.course'])
            ->when($statusFilter, fn ($query) => $query->where('status', $statusFilter))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.payments.index', [
            'payments' => $payments,
            'statusFilter' => $statusFilter?->value,
        ]);
    }

    public function show(Payment $payment): View
    {
        $payment->load(['enrollment.user', 'enrollment.course']);
        $isPdf = str_ends_with(strtolower($payment->proof_path), '.pdf');

        return view('admin.payments.show', compact('payment', 'isPdf'));
    }

    public function proof(Payment $payment, FileUploadService $fileUploadService): StreamedResponse
    {
        $payment->loadMissing('enrollment');
        Gate::authorize('viewProof', $payment);

        return $fileUploadService->streamPrivateProof($payment->proof_path);
    }

    public function approve(Request $request, Payment $payment, PaymentService $paymentService): RedirectResponse
    {
        try {
            $paymentService->approve($payment, $request->user());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pembayaran berhasil disetujui.');
    }

    public function reject(RejectRequest $request, Payment $payment, PaymentService $paymentService): RedirectResponse
    {
        try {
            $paymentService->reject($payment, $request->user(), $request->validated('rejection_reason'));
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pembayaran berhasil ditolak.');
    }
}
