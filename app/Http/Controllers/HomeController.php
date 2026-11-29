<?php

namespace App\Http\Controllers;

use App\Enums\VerificationStatus;
use App\Models\Announcement;
use App\Models\Course;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $courses = Course::active()
            ->withCount([
                'enrollments as approved_enrollments_count' => fn ($query) => $query->where('status', VerificationStatus::APPROVED),
            ])
            ->latest()
            ->get();

        $announcements = Announcement::with('admin')
            ->latest()
            ->take(3)
            ->get();

        $promoCourse = $courses->first(fn (Course $course) => filled($course->video_url));

        return view('home', compact('courses', 'announcements', 'promoCourse'));
    }
}
