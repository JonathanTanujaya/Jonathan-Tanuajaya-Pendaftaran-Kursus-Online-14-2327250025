<?php

namespace Database\Factories;

use App\Enums\VerificationStatus;
use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'enrollment_id' => Enrollment::factory()->approved(),
            'amount' => 500000,
            'bank_name' => fake()->randomElement(['BCA', 'BRI', 'BNI', 'Mandiri']),
            'account_holder' => fake()->name(),
            'proof_path' => 'payments/sample-proof.jpg',
            'paid_at' => now()->toDateString(),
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
            'rejection_reason' => $reason ?? 'Bukti transfer tidak terbaca dengan jelas.',
            'verified_at' => now(),
        ]);
    }
}
