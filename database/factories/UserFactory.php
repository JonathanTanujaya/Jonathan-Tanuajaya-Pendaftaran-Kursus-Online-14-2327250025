<?php

namespace Database\Factories;

use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends Factory<User>
 */
class UserFactory extends Factory
{
    protected static ?string $password;

    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'phone' => fake()->numerify('08##########'),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => UserRole::STUDENT,
            'account_status' => VerificationStatus::PENDING,
            'rejection_reason' => null,
            'verified_by' => null,
            'verified_at' => null,
            'remember_token' => Str::random(10),
        ];
    }

    public function admin(): static
    {
        return $this->state(fn () => [
            'role' => UserRole::ADMIN,
            'account_status' => VerificationStatus::APPROVED,
            'verified_at' => now(),
        ]);
    }

    public function student(): static
    {
        return $this->state(fn () => [
            'role' => UserRole::STUDENT,
        ]);
    }

    public function approved(): static
    {
        return $this->state(fn () => [
            'account_status' => VerificationStatus::APPROVED,
            'rejection_reason' => null,
            'verified_at' => now(),
        ]);
    }

    public function rejected(?string $reason = null): static
    {
        return $this->state(fn () => [
            'account_status' => VerificationStatus::REJECTED,
            'rejection_reason' => $reason ?? 'Data pendaftaran belum lengkap.',
            'verified_at' => now(),
        ]);
    }

    public function pending(): static
    {
        return $this->state(fn () => [
            'account_status' => VerificationStatus::PENDING,
            'rejection_reason' => null,
            'verified_by' => null,
            'verified_at' => null,
        ]);
    }
}
