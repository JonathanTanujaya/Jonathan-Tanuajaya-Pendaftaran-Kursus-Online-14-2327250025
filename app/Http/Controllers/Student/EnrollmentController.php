<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\EnrollRequest;
use App\Http\Requests\ReapplyRequest;
use App\Models\Course;
use App\Models\Enrollment;
use App\Services\EnrollmentService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(Request $request): View
    {
        $enrollments = $request->user()
            ->enrollments()
            ->with(['course', 'latestPayment'])
            ->latest()
            ->paginate(15);

        return view('student.enrollments.index', compact('enrollments'));
    }

    public function store(EnrollRequest $request, Course $course, EnrollmentService $enrollmentService): RedirectResponse
    {
        try {
            $enrollmentService->enroll($request->user(), $course);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return redirect()
            ->route('student.courses.show', $course)
            ->with('success', 'Pendaftaran kelas berhasil dikirim dan menunggu verifikasi Admin.');
    }

    public function reapply(ReapplyRequest $request, Enrollment $enrollment, EnrollmentService $enrollmentService): RedirectResponse
    {
        Gate::authorize('reapply', $enrollment);

        try {
            $enrollmentService->reapply($request->user(), $enrollment);
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pengajuan ulang pendaftaran kelas berhasil dikirim.');
    }
}
