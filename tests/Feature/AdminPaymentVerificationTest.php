<?php

use App\Enums\VerificationStatus;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('admin can view payment detail and private proof while student is forbidden', function () {
    Storage::fake('local');

    $admin = User::factory()->admin()->create();
    $student = User::factory()->student()->approved()->create();
    $proofPath = UploadedFile::fake()->image('bukti.jpg')->store('payments', 'local');

    $payment = Payment::factory()->create([
        'proof_path' => $proofPath,
    ]);

    $this->actingAs($admin)
        ->get(route('admin.payments.index'))
        ->assertOk()
        ->assertSee($payment->account_holder);

    $this->actingAs($admin)
        ->get(route('admin.payments.show', $payment))
        ->assertOk()
        ->assertSee(route('admin.payments.proof', $payment));

    $this->actingAs($admin)
        ->get(route('admin.payments.proof', $payment))
        ->assertOk();

    $this->actingAs($student)
        ->get(route('admin.payments.index'))
        ->assertForbidden();

    $this->actingAs($student)
        ->get(route('admin.payments.proof', $payment))
        ->assertForbidden();
});

test('admin approves pending payment and student sees completed status', function () {
    $admin = User::factory()->admin()->create();
    $student = User::factory()->student()->approved()->create();
    $course = Course::factory()->create(['price' => 450000]);
    $enrollment = Enrollment::factory()->approved()->create([
        'user_id' => $student->id,
        'course_id' => $course->id,
    ]);
    $payment = Payment::factory()->create([
        'enrollment_id' => $enrollment->id,
        'amount' => 450000,
    ]);

    $this->actingAs($admin)
        ->patch(route('admin.payments.approve', $payment))
        ->assertRedirect()
        ->assertSessionHas('success');

    $payment->refresh();

    expect($payment->status)->toBe(VerificationStatus::APPROVED)
        ->and($payment->verified_by)->toBe($admin->id)
        ->and($payment->verified_at)->not->toBeNull();

    $this->actingAs($student)
        ->get(route('student.enrollments.index'))
        ->assertOk()
        ->assertSee('Lunas / Pendaftaran Selesai');
});

test('admin rejects payment with reason without affecting course quota and cannot verify non-pending payment', function () {
    $admin = User::factory()->admin()->create();
    $course = Course::factory()->create(['quota' => 3, 'price' => 300000]);
    $enrollment = Enrollment::factory()->approved()->create([
        'course_id' => $course->id,
    ]);
    $payment = Payment::factory()->create([
        'enrollment_id' => $enrollment->id,
        'amount' => 300000,
    ]);

    $this->actingAs($admin)
        ->from(route('admin.payments.index'))
        ->patch(route('admin.payments.reject', $payment), [
            'rejection_reason' => 'abc',
        ])
        ->assertRedirect(route('admin.payments.index'))
        ->assertSessionHasErrors(['rejection_reason']);

    $this->actingAs($admin)
        ->patch(route('admin.payments.reject', $payment), [
            'rejection_reason' => 'Foto bukti transfer tidak terbaca.',
        ])
        ->assertRedirect()
        ->assertSessionHas('success');

    expect($payment->fresh()->status)->toBe(VerificationStatus::REJECTED)
        ->and($payment->fresh()->rejection_reason)->toBe('Foto bukti transfer tidak terbaca.')
        ->and($course->remainingQuota())->toBe(2);

    // Re-verifying rejected payment must fail.
    $this->actingAs($admin)
        ->patch(route('admin.payments.approve', $payment))
        ->assertRedirect()
        ->assertSessionHas('error');
});
