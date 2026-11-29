<?php

use App\Enums\CourseStatus;
use App\Enums\VerificationStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Blade;

uses(RefreshDatabase::class);

test('custom 403 and 404 error views render Indonesian messages', function () {
    $student = User::factory()->student()->approved()->create();

    $this->actingAs($student)
        ->get(route('admin.dashboard'))
        ->assertForbidden()
        ->assertSee('Anda tidak memiliki akses ke halaman ini.');

    $this->get('/halaman-tidak-ditemukan-xyz')
        ->assertNotFound()
        ->assertSee('Data tidak ditemukan.');
});

test('status badge component renders Indonesian labels for enum and string values', function () {
    $pending = Blade::render('<x-status-badge :status="$status" />', ['status' => VerificationStatus::PENDING]);
    $approved = Blade::render('<x-status-badge :status="$status" />', ['status' => VerificationStatus::APPROVED]);
    $rejected = Blade::render('<x-status-badge :status="$status" />', ['status' => VerificationStatus::REJECTED]);
    $active = Blade::render('<x-status-badge :status="$status" />', ['status' => CourseStatus::ACTIVE]);
    $inactive = Blade::render('<x-status-badge :status="$status" />', ['status' => CourseStatus::INACTIVE]);

    expect($pending)->toContain('Menunggu Verifikasi')
        ->and($approved)->toContain('Disetujui')
        ->and($rejected)->toContain('Ditolak')
        ->and($active)->toContain('Aktif')
        ->and($inactive)->toContain('Nonaktif');
});

test('app layout renders role-specific navigation for student and admin', function () {
    $student = User::factory()->student()->approved()->create();
    $admin = User::factory()->admin()->create();

    $this->actingAs($student);
    $studentLayout = view('layouts.app')->render();

    $this->actingAs($admin);
    $adminLayout = view('layouts.app')->render();

    expect($studentLayout)->toContain('Menu Peserta')->toContain('Status Akun')
        ->and($adminLayout)->toContain('Menu Admin')->toContain('Verifikasi Akun');
});
