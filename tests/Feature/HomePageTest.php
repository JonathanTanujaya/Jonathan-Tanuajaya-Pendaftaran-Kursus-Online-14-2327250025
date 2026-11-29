<?php

use App\Models\Announcement;
use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('landing page displays active courses, promo video, and latest announcements', function () {
    $activeCourse = Course::factory()->create([
        'name' => 'Kelas Laravel Terapan',
        'video_url' => 'https://www.youtube.com/embed/ImtZ5yENzgE',
    ]);
    $inactiveCourse = Course::factory()->inactive()->create([
        'name' => 'Kelas Nonaktif Rahasia',
    ]);
    $announcement = Announcement::factory()->create([
        'title' => 'Jadwal Pendaftaran Batch 2',
    ]);

    $response = $this->get(route('home'));

    $response->assertOk()
        ->assertSee('Kelas Laravel Terapan')
        ->assertSee('https://www.youtube.com/embed/ImtZ5yENzgE')
        ->assertSee($announcement->title)
        ->assertDontSee($inactiveCourse->name);
});
