@extends('layouts.app')

@section('title', 'Dashboard Student — Kelasin')
@section('page_title', 'Dashboard Student')

@section('content')
    <div class="space-y-6">
        {{-- Status Akun Card --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
                <div>
                    <p class="text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-400">Selamat Datang</p>
                    <h1 class="mt-1 text-2xl font-bold text-gray-900 dark:text-white">{{ $user->name }}</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">
                        Status verifikasi akun Anda saat ini:
                        <x-status-badge :status="$user->account_status" class="ml-1" />
                    </p>
                </div>

                <a
                    href="{{ route('student.account-status') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800"
                >
                    Lihat Status Akun
                </a>
            </div>

            @if ($user->account_status === \App\Enums\VerificationStatus::PENDING)
                <div class="mt-4 rounded-xl border border-warning-100 bg-warning-50 p-4 text-sm text-warning-700 dark:border-warning-500/20 dark:bg-warning-500/10 dark:text-warning-500">
                    Akun Anda sedang menunggu persetujuan Admin. Anda tetap dapat melihat daftar kelas dan pengumuman, namun pendaftaran kelas baru dapat dilakukan setelah akun disetujui.
                </div>
            @elseif ($user->account_status === \App\Enums\VerificationStatus::REJECTED)
                <div class="mt-4 rounded-xl border border-error-100 bg-error-50 p-4 text-sm text-error-700 dark:border-error-500/20 dark:bg-error-500/10 dark:text-error-500">
                    <p class="font-semibold">Verifikasi Akun Ditolak</p>
                    @if ($user->rejection_reason)
                        <p class="mt-1">Alasan: {{ $user->rejection_reason }}</p>
                    @endif
                    <a href="{{ route('student.account-status') }}" class="mt-2 inline-block font-semibold underline">
                        Ajukan ulang verifikasi akun &rarr;
                    </a>
                </div>
            @endif
        </div>

        {{-- Ringkasan Metrik --}}
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Kelas Aktif Tersedia</p>
                <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">{{ $activeCoursesCount }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Pendaftaran Saya</p>
                <p class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">{{ $totalEnrollments }}</p>
            </div>
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Kelas Disetujui</p>
                <p class="mt-2 text-2xl font-bold text-success-600 dark:text-success-500">{{ $approvedEnrollments }}</p>
            </div>
        </div>

        {{-- Pengumuman Terbaru --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Pengumuman Terbaru</h2>
                @if (Route::has('student.announcements.index'))
                    <a href="{{ route('student.announcements.index') }}" class="text-sm font-medium text-brand-500 hover:text-brand-600">
                        Lihat Semua
                    </a>
                @endif
            </div>

            @if ($latestAnnouncements->isEmpty())
                <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada pengumuman terbaru.</p>
            @else
                <div class="divide-y divide-gray-100 dark:divide-gray-800">
                    @foreach ($latestAnnouncements as $announcement)
                        <div class="py-3 first:pt-0 last:pb-0">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <h3 class="text-sm font-semibold text-gray-900 dark:text-white">{{ $announcement->title }}</h3>
                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $announcement->created_at?->translatedFormat('d M Y') }}
                                </span>
                            </div>
                            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $announcement->content }}</p>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
