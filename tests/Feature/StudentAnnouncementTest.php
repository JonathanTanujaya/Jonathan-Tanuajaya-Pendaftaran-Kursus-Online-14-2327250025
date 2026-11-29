<?php

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('pending, rejected, and approved students can view announcements', function () {
    $announcement = Announcement::factory()->create([
        'title' => 'Informasi Jadwal Pembukaan',
        'content' => 'Kelas dimulai awal bulan depan.',
    ]);

    $students = [
        User::factory()->student()->pending()->create(),
        User::factory()->student()->rejected()->create(),
        User::factory()->student()->approved()->create(),
    ];

    foreach ($students as $student) {
        $this->actingAs($student)
            ->get(route('student.announcements.index'))
            ->assertOk()
            ->assertSee($announcement->title)
            ->assertSee($announcement->content);
    }
});

test('guest and admin cannot access student announcements page', function () {
    $admin = User::factory()->admin()->create();

    $this->get(route('student.announcements.index'))
        ->assertRedirect(route('login'));

    $this->actingAs($admin)
        ->get(route('student.announcements.index'))
        ->assertForbidden();
});
