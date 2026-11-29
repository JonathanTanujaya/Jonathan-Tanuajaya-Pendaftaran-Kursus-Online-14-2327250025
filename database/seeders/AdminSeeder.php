<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@kelasin.test'],
            [
                'name' => 'Administrator Kelasin',
                'phone' => '081200000001',
                'password' => Hash::make('password'),
                'role' => UserRole::ADMIN,
                'account_status' => VerificationStatus::APPROVED,
                'rejection_reason' => null,
                'verified_at' => now(),
            ],
        );
    }
}
