@extends('layouts.app')

@section('title', 'Status Akun | Kelasin')
@section('page_title', 'Status Verifikasi Akun')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            <div class="flex flex-col justify-between gap-4 border-b border-gray-100 pb-5 sm:flex-row sm:items-center dark:border-gray-800">
                <div>
                    <h1 class="text-xl font-semibold text-gray-900 dark:text-white">Status Akun Peserta</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Informasi status verifikasi akun Anda oleh Admin Kelasin</p>
                </div>
                <x-status-badge :status="$user->account_status" />
            </div>

            {{-- Indikator Tahap Verifikasi Akun --}}
            <ol class="mt-5 grid grid-cols-1 gap-2 rounded-lg border border-gray-200 bg-gray-50 p-3 text-xs sm:grid-cols-3 dark:border-gray-800 dark:bg-gray-950">
                <li @class([
                    'rounded-md px-3 py-2 font-medium',
                    'bg-white text-gray-900 ring-1 ring-gray-200 dark:bg-gray-900 dark:text-white dark:ring-gray-700' => ! $user->isApproved(),
                    'text-success-700 dark:text-success-500' => $user->isApproved(),
                ])>
                    1. Verifikasi Akun
                </li>
                <li @class([
                    'rounded-md px-3 py-2 font-medium',
                    'bg-white text-gray-900 ring-1 ring-gray-200 dark:bg-gray-900 dark:text-white dark:ring-gray-700' => $user->isApproved(),
                    'text-gray-500 dark:text-gray-400' => ! $user->isApproved(),
                ])>
                    2. Pilih &amp; Verifikasi Kelas
                </li>
                <li class="rounded-md px-3 py-2 font-medium text-gray-500 dark:text-gray-400">
                    3. Konfirmasi Pembayaran
                </li>
            </ol>

            <dl class="mt-5 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium text-gray-600 dark:text-gray-400">Nama Lengkap</dt>
                    <dd class="mt-1 font-medium text-gray-900 dark:text-white">{{ $user->name }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-600 dark:text-gray-400">Email</dt>
                    <dd class="mt-1 font-medium text-gray-900 dark:text-white">{{ $user->email }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-600 dark:text-gray-400">Nomor Telepon</dt>
                    <dd class="mt-1 font-medium text-gray-900 tabular-nums dark:text-white">{{ $user->phone ?: '-' }}</dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-600 dark:text-gray-400">Tanggal Verifikasi</dt>
                    <dd class="mt-1 font-medium text-gray-900 tabular-nums dark:text-white">
                        {{ $user->verified_at ? $user->verified_at->translatedFormat('d M Y, H:i') : '-' }}
                    </dd>
                </div>
            </dl>

            @if ($user->account_status === \App\Enums\VerificationStatus::PENDING)
                <div class="mt-6 rounded-lg border border-warning-100 bg-warning-50 p-4 text-sm text-warning-700 dark:border-warning-500/20 dark:bg-warning-500/10 dark:text-warning-500">
                    Akun Anda berstatus <strong>Menunggu Verifikasi</strong>. Admin akan meninjau data Anda sebelum Anda dapat mendaftar kelas.
                </div>
            @elseif ($user->account_status === \App\Enums\VerificationStatus::APPROVED)
                <div class="mt-6 rounded-lg border border-success-100 bg-success-50 p-4 text-sm text-success-700 dark:border-success-500/20 dark:bg-success-500/10 dark:text-success-500">
                    Akun Anda telah <strong>Disetujui</strong>. Anda dapat mendaftar kelas yang tersedia dan melakukan konfirmasi pembayaran.
                </div>
            @elseif ($user->account_status === \App\Enums\VerificationStatus::REJECTED)
                <div class="mt-6 rounded-lg border border-error-100 bg-error-50 p-4 text-sm text-error-700 dark:border-error-500/20 dark:bg-error-500/10 dark:text-error-400">
                    <p class="font-semibold">Pengajuan Akun Ditolak</p>
                    <p class="mt-1">
                        <span class="font-medium">Alasan Penolakan:</span>
                        {{ $user->rejection_reason ?: 'Tidak ada catatan.' }}
                    </p>
                </div>

                <form method="POST" action="{{ route('student.account-status.reapply') }}" class="mt-5" x-data="{ submitting: false }" @submit="submitting = true">
                    @csrf
                    <button
                        type="submit"
                        :disabled="submitting"
                        class="inline-flex min-h-11 items-center justify-center rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-brand-700 disabled:opacity-60"
                    >
                        <span x-text="submitting ? 'Mengirim...' : 'Ajukan Ulang Verifikasi Akun'">Ajukan Ulang Verifikasi Akun</span>
                    </button>
                </form>
            @endif
        </div>
    </div>
@endsection