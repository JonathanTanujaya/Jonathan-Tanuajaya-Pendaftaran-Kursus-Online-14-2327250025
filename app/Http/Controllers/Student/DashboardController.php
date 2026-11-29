<?php

namespace App\Http\Controllers\Student;

use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();

        $totalEnrollments = $user->enrollments()->count();
        $approvedEnrollments = $user->enrollments()
            ->where('status', VerificationStatus::APPROVED)
            ->count();
        $activeCoursesCount = Course::active()->count();
        $latestAnnouncements = Announcement::latest()->take(3)->get();

        return view('student.dashboard', compact(
            'user',
            'totalEnrollments',
            'approvedEnrollments',
            'activeCoursesCount',
            'latestAnnouncements',
        ));
    }
}
