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

test('student cannot pay pending enrollment or another users enrollment', function () {
    Storage::fake('local');

    $student = User::factory()->student()->approved()->create();
    $otherStudent = User::factory()->student()->approved()->create();
    $course = Course::factory()->create(['price' => 500000]);

    $pendingEnrollment = Enrollment::factory()->create([
        'user_id' => $student->id,
        'course_id' => $course->id,
        'status' => VerificationStatus::PENDING,
    ]);
    $otherEnrollment = Enrollment::factory()->approved()->create([
        'user_id' => $otherStudent->id,
        'course_id' => $course->id,
    ]);

    $payload = [
        'bank_name' => 'BCA',
        'account_holder' => 'Budi',
        'amount' => '500000',
        'paid_at' => now()->toDateString(),
        'proof' => UploadedFile::fake()->image('bukti.jpg'),
    ];

    $this->actingAs($student)
        ->post(route('student.payments.store', $pendingEnrollment), $payload)
        ->assertRedirect()
        ->assertSessionHas('error');

    $this->actingAs($student)
        ->post(route('student.payments.store', $otherEnrollment), $payload)
        ->assertForbidden();

    expect(Payment::count())->toBe(0);
});

test('approved student can submit valid payment with private proof and owner can view proof', function () {
    Storage::fake('local');
    Storage::fake('public');

    $student = User::factory()->student()->approved()->create();
    $otherStudent = User::factory()->student()->approved()->create();
    $course = Course::factory()->create(['price' => 450000]);
    $enrollment = Enrollment::factory()->approved()->create([
        'user_id' => $student->id,
        'course_id' => $course->id,
    ]);

    $response = $this->actingAs($student)->post(route('student.payments.store', $enrollment), [
        'bank_name' => 'Mandiri',
        'account_holder' => 'Budi Santoso',
        'amount' => '450000',
        'paid_at' => now()->toDateString(),
        'proof' => UploadedFile::fake()->image('transfer.png'),
    ]);

    $response->assertRedirect(route('student.payments.create', $enrollment))
        ->assertSessionHas('success');

    $payment = Payment::first();

    expect($payment)->not->toBeNull()
        ->and($payment->status)->toBe(VerificationStatus::PENDING)
        ->and(Storage::disk('local')->exists($payment->proof_path))->toBeTrue()
        ->and(Storage::disk('public')->exists($payment->proof_path))->toBeFalse();

    $this->actingAs($student)
        ->get(route('student.payments.proof', $payment))
        ->assertOk();

    $this->actingAs($otherStudent)
        ->get(route('student.payments.proof', $payment))
        ->assertForbidden();
});

test('payment validation rejects mismatched amount, future date, invalid file type, or oversized proof', function () {
    Storage::fake('local');

    $student = User::factory()->student()->approved()->create();
    $course = Course::factory()->create(['price' => 300000]);
    $enrollment = Enrollment::factory()->approved()->create([
        'user_id' => $student->id,
        'course_id' => $course->id,
    ]);

    $this->actingAs($student)
        ->from(route('student.payments.create', $enrollment))
        ->post(route('student.payments.store', $enrollment), [
            'bank_name' => 'BRI',
            'account_holder' => 'Budi',
            'amount' => '250000',
            'paid_at' => now()->addDay()->toDateString(),
            'proof' => UploadedFile::fake()->create('malware.txt', 100, 'text/plain'),
        ])
        ->assertRedirect(route('student.payments.create', $enrollment))
        ->assertSessionHasErrors(['amount', 'paid_at', 'proof']);

    $this->actingAs($student)
        ->from(route('student.payments.create', $enrollment))
        ->post(route('student.payments.store', $enrollment), [
            'bank_name' => 'BRI',
            'account_holder' => 'Budi',
            'amount' => '300000',
            'paid_at' => now()->toDateString(),
            'proof' => UploadedFile::fake()->create('besar.pdf', 2500, 'application/pdf'),
        ])
        ->assertRedirect(route('student.payments.create', $enrollment))
        ->assertSessionHasErrors(['proof']);

    expect(Payment::count())->toBe(0);
});

test('student cannot submit duplicate active payment but can resubmit new record after rejection', function () {
    Storage::fake('local');

    $student = User::factory()->student()->approved()->create();
    $course = Course::factory()->create(['price' => 350000]);
    $enrollment = Enrollment::factory()->approved()->create([
        'user_id' => $student->id,
        'course_id' => $course->id,
    ]);

    $rejectedPayment = Payment::factory()->rejected('Nominal buram.')->create([
        'enrollment_id' => $enrollment->id,
        'amount' => 350000,
    ]);

    // Upload ulang creates a NEW pending record while old rejected record remains.
    $this->actingAs($student)->post(route('student.payments.store', $enrollment), [
        'bank_name' => 'BNI',
        'account_holder' => 'Budi',
        'amount' => '350000',
        'paid_at' => now()->toDateString(),
        'proof' => UploadedFile::fake()->create('bukti.pdf', 200, 'application/pdf'),
    ])->assertRedirect(route('student.payments.create', $enrollment))
        ->assertSessionHas('success');

    expect(Payment::where('enrollment_id', $enrollment->id)->count())->toBe(2)
        ->and($rejectedPayment->fresh()->status)->toBe(VerificationStatus::REJECTED);

    // Submitting again while pending payment exists must be blocked.
    $this->actingAs($student)->post(route('student.payments.store', $enrollment), [
        'bank_name' => 'BNI',
        'account_holder' => 'Budi',
        'amount' => '350000',
        'paid_at' => now()->toDateString(),
        'proof' => UploadedFile::fake()->image('bukti2.jpg'),
    ])->assertRedirect()
        ->assertSessionHas('error');

    expect(Payment::where('enrollment_id', $enrollment->id)->count())->toBe(2);
});
