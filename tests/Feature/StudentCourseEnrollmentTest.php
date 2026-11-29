<?php

use App\Enums\VerificationStatus;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('pending and rejected students can view course list and detail', function () {
    $course = Course::factory()->create(['name' => 'Kursus PHP Dasar']);
    $pendingStudent = User::factory()->student()->pending()->create();
    $rejectedStudent = User::factory()->student()->rejected()->create();

    foreach ([$pendingStudent, $rejectedStudent] as $student) {
        $this->actingAs($student)
            ->get(route('student.courses.index'))
            ->assertOk()
            ->assertSee($course->name);

        $this->actingAs($student)
            ->get(route('student.courses.show', $course))
            ->assertOk()
            ->assertSee($course->name);
    }
});

test('unapproved student is redirected to account status with warning when attempting enroll or reapply', function () {
    $course = Course::factory()->create();
    $pendingStudent = User::factory()->student()->pending()->create();
    $rejectedStudent = User::factory()->student()->rejected()->create();
    $rejectedEnrollment = Enrollment::factory()->rejected()->create([
        'user_id' => $rejectedStudent->id,
        'course_id' => $course->id,
    ]);

    $this->actingAs($pendingStudent)
        ->post(route('student.enrollments.store', $course))
        ->assertRedirect(route('student.account-status'))
        ->assertSessionHas('warning');

    $this->actingAs($rejectedStudent)
        ->post(route('student.enrollments.reapply', $rejectedEnrollment))
        ->assertRedirect(route('student.account-status'))
        ->assertSessionHas('warning');

    expect(Enrollment::where('user_id', $pendingStudent->id)->count())->toBe(0)
        ->and($rejectedEnrollment->fresh()->status)->toBe(VerificationStatus::REJECTED);
});

test('approved student can enroll multiple active courses and pending enrollment does not consume quota', function () {
    $student = User::factory()->student()->approved()->create();
    $courseA = Course::factory()->create(['quota' => 5]);
    $courseB = Course::factory()->create(['quota' => 5]);

    $this->actingAs($student)
        ->post(route('student.enrollments.store', $courseA))
        ->assertRedirect(route('student.courses.show', $courseA))
        ->assertSessionHas('success');

    $this->actingAs($student)
        ->post(route('student.enrollments.store', $courseB))
        ->assertRedirect(route('student.courses.show', $courseB))
        ->assertSessionHas('success');

    expect(Enrollment::where('user_id', $student->id)->count())->toBe(2)
        ->and($courseA->remainingQuota())->toBe(5)
        ->and($courseB->remainingQuota())->toBe(5);
});

test('approved student cannot enroll duplicate pending or approved course', function () {
    $student = User::factory()->student()->approved()->create();
    $course = Course::factory()->create();
    Enrollment::factory()->create([
        'user_id' => $student->id,
        'course_id' => $course->id,
        'status' => VerificationStatus::PENDING,
    ]);

    $this->actingAs($student)
        ->post(route('student.enrollments.store', $course))
        ->assertRedirect()
        ->assertSessionHas('error');

    expect(Enrollment::where('user_id', $student->id)->where('course_id', $course->id)->count())->toBe(1);
});

test('approved student cannot enroll or reapply inactive or full course', function () {
    $student = User::factory()->student()->approved()->create();
    $inactiveCourse = Course::factory()->inactive()->create();
    $fullCourse = Course::factory()->create(['quota' => 1]);

    Enrollment::factory()->approved()->create(['course_id' => $fullCourse->id]);

    $this->actingAs($student)
        ->post(route('student.enrollments.store', $inactiveCourse))
        ->assertRedirect()
        ->assertSessionHas('error');

    $this->actingAs($student)
        ->post(route('student.enrollments.store', $fullCourse))
        ->assertRedirect()
        ->assertSessionHas('error');

    $rejectedEnrollment = Enrollment::factory()->rejected()->create([
        'user_id' => $student->id,
        'course_id' => $fullCourse->id,
    ]);

    $this->actingAs($student)
        ->post(route('student.enrollments.reapply', $rejectedEnrollment))
        ->assertRedirect()
        ->assertSessionHas('error');

    expect($rejectedEnrollment->fresh()->status)->toBe(VerificationStatus::REJECTED);
});

test('approved student can reapply own rejected enrollment and cannot reapply others or non-rejected enrollment', function () {
    $admin = User::factory()->admin()->create();
    $student = User::factory()->student()->approved()->create();
    $otherStudent = User::factory()->student()->approved()->create();
    $course = Course::factory()->create(['quota' => 5]);

    $rejectedEnrollment = Enrollment::factory()->rejected('Berkas belum sesuai')->create([
        'user_id' => $student->id,
        'course_id' => $course->id,
        'verified_by' => $admin->id,
    ]);

    $this->actingAs($otherStudent)
        ->post(route('student.enrollments.reapply', $rejectedEnrollment))
        ->assertForbidden();

    $this->actingAs($student)
        ->post(route('student.enrollments.reapply', $rejectedEnrollment))
        ->assertRedirect()
        ->assertSessionHas('success');

    $rejectedEnrollment->refresh();

    expect($rejectedEnrollment->status)->toBe(VerificationStatus::PENDING)
        ->and($rejectedEnrollment->rejection_reason)->toBeNull()
        ->and($rejectedEnrollment->verified_by)->toBeNull()
        ->and($rejectedEnrollment->verified_at)->toBeNull();

    $this->actingAs($student)
        ->post(route('student.enrollments.reapply', $rejectedEnrollment))
        ->assertRedirect()
        ->assertSessionHas('error');
});
