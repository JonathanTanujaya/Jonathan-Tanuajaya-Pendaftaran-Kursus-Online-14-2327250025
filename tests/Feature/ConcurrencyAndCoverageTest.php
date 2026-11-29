<?php

use App\Enums\VerificationStatus;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\User;
use App\Services\EnrollmentService;
use App\Services\PaymentService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('at most one enrollment approval succeeds for one remaining seat and quota never goes negative', function () {
    $admin = User::factory()->admin()->create();
    $course = Course::factory()->create(['quota' => 1]);
    $first = Enrollment::factory()->create(['course_id' => $course->id]);
    $second = Enrollment::factory()->create(['course_id' => $course->id]);

    $service = app(EnrollmentService::class);
    $approved = $service->approve($first, $admin);

    expect($approved->status)->toBe(VerificationStatus::APPROVED);

    expect(fn () => $service->approve($second, $admin))
        ->toThrow(DomainException::class, 'Kuota kelas sudah penuh.');

    expect(Enrollment::where('course_id', $course->id)->where('status', VerificationStatus::APPROVED)->count())->toBe(1)
        ->and($course->remainingQuota())->toBe(0);
});

test('at most one pending payment is created for one enrollment and failed duplicate cleans up proof file', function () {
    Storage::fake('local');

    $student = User::factory()->student()->approved()->create();
    $course = Course::factory()->create(['price' => 400000]);
    $enrollment = Enrollment::factory()->approved()->create([
        'user_id' => $student->id,
        'course_id' => $course->id,
    ]);

    $service = app(PaymentService::class);
    $payload = [
        'bank_name' => 'BCA',
        'account_holder' => 'Budi',
        'amount' => '400000',
        'paid_at' => now()->toDateString(),
    ];

    $payment = $service->submit($student, $enrollment, $payload, UploadedFile::fake()->image('proof1.jpg'));

    expect(Storage::disk('local')->exists($payment->proof_path))->toBeTrue();

    expect(fn () => $service->submit($student, $enrollment, $payload, UploadedFile::fake()->image('proof2.jpg')))
        ->toThrow(DomainException::class);

    expect(Payment::where('enrollment_id', $enrollment->id)->count())->toBe(1)
        ->and(Storage::disk('local')->allFiles('payments'))->toHaveCount(1);
});

test('end to end rejected payment resubmission and approval preserves history and quota', function () {
    Storage::fake('local');

    $admin = User::factory()->admin()->create();
    $student = User::factory()->student()->approved()->create();
    $course = Course::factory()->create(['quota' => 2, 'price' => 500000]);
    $enrollment = Enrollment::factory()->approved()->create([
        'user_id' => $student->id,
        'course_id' => $course->id,
    ]);

    // First upload
    $this->actingAs($student)->post(route('student.payments.store', $enrollment), [
        'bank_name' => 'BRI',
        'account_holder' => 'Budi',
        'amount' => '500000',
        'paid_at' => now()->toDateString(),
        'proof' => UploadedFile::fake()->image('first.jpg'),
    ])->assertRedirect(route('student.payments.create', $enrollment));

    $firstPayment = Payment::first();

    // Admin rejects first payment
    $this->actingAs($admin)->patch(route('admin.payments.reject', $firstPayment), [
        'rejection_reason' => 'Foto buram tidak terbaca.',
    ])->assertRedirect();

    expect($course->remainingQuota())->toBe(1);

    // Student uploads replacement proof
    $this->actingAs($student)->post(route('student.payments.store', $enrollment), [
        'bank_name' => 'BRI',
        'account_holder' => 'Budi',
        'amount' => '500000',
        'paid_at' => now()->toDateString(),
        'proof' => UploadedFile::fake()->image('second.jpg'),
    ])->assertRedirect(route('student.payments.create', $enrollment));

    $secondPayment = Payment::latest('id')->first();

    // Admin approves second payment
    $this->actingAs($admin)->patch(route('admin.payments.approve', $secondPayment))
        ->assertRedirect()
        ->assertSessionHas('success');

    expect(Payment::where('enrollment_id', $enrollment->id)->count())->toBe(2)
        ->and($firstPayment->fresh()->status)->toBe(VerificationStatus::REJECTED)
        ->and($secondPayment->fresh()->status)->toBe(VerificationStatus::APPROVED)
        ->and($course->remainingQuota())->toBe(1);
});

test('admin cannot access student courses and missing course returns 404', function () {
    $admin = User::factory()->admin()->create();
    $student = User::factory()->student()->approved()->create();

    $this->actingAs($admin)
        ->get(route('student.courses.index'))
        ->assertForbidden();

    $this->actingAs($student)
        ->get('/student/courses/999999')
        ->assertNotFound();
});
