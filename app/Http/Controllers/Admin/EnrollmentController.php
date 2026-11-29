<?php

namespace App\Http\Controllers\Admin;

use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\RejectRequest;
use App\Models\Enrollment;
use App\Services\EnrollmentService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EnrollmentController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = VerificationStatus::tryFrom((string) $request->query('status'));

        $enrollments = Enrollment::with([
            'user',
            'verifier',
            'course' => fn ($query) => $query->withCount([
                'enrollments as approved_enrollments_count' => fn ($q) => $q->where('status', VerificationStatus::APPROVED),
            ]),
        ])
            ->when($statusFilter, fn ($query) => $query->where('status', $statusFilter))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.enrollments.index', [
            'enrollments' => $enrollments,
            'statusFilter' => $statusFilter?->value,
        ]);
    }

    public function approve(Request $request, Enrollment $enrollment, EnrollmentService $enrollmentService): RedirectResponse
    {
        try {
            $enrollmentService->approve($enrollment, $request->user());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pendaftaran kelas berhasil disetujui.');
    }

    public function reject(RejectRequest $request, Enrollment $enrollment, EnrollmentService $enrollmentService): RedirectResponse
    {
        try {
            $enrollmentService->reject($enrollment, $request->user(), $request->validated('rejection_reason'));
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Pendaftaran kelas berhasil ditolak.');
    }
}
