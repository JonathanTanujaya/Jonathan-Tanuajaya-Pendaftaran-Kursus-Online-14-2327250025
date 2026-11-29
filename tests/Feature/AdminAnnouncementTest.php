<?php

use App\Models\Announcement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('admin can create, list, update, and delete announcement with image cleanup', function () {
    Storage::fake('public');

    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.announcements.create'))
        ->assertOk();

    // Create with image
    $this->actingAs($admin)
        ->post(route('admin.announcements.store'), [
            'title' => 'Pengumuman Pembukaan Kelas',
            'content' => 'Pendaftaran resmi dibuka mulai hari ini.',
            'image' => UploadedFile::fake()->image('banner1.png'),
        ])
        ->assertRedirect(route('admin.announcements.index'))
        ->assertSessionHas('success');

    $announcement = Announcement::first();
    $oldImagePath = $announcement->image_path;

    expect($announcement)->not->toBeNull()
        ->and($oldImagePath)->not->toBeNull()
        ->and(Storage::disk('public')->exists($oldImagePath))->toBeTrue();

    $this->actingAs($admin)
        ->get(route('admin.announcements.index'))
        ->assertOk()
        ->assertSee('Pengumuman Pembukaan Kelas');

    // Update and replace image
    $this->actingAs($admin)
        ->get(route('admin.announcements.edit', $announcement))
        ->assertOk();

    $this->actingAs($admin)
        ->put(route('admin.announcements.update', $announcement), [
            'title' => 'Pengumuman Diperbarui',
            'content' => 'Konten terbaru telah diperbarui.',
            'image' => UploadedFile::fake()->image('banner2.jpg'),
        ])
        ->assertRedirect(route('admin.announcements.index'))
        ->assertSessionHas('success');

    $announcement->refresh();
    $newImagePath = $announcement->image_path;

    expect($announcement->title)->toBe('Pengumuman Diperbarui')
        ->and($newImagePath)->not->toBe($oldImagePath)
        ->and(Storage::disk('public')->exists($oldImagePath))->toBeFalse()
        ->and(Storage::disk('public')->exists($newImagePath))->toBeTrue();

    // Delete removes record and image
    $this->actingAs($admin)
        ->delete(route('admin.announcements.destroy', $announcement))
        ->assertRedirect(route('admin.announcements.index'))
        ->assertSessionHas('success');

    expect(Announcement::count())->toBe(0)
        ->and(Storage::disk('public')->exists($newImagePath))->toBeFalse();
});

test('announcement validation rejects empty fields or invalid image and student cannot access admin crud', function () {
    Storage::fake('public');

    $admin = User::factory()->admin()->create();
    $student = User::factory()->student()->approved()->create();

    $this->actingAs($admin)
        ->from(route('admin.announcements.create'))
        ->post(route('admin.announcements.store'), [
            'title' => '',
            'content' => '',
            'image' => UploadedFile::fake()->create('doc.pdf', 500, 'application/pdf'),
        ])
        ->assertRedirect(route('admin.announcements.create'))
        ->assertSessionHasErrors(['title', 'content', 'image']);

    $this->actingAs($student)
        ->get(route('admin.announcements.index'))
        ->assertForbidden();
});
