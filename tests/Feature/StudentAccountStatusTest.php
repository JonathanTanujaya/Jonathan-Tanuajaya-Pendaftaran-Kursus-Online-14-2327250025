<?php

use App\Enums\VerificationStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('pending student sees Menunggu Verifikasi on account status and dashboard', function () {
    $student = User::factory()->student()->pending()->create();

    $this->actingAs($student)
        ->get(route('student.account-status'))
        ->assertOk()
        ->assertSee('Menunggu Verifikasi');

    $this->actingAs($student)
        ->get(route('student.dashboard'))
        ->assertOk()
        ->assertSee('Menunggu Verifikasi');
});

test('rejected student sees rejection reason on account status page', function () {
    $admin = User::factory()->admin()->create();
    $student = User::factory()->student()->rejected('Nomor telepon tidak dapat dihubungi.')->create([
        'verified_by' => $admin->id,
    ]);

    $this->actingAs($student)
        ->get(route('student.account-status'))
        ->assertOk()
        ->assertSee('Ditolak')
        ->assertSee('Nomor telepon tidak dapat dihubungi.')
        ->assertSee('Ajukan Ulang Verifikasi Akun');
});

test('rejected student can reapply and reset verification metadata on the same record', function () {
    $admin = User::factory()->admin()->create();
    $student = User::factory()->student()->rejected('Data belum sesuai.')->create([
        'verified_by' => $admin->id,
        'verified_at' => now(),
    ]);

    $response = $this->actingAs($student)
        ->post(route('student.account-status.reapply'));

    $response->assertRedirect(route('student.account-status'))
        ->assertSessionHas('success');

    $student->refresh();

    expect($student->account_status)->toBe(VerificationStatus::PENDING)
        ->and($student->rejection_reason)->toBeNull()
        ->and($student->verified_by)->toBeNull()
        ->and($student->verified_at)->toBeNull();
});

test('pending or approved student cannot reapply account status', function () {
    $pendingStudent = User::factory()->student()->pending()->create();
    $approvedStudent = User::factory()->student()->approved()->create();

    $this->actingAs($pendingStudent)
        ->post(route('student.account-status.reapply'))
        ->assertRedirect(route('student.account-status'))
        ->assertSessionHas('error');

    $this->actingAs($approvedStudent)
        ->post(route('student.account-status.reapply'))
        ->assertRedirect(route('student.account-status'))
        ->assertSessionHas('error');

    expect($pendingStudent->fresh()->account_status)->toBe(VerificationStatus::PENDING)
        ->and($approvedStudent->fresh()->account_status)->toBe(VerificationStatus::APPROVED);
});
