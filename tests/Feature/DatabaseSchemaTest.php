<?php

use App\Enums\CourseStatus;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\Announcement;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('database seeder creates admin, student, active courses, and announcements', function () {
    $this->seed(DatabaseSeeder::class);

    $admin = User::where('email', 'admin@kelasin.test')->first();
    $student = User::where('email', 'student@kelasin.test')->first();

    expect($admin)->not->toBeNull()
        ->and($admin->role)->toBe(UserRole::ADMIN)
        ->and($admin->account_status)->toBe(VerificationStatus::APPROVED)
        ->and($student)->not->toBeNull()
        ->and($student->role)->toBe(UserRole::STUDENT)
        ->and($student->account_status)->toBe(VerificationStatus::APPROVED)
        ->and(Course::active()->count())->toBe(5)
        ->and(Announcement::count())->toBe(2);
});

test('model relationships and course remaining quota calculation work properly', function () {
    $course = Course::factory()->create([
        'quota' => 3,
        'status' => CourseStatus::ACTIVE,
    ]);

    Enrollment::factory()->approved()->create(['course_id' => $course->id]);
    Enrollment::factory()->create(['course_id' => $course->id, 'status' => VerificationStatus::PENDING]);
    Enrollment::factory()->rejected()->create(['course_id' => $course->id]);

    expect($course->remainingQuota())->toBe(2);

    $approvedEnrollment = $course->approvedEnrollments()->first();
    $payment = Payment::factory()->create([
        'enrollment_id' => $approvedEnrollment->id,
        'amount' => $course->price,
    ]);

    expect($payment->enrollment->is($approvedEnrollment))->toBeTrue()
        ->and($approvedEnrollment->latestPayment->is($payment))->toBeTrue();
});
