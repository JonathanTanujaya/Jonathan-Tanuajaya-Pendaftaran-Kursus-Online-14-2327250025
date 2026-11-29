<?php

namespace App\Http\Controllers\Student;

use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $courses = Course::active()
            ->withCount([
                'enrollments as approved_enrollments_count' => fn ($query) => $query->where('status', VerificationStatus::APPROVED),
            ])
            ->latest()
            ->paginate(12);

        $userEnrollments = $courses->isEmpty()
            ? collect()
            : $request->user()
                ->enrollments()
                ->whereIn('course_id', $courses->pluck('id'))
                ->get()
                ->keyBy('course_id');

        return view('student.courses.index', compact('courses', 'userEnrollments'));
    }

    public function show(Request $request, Course $course): View
    {
        $course->loadCount([
            'enrollments as approved_enrollments_count' => fn ($query) => $query->where('status', VerificationStatus::APPROVED),
        ]);

        $enrollment = $request->user()
            ->enrollments()
            ->where('course_id', $course->id)
            ->first();

        return view('student.courses.show', compact('course', 'enrollment'));
    }
}
