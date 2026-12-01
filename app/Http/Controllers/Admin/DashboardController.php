<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'pending_accounts' => User::where('role', UserRole::STUDENT)
                ->where('account_status', VerificationStatus::PENDING)
                ->count(),
            'approved_students' => User::where('role', UserRole::STUDENT)
                ->where('account_status', VerificationStatus::APPROVED)
                ->count(),
            'pending_enrollments' => Enrollment::where('status', VerificationStatus::PENDING)->count(),
            'pending_payments' => Payment::where('status', VerificationStatus::PENDING)->count(),
            'active_courses' => Course::active()->count(),
            'announcements' => Announcement::count(),
        ];

        $recentPendingAccounts = User::where('role', UserRole::STUDENT)
            ->where('account_status', VerificationStatus::PENDING)
            ->latest()
            ->take(5)
            ->get();

        $recentPendingEnrollments = Enrollment::with(['user', 'course'])
            ->where('status', VerificationStatus::PENDING)->latest()->take(5)->get();
        $recentPendingPayments = Payment::with(['enrollment.user', 'enrollment.course'])
            ->where('status', VerificationStatus::PENDING)->latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recentPendingAccounts', 'recentPendingEnrollments', 'recentPendingPayments'));
    }
}
