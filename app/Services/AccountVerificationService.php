<?php

namespace App\Services;

use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class AccountVerificationService
{
    public function approve(User $student, User $admin): User
    {
        return DB::transaction(function () use ($student, $admin): User {
            $lockedStudent = User::whereKey($student->id)->lockForUpdate()->firstOrFail();

            $this->guardVerifiable($lockedStudent, $admin);

            $lockedStudent->update([
                'account_status' => VerificationStatus::APPROVED,
                'rejection_reason' => null,
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);

            return $lockedStudent->refresh();
        });
    }

    public function reject(User $student, User $admin, string $reason): User
    {
        return DB::transaction(function () use ($student, $admin, $reason): User {
            $lockedStudent = User::whereKey($student->id)->lockForUpdate()->firstOrFail();

            $this->guardVerifiable($lockedStudent, $admin);

            $lockedStudent->update([
                'account_status' => VerificationStatus::REJECTED,
                'rejection_reason' => trim($reason),
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);

            return $lockedStudent->refresh();
        });
    }

    public function reapply(User $student): User
    {
        return DB::transaction(function () use ($student): User {
            $lockedStudent = User::whereKey($student->id)->lockForUpdate()->firstOrFail();

            if ($lockedStudent->role !== UserRole::STUDENT) {
                throw new DomainException('Hanya akun Student yang dapat mengajukan verifikasi ulang.');
            }

            if ($lockedStudent->account_status !== VerificationStatus::REJECTED) {
                throw new DomainException('Hanya akun berstatus ditolak yang dapat diajukan ulang.');
            }

            $lockedStudent->update([
                'account_status' => VerificationStatus::PENDING,
                'rejection_reason' => null,
                'verified_by' => null,
                'verified_at' => null,
            ]);

            return $lockedStudent->refresh();
        });
    }

    private function guardVerifiable(User $student, User $admin): void
    {
        if ($student->id === $admin->id || $student->role !== UserRole::STUDENT) {
            throw new DomainException('Hanya akun Student lain yang dapat diverifikasi.');
        }

        if ($student->account_status !== VerificationStatus::PENDING) {
            throw new DomainException('Hanya akun berstatus menunggu verifikasi yang dapat diproses.');
        }
    }
}
