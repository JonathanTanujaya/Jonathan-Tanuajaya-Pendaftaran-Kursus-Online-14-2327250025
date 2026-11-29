<?php

namespace App\Http\Controllers\Admin;

use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\RejectRequest;
use App\Models\User;
use App\Services\AccountVerificationService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = VerificationStatus::tryFrom((string) $request->query('status'));

        $accounts = User::where('role', UserRole::STUDENT)
            ->with('verifier')
            ->when($statusFilter, fn ($query) => $query->where('account_status', $statusFilter))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('admin.accounts.index', [
            'accounts' => $accounts,
            'statusFilter' => $statusFilter?->value,
        ]);
    }

    public function approve(Request $request, User $user, AccountVerificationService $accountVerificationService): RedirectResponse
    {
        try {
            $accountVerificationService->approve($user, $request->user());
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Akun peserta berhasil disetujui.');
    }

    public function reject(RejectRequest $request, User $user, AccountVerificationService $accountVerificationService): RedirectResponse
    {
        try {
            $accountVerificationService->reject($user, $request->user(), $request->validated('rejection_reason'));
        } catch (DomainException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', 'Akun peserta berhasil ditolak.');
    }
}
