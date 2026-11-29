<?php

use App\Models\Announcement;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('alert component renders flash messages and validation errors for SweetAlert2', function () {
    $this->withSession([
        'success' => 'Data tersimpan.',
        'warning' => 'Perhatian akun.',
    ])->get(route('login'))
        ->assertOk()
        ->assertSee('Data tersimpan.')
        ->assertSee('Perhatian akun.')
        ->assertSee('window.Swal.fire', false);
});

test('admin reject and delete views include SweetAlert2 confirmation attributes', function () {
    $admin = User::factory()->admin()->create();
    $announcement = Announcement::factory()->create(['admin_id' => $admin->id]);
    $payment = Payment::factory()->create();

    $this->actingAs($admin)
        ->get(route('admin.accounts.index'))
        ->assertOk()
        ->assertSee('data-confirm="Apakah Anda yakin ingin menolak akun peserta ini?"', false);

    $this->actingAs($admin)
        ->get(route('admin.enrollments.index'))
        ->assertOk()
        ->assertSee('data-confirm="Apakah Anda yakin ingin menolak pendaftaran kelas ini?"', false);

    $this->actingAs($admin)
        ->get(route('admin.payments.show', $payment))
        ->assertOk()
        ->assertSee('data-confirm="Apakah Anda yakin ingin menolak pembayaran ini?"', false);

    $this->actingAs($admin)
        ->get(route('admin.announcements.index'))
        ->assertOk()
        ->assertSee('data-confirm="Pengumuman ini akan dihapus permanen beserta lampiran gambarnya."', false);
});

test('error views render Indonesian messages cleanly', function () {
    $error419 = view('errors.419')->render();
    $error500 = view('errors.500')->render();

    expect($error419)->toContain('Sesi berakhir, silakan coba lagi.')
        ->and($error500)->toContain('Terjadi kesalahan pada sistem.');
});
