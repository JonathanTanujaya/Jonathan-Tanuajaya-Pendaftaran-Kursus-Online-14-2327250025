<?php

use App\Enums\VerificationStatus;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('approved student sees only own enrollments on enrollments index', function () {
    $student = User::factory()->student()->approved()->create();
    $otherStudent = User::factory()->student()->approved()->create();
    $ownCourse = Course::factory()->create(['name' => 'Kelas Milik Sendiri']);
    $otherCourse = Course::factory()->create(['name' => 'Kelas Milik Orang Lain']);

    Enrollment::factory()->create(['user_id' => $student->id, 'course_id' => $ownCourse->id]);
    Enrollment::factory()->create(['user_id' => $otherStudent->id, 'course_id' => $otherCourse->id]);

    $this->actingAs($student)
        ->get(route('student.enrollments.index'))
        ->assertOk()
        ->assertSee($ownCourse->name)
        ->assertDontSee($otherCourse->name);
});

test('admin approval consumes one seat and rejection keeps quota unchanged', function () {
    $admin = User::factory()->admin()->create();
    $course = Course::factory()->create(['quota' => 2]);
    $pendingApprove = Enrollment::factory()->create(['course_id' => $course->id]);
    $pendingReject = Enrollment::factory()->create(['course_id' => $course->id]);

    $this->actingAs($admin)
        ->patch(route('admin.enrollments.approve', $pendingApprove))
        ->assertRedirect()
        ->assertSessionHas('success');

    expect($pendingApprove->fresh()->status)->toBe(VerificationStatus::APPROVED)
        ->and($pendingApprove->fresh()->verified_by)->toBe($admin->id)
        ->and($course->remainingQuota())->toBe(1);

    $this->actingAs($admin)
        ->patch(route('admin.enrollments.reject', $pendingReject), [
            'rejection_reason' => 'Jadwal peserta bentrok dengan kelas lain.',
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    expect($pendingReject->fresh()->status)->toBe(VerificationStatus::REJECTED)
        ->and($pendingReject->fresh()->rejection_reason)->toBe('Jadwal peserta bentrok dengan kelas lain.')
        ->and($course->remainingQuota())->toBe(1);
});

test('admin cannot approve enrollment when quota is full or verify non-pending enrollment', function () {
    $admin = User::factory()->admin()->create();
    $course = Course::factory()->create(['quota' => 1]);
    $first = Enrollment::factory()->create(['course_id' => $course->id]);
    $second = Enrollment::factory()->create(['course_id' => $course->id]);

    $this->actingAs($admin)
        ->patch(route('admin.enrollments.approve', $first))
        ->assertRedirect()
        ->assertSessionHas('success');

    $this->actingAs($admin)
        ->patch(route('admin.enrollments.approve', $second))
        ->assertRedirect()
        ->assertSessionHas('error');

    expect($first->fresh()->status)->toBe(VerificationStatus::APPROVED)
        ->and($second->fresh()->status)->toBe(VerificationStatus::PENDING)
        ->and($course->remainingQuota())->toBe(0);

    // Re-verifying already approved enrollment must fail.
    $this->actingAs($admin)
        ->patch(route('admin.enrollments.reject', $first), [
            'rejection_reason' => 'Tidak boleh ditolak ulang.',
        ])
        ->assertRedirect()
        ->assertSessionHas('error');
});

test('admin reject enrollment fails validation without valid reason', function () {
    $admin = User::factory()->admin()->create();
    $enrollment = Enrollment::factory()->create();

    $this->actingAs($admin)
        ->from(route('admin.enrollments.index'))
        ->patch(route('admin.enrollments.reject', $enrollment), [
            'rejection_reason' => 'no',
        ])
        ->assertRedirect(route('admin.enrollments.index'))
        ->assertSessionHasErrors(['rejection_reason']);

    expect($enrollment->fresh()->status)->toBe(VerificationStatus::PENDING);
});
