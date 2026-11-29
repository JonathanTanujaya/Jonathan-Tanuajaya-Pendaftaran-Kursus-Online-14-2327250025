<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Services\AccountVerificationService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountStatusController extends Controller
{
    public function show(Request $request): View
    {
        return view('student.account-status', [
            'user' => $request->user(),
        ]);
    }

    public function reapply(Request $request, AccountVerificationService $accountVerificationService): RedirectResponse
    {
        try {
            $accountVerificationService->reapply($request->user());
        } catch (DomainException $e) {
            return redirect()
                ->route('student.account-status')
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('student.account-status')
            ->with('success', 'Pengajuan ulang verifikasi akun berhasil dikirim.');
    }
}
