<?php

use App\Enums\VerificationStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('admin can view dashboard and student account verification list', function () {
    $admin = User::factory()->admin()->create();
    $student = User::factory()->student()->pending()->create(['name' => 'Calon Peserta Satu']);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Akun Menunggu Verifikasi');

    $this->actingAs($admin)
        ->get(route('admin.accounts.index'))
        ->assertOk()
        ->assertSee($student->name);
});

test('admin can approve pending student account', function () {
    $admin = User::factory()->admin()->create();
    $student = User::factory()->student()->pending()->create();

    $response = $this->actingAs($admin)
        ->patch(route('admin.accounts.approve', $student));

    $response->assertRedirect()
        ->assertSessionHas('success');

    $student->refresh();

    expect($student->account_status)->toBe(VerificationStatus::APPROVED)
        ->and($student->verified_by)->toBe($admin->id)
        ->and($student->verified_at)->not->toBeNull()
        ->and($student->rejection_reason)->toBeNull();
});

test('admin can reject pending student account with reason', function () {
    $admin = User::factory()->admin()->create();
    $student = User::factory()->student()->pending()->create();

    $response = $this->actingAs($admin)
        ->patch(route('admin.accounts.reject', $student), [
            'rejection_reason' => 'Data identitas tidak lengkap.',
        ]);

    $response->assertRedirect()
        ->assertSessionHas('success');

    $student->refresh();

    expect($student->account_status)->toBe(VerificationStatus::REJECTED)
        ->and($student->rejection_reason)->toBe('Data identitas tidak lengkap.')
        ->and($student->verified_by)->toBe($admin->id)
        ->and($student->verified_at)->not->toBeNull();
});

test('admin reject fails validation without valid rejection reason', function () {
    $admin = User::factory()->admin()->create();
    $student = User::factory()->student()->pending()->create();

    $this->actingAs($admin)
        ->from(route('admin.accounts.index'))
        ->patch(route('admin.accounts.reject', $student), [
            'rejection_reason' => 'abc',
        ])
        ->assertRedirect(route('admin.accounts.index'))
        ->assertSessionHasErrors(['rejection_reason']);

    expect($student->fresh()->account_status)->toBe(VerificationStatus::PENDING);
});

test('admin cannot verify non-pending account or own account', function () {
    $admin = User::factory()->admin()->create();
    $approvedStudent = User::factory()->student()->approved()->create();

    $this->actingAs($admin)
        ->patch(route('admin.accounts.approve', $approvedStudent))
        ->assertRedirect()
        ->assertSessionHas('error');

    $this->actingAs($admin)
        ->patch(route('admin.accounts.reject', $admin), [
            'rejection_reason' => 'Alasan tidak boleh berlaku untuk admin.',
        ])
        ->assertRedirect()
        ->assertSessionHas('error');
});
