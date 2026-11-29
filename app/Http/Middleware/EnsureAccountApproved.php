<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (! $user) {
            return redirect()->route('login');
        }

        if (! $user->isApproved()) {
            return redirect()
                ->route('student.account-status')
                ->with('warning', 'Akun Anda belum disetujui Admin. Silakan periksa status akun Anda.');
        }

        return $next($request);
    }
}
