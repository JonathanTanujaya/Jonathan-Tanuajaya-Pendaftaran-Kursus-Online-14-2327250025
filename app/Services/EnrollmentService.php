<?php

namespace App\Services;

use App\Enums\CourseStatus;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use DomainException;
use Illuminate\Support\Facades\DB;

class EnrollmentService
{
    public function enroll(User $student, Course $course): Enrollment
    {
        if ($student->role !== UserRole::STUDENT || ! $student->isApproved()) {
            throw new DomainException('Hanya akun Student yang disetujui yang dapat mendaftar kelas.');
        }

        return DB::transaction(function () use ($student, $course): Enrollment {
            // Lock course row first to keep quota checks consistent with approval flow.
            $lockedCourse = Course::whereKey($course->id)->lockForUpdate()->firstOrFail();

            if ($lockedCourse->status !== CourseStatus::ACTIVE) {
                throw new DomainException('Kelas tidak aktif dan tidak dapat didaftari.');
            }

            $existing = Enrollment::where('user_id', $student->id)
                ->where('course_id', $lockedCourse->id)
                ->lockForUpdate()
                ->first();

            if ($existing) {
                throw new DomainException('Anda sudah memiliki pendaftaran untuk kelas ini.');
            }

            $this->ensureQuotaAvailable($lockedCourse);

            return Enrollment::create([
                'user_id' => $student->id,
                'course_id' => $lockedCourse->id,
                'status' => VerificationStatus::PENDING,
            ]);
        });
    }

    public function reapply(User $student, Enrollment $enrollment): Enrollment
    {
        if ($student->role !== UserRole::STUDENT || ! $student->isApproved()) {
            throw new DomainException('Hanya akun Student yang disetujui yang dapat mengajukan ulang kelas.');
        }

        return DB::transaction(function () use ($student, $enrollment): Enrollment {
            $lockedCourse = Course::whereKey($enrollment->course_id)->lockForUpdate()->firstOrFail();
            $lockedEnrollment = Enrollment::whereKey($enrollment->id)->lockForUpdate()->firstOrFail();

            if ($lockedEnrollment->user_id !== $student->id) {
                throw new DomainException('Anda tidak berhak mengajukan ulang pendaftaran ini.');
            }

            if ($lockedEnrollment->status !== VerificationStatus::REJECTED) {
                throw new DomainException('Hanya pendaftaran yang ditolak yang dapat diajukan ulang.');
            }

            if ($lockedCourse->status !== CourseStatus::ACTIVE) {
                throw new DomainException('Kelas tidak aktif dan tidak dapat diajukan ulang.');
            }

            $this->ensureQuotaAvailable($lockedCourse);

            $lockedEnrollment->update([
                'status' => VerificationStatus::PENDING,
                'rejection_reason' => null,
                'verified_by' => null,
                'verified_at' => null,
            ]);

            return $lockedEnrollment->refresh();
        });
    }

    public function approve(Enrollment $enrollment, User $admin): Enrollment
    {
        return DB::transaction(function () use ($enrollment, $admin): Enrollment {
            $lockedCourse = Course::whereKey($enrollment->course_id)->lockForUpdate()->firstOrFail();
            $lockedEnrollment = Enrollment::whereKey($enrollment->id)->lockForUpdate()->firstOrFail();

            if ($lockedEnrollment->status !== VerificationStatus::PENDING) {
                throw new DomainException('Hanya pendaftaran berstatus menunggu verifikasi yang dapat diproses.');
            }

            if ($lockedCourse->status !== CourseStatus::ACTIVE) {
                throw new DomainException('Kelas tidak aktif sehingga pendaftaran tidak dapat disetujui.');
            }

            $this->ensureQuotaAvailable($lockedCourse);

            $lockedEnrollment->update([
                'status' => VerificationStatus::APPROVED,
                'rejection_reason' => null,
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);

            return $lockedEnrollment->refresh();
        });
    }

    public function reject(Enrollment $enrollment, User $admin, string $reason): Enrollment
    {
        return DB::transaction(function () use ($enrollment, $admin, $reason): Enrollment {
            Course::whereKey($enrollment->course_id)->lockForUpdate()->firstOrFail();
            $lockedEnrollment = Enrollment::whereKey($enrollment->id)->lockForUpdate()->firstOrFail();

            if ($lockedEnrollment->status !== VerificationStatus::PENDING) {
                throw new DomainException('Hanya pendaftaran berstatus menunggu verifikasi yang dapat diproses.');
            }

            $lockedEnrollment->update([
                'status' => VerificationStatus::REJECTED,
                'rejection_reason' => trim($reason),
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);

            return $lockedEnrollment->refresh();
        });
    }

    private function ensureQuotaAvailable(Course $lockedCourse): void
    {
        $approvedCount = Enrollment::where('course_id', $lockedCourse->id)
            ->where('status', VerificationStatus::APPROVED)
            ->count();

        if ($approvedCount >= $lockedCourse->quota) {
            throw new DomainException('Kuota kelas sudah penuh.');
        }
    }
}
