<?php

namespace Database\Factories;

use App\Enums\VerificationStatus;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Enrollment>
 */
class EnrollmentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->student()->approved(),
            'course_id' => Course::factory(),
            'status' => VerificationStatus::PENDING,
            'rejection_reason' => null,
            'verified_by' => null,
            'verified_at' => null,
        ];
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'status' => VerificationStatus::APPROVED,
            'rejection_reason' => null,
            'verified_at' => now(),
        ]);
    }

    public function rejected(?string $reason = null): static
    {
        return $this->state(fn () => [
            'status' => VerificationStatus::REJECTED,
            'rejection_reason' => $reason ?? 'Kuota kelas pada periode ini belum mencukupi.',
            'verified_at' => now(),
        ]);
    }
}
