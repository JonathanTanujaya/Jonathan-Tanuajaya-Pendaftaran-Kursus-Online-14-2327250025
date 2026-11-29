<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@kelasin.test')->first();

        User::updateOrCreate(
            ['email' => 'student@kelasin.test'],
            [
                'name' => 'Budi Santoso',
                'phone' => '081200000002',
                'password' => Hash::make('password'),
                'role' => UserRole::STUDENT,
                'account_status' => VerificationStatus::APPROVED,
                'rejection_reason' => null,
                'verified_by' => $admin?->id,
                'verified_at' => now(),
            ],
        );
    }
}
