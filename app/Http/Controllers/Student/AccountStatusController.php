<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReapplyRequest;
use App\Services\AccountVerificationService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AccountStatusController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user()->load('verifier');

        return view('student.account-status', compact('user'));
    }

    public function reapply(ReapplyRequest $request, AccountVerificationService $accountVerificationService): RedirectResponse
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
