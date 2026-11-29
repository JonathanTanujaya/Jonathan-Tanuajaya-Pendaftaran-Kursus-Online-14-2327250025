<?php

namespace App\Services;

use App\Enums\VerificationStatus;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\User;
use DomainException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Throwable;

class PaymentService
{
    public function __construct(
        private readonly FileUploadService $fileUploadService,
    ) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function submit(User $student, Enrollment $enrollment, array $data, UploadedFile $proofFile): Payment
    {
        $proofPath = null;

        try {
            return DB::transaction(function () use ($student, $enrollment, $data, $proofFile, &$proofPath): Payment {
                $lockedEnrollment = Enrollment::whereKey($enrollment->id)
                    ->with('course')
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedEnrollment->user_id !== $student->id) {
                    throw new DomainException('Anda tidak berhak mengonfirmasi pembayaran untuk pendaftaran ini.');
                }

                if ($lockedEnrollment->status !== VerificationStatus::APPROVED) {
                    throw new DomainException('Pembayaran hanya dapat dilakukan setelah pendaftaran kelas disetujui.');
                }

                $hasActivePayment = Payment::where('enrollment_id', $lockedEnrollment->id)
                    ->whereIn('status', [VerificationStatus::PENDING->value, VerificationStatus::APPROVED->value])
                    ->exists();

                if ($hasActivePayment) {
                    throw new DomainException('Sudah ada pembayaran yang sedang menunggu verifikasi atau sudah disetujui.');
                }

                if (bccomp((string) $data['amount'], (string) $lockedEnrollment->course->price, 2) !== 0) {
                    throw new DomainException('Nominal pembayaran harus sama persis dengan harga kelas.');
                }

                $proofPath = $this->fileUploadService->storePrivateProof($proofFile);

                return Payment::create([
                    'enrollment_id' => $lockedEnrollment->id,
                    'amount' => $lockedEnrollment->course->price,
                    'bank_name' => $data['bank_name'],
                    'account_holder' => $data['account_holder'],
                    'proof_path' => $proofPath,
                    'paid_at' => $data['paid_at'],
                    'status' => VerificationStatus::PENDING,
                ]);
            });
        } catch (Throwable $e) {
            // Remove newly uploaded proof file if database transaction fails.
            $this->fileUploadService->delete('local', $proofPath);
            throw $e;
        }
    }

    public function approve(Payment $payment, User $admin): Payment
    {
        return DB::transaction(function () use ($payment, $admin): Payment {
            $lockedEnrollment = Enrollment::whereKey($payment->enrollment_id)->lockForUpdate()->firstOrFail();
            $lockedPayment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($lockedPayment->status !== VerificationStatus::PENDING) {
                throw new DomainException('Hanya pembayaran berstatus menunggu verifikasi yang dapat diproses.');
            }

            if ($lockedEnrollment->status !== VerificationStatus::APPROVED) {
                throw new DomainException('Pendaftaran kelas harus disetujui sebelum pembayaran diverifikasi.');
            }

            $alreadyApproved = Payment::where('enrollment_id', $lockedEnrollment->id)
                ->where('status', VerificationStatus::APPROVED)
                ->whereKeyNot($lockedPayment->id)
                ->exists();

            if ($alreadyApproved) {
                throw new DomainException('Pendaftaran ini sudah memiliki pembayaran yang disetujui.');
            }

            $lockedPayment->update([
                'status' => VerificationStatus::APPROVED,
                'rejection_reason' => null,
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);

            return $lockedPayment->refresh();
        });
    }

    public function reject(Payment $payment, User $admin, string $reason): Payment
    {
        return DB::transaction(function () use ($payment, $admin, $reason): Payment {
            Enrollment::whereKey($payment->enrollment_id)->lockForUpdate()->firstOrFail();
            $lockedPayment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();

            if ($lockedPayment->status !== VerificationStatus::PENDING) {
                throw new DomainException('Hanya pembayaran berstatus menunggu verifikasi yang dapat diproses.');
            }

            $lockedPayment->update([
                'status' => VerificationStatus::REJECTED,
                'rejection_reason' => trim($reason),
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);

            return $lockedPayment->refresh();
        });
    }
}
