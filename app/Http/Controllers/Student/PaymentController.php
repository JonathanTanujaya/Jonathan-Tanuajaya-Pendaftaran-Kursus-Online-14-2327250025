<?php

namespace App\Http\Controllers\Student;

use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\PaymentRequest;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Services\FileUploadService;
use App\Services\PaymentService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentController extends Controller
{
    public function create(Enrollment $enrollment): View|RedirectResponse
    {
        Gate::authorize('view', $enrollment);

        if ($enrollment->status !== VerificationStatus::APPROVED) {
            return redirect()
                ->route('student.enrollments.index')
                ->with('warning', 'Konfirmasi pembayaran hanya tersedia setelah pendaftaran kelas disetujui Admin.');
        }

        $enrollment->load([
            'course',
            'payments' => fn ($query) => $query->latest(),
        ]);

        $hasActivePayment = $enrollment->payments->contains(
            fn (Payment $payment) => in_array($payment->status, [VerificationStatus::PENDING, VerificationStatus::APPROVED], true),
        );

        return view('student.payments.create', compact('enrollment', 'hasActivePayment'));
    }

    public function store(PaymentRequest $request, Enrollment $enrollment, PaymentService $paymentService): RedirectResponse
    {
        try {
            $paymentService->submit(
                $request->user(),
                $enrollment,
                $request->validated(),
                $request->file('proof'),
            );
        } catch (DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('student.payments.create', $enrollment)
            ->with('success', 'Konfirmasi pembayaran berhasil dikirim dan menunggu verifikasi Admin.');
    }

    public function proof(Payment $payment, FileUploadService $fileUploadService): StreamedResponse
    {
        $payment->loadMissing('enrollment');
        Gate::authorize('viewProof', $payment);

        return $fileUploadService->streamPrivateProof($payment->proof_path);
    }
}
