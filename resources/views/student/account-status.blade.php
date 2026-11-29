@extends('layouts.app')

@section('title', 'Status Akun — Kelasin')
@section('page_title', 'Status Verifikasi Akun')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <div class="flex flex-col justify-between gap-4 border-b border-gray-100 pb-5 sm:flex-row sm:items-center dark:border-gray-800">
                <div>
                    <h1 class="text-xl font-bold text-gray-900 dark:text-white">Status Akun Peserta</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Informasi status verifikasi akun Anda oleh Admin Kelasin.</p>
                </div>
                <x-status-badge :status="$user->account_status" />
            </div>

            <dl class="mt-5 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Nama Lengkap</dt>
                    <dd class="mt-1 font-medium text-gray-900 dark:text-white">{{ $user->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Email</dt>
                    <dd class="mt-1 font-medium text-gray-900 dark:text-white">{{ $user->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Nomor Telepon</dt>
                    <dd class="mt-1 font-medium text-gray-900 dark:text-white">{{ $user->phone ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Tanggal Verifikasi</dt>
                    <dd class="mt-1 font-medium text-gray-900 dark:text-white">
                        {{ $user->verified_at ? $user->verified_at->translatedFormat('d M Y, H:i') : '-' }}
                    </dd>
                </div>
            </dl>

            @if ($user->account_status === \App\Enums\VerificationStatus::PENDING)
                <div class="mt-6 rounded-xl border border-warning-100 bg-warning-50 p-4 text-sm text-warning-700 dark:border-warning-500/20 dark:bg-warning-500/10 dark:text-warning-500">
                    Akun Anda berstatus <strong>Menunggu Verifikasi</strong>. Admin akan meninjau data Anda sebelum Anda dapat mendaftar kelas.
                </div>
            @elseif ($user->account_status === \App\Enums\VerificationStatus::APPROVED)
                <div class="mt-6 rounded-xl border border-success-100 bg-success-50 p-4 text-sm text-success-700 dark:border-success-500/20 dark:bg-success-500/10 dark:text-success-500">
                    Akun Anda telah <strong>Disetujui</strong>. Anda dapat mendaftar kelas yang tersedia dan melakukan konfirmasi pembayaran.
                </div>
            @elseif ($user->account_status === \App\Enums\VerificationStatus::REJECTED)
                <div class="mt-6 rounded-xl border border-error-100 bg-error-50 p-4 text-sm text-error-700 dark:border-error-500/20 dark:bg-error-500/10 dark:text-error-500">
                    <p class="font-semibold">Pengajuan Akun Ditolak</p>
                    <p class="mt-1">
                        <span class="font-medium">Alasan Penolakan:</span>
                        {{ $user->rejection_reason ?: 'Tidak ada catatan.' }}
                    </p>
                </div>

                <form method="POST" action="{{ route('student.account-status.reapply') }}" class="mt-5">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600"
                    >
                        Ajukan Ulang Verifikasi Akun
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection
