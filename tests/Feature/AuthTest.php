<?php

use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;

uses(RefreshDatabase::class);

test('student can register with valid data and defaults to student pending', function () {
    $response = $this->post(route('register.store'), [
        'name' => 'Siti Aminah',
        'email' => 'siti@kelasin.test',
        'phone' => '081234567890',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'admin',
        'account_status' => 'approved',
    ]);

    $response->assertRedirect(route('login'))
        ->assertSessionHas('success');

    $user = User::where('email', 'siti@kelasin.test')->first();

    expect($user)->not->toBeNull()
        ->and($user->role)->toBe(UserRole::STUDENT)
        ->and($user->account_status)->toBe(VerificationStatus::PENDING)
        ->and(Hash::check('password123', $user->password))->toBeTrue();
});

test('registration fails when email is already taken', function () {
    User::factory()->create(['email' => 'siti@kelasin.test']);

    $response = $this->from(route('register'))->post(route('register.store'), [
        'name' => 'Siti Lain',
        'email' => 'siti@kelasin.test',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect(route('register'))
        ->assertSessionHasErrors(['email']);
});

test('pending and rejected students can login and are redirected to student dashboard', function () {
    $pendingStudent = User::factory()->student()->pending()->create([
        'password' => Hash::make('secret123'),
    ]);

    $this->post(route('login.store'), [
        'email' => $pendingStudent->email,
        'password' => 'secret123',
    ])->assertRedirect(route('student.dashboard'));

    $this->assertAuthenticatedAs($pendingStudent);
    $this->post(route('logout'))->assertRedirect(route('login'));
    $this->assertGuest();

    $rejectedStudent = User::factory()->student()->rejected()->create([
        'password' => Hash::make('secret123'),
    ]);

    $this->post(route('login.store'), [
        'email' => $rejectedStudent->email,
        'password' => 'secret123',
    ])->assertRedirect(route('student.dashboard'));

    $this->assertAuthenticatedAs($rejectedStudent);
});

test('admin login redirects to admin dashboard', function () {
    $admin = User::factory()->admin()->create([
        'password' => Hash::make('secret123'),
    ]);

    $this->post(route('login.store'), [
        'email' => $admin->email,
        'password' => 'secret123',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($admin);
});

test('login fails with invalid credentials', function () {
    $student = User::factory()->student()->approved()->create([
        'password' => Hash::make('secret123'),
    ]);

    $response = $this->from(route('login'))->post(route('login.store'), [
        'email' => $student->email,
        'password' => 'wrong-password',
    ]);

    $response->assertRedirect(route('login'))
        ->assertSessionHasErrors(['email'])
        ->assertSessionHas('error');

    $this->assertGuest();
});

test('role middleware enforces admin and student boundaries and redirects guests', function () {
    $this->get(route('student.dashboard'))->assertRedirect(route('login'));
    $this->get(route('admin.dashboard'))->assertRedirect(route('login'));

    $student = User::factory()->student()->approved()->create();
    $admin = User::factory()->admin()->create();

    $this->actingAs($student)->get(route('admin.dashboard'))->assertForbidden();
    $this->actingAs($admin)->get(route('student.dashboard'))->assertForbidden();

    $this->actingAs($student)->get(route('login'))->assertRedirect(route('student.dashboard'));
    $this->actingAs($admin)->get(route('register'))->assertRedirect(route('admin.dashboard'));
});

test('approved middleware redirects unapproved student to account status with warning', function () {
    Route::middleware(['web', 'auth', 'role:student', 'approved'])
        ->get('/_test-approved-only', fn () => 'ok');

    $pendingStudent = User::factory()->student()->pending()->create();
    $rejectedStudent = User::factory()->student()->rejected()->create();
    $approvedStudent = User::factory()->student()->approved()->create();

    $this->actingAs($pendingStudent)
        ->get('/_test-approved-only')
        ->assertRedirect(route('student.account-status'))
        ->assertSessionHas('warning');

    $this->actingAs($rejectedStudent)
        ->get('/_test-approved-only')
        ->assertRedirect(route('student.account-status'))
        ->assertSessionHas('warning');

    $this->actingAs($approvedStudent)
        ->get('/_test-approved-only')
        ->assertOk()
        ->assertSee('ok');
});
