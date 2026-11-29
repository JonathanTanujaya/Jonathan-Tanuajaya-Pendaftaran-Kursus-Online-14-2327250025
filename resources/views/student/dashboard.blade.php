@extends('layouts.app')

@section('title', 'Dashboard | Kelasin')
@section('page_title', 'Dashboard')

@section('content')
    <div class="space-y-6">
        {{-- Header: Sambutan + Status Akun --}}
        <section class="rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="flex flex-col justify-between gap-4 border-b border-gray-100 px-6 py-5 sm:flex-row sm:items-center dark:border-gray-800">
                <div>
                    <h1 class="text-xl font-semibold text-gray-900 dark:text-white">
                        Selamat datang, {{ $user->name }}
                    </h1>
                    <p class="mt-0.5 text-sm text-gray-500 dark:text-gray-400">
                        Status akun: <x-status-badge :status="$user->account_status" class="ml-0.5" />
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a
                        href="{{ route('student.account-status') }}"
                        class="inline-flex min-h-10 items-center justify-center rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800"
                    >
                        Detail Status
                    </a>
                    @if ($user->isApproved() && Route::has('student.courses.index'))
                        <a
                            href="{{ route('student.courses.index') }}"
                            class="inline-flex min-h-10 items-center justify-center rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-brand-700"
                        >
                            Jelajahi Kelas
                        </a>
                    @endif
                </div>
            </div>

            {{-- Pesan kontekstual --}}
            @if ($user->account_status === \App\Enums\VerificationStatus::PENDING)
                <div class="border-l-4 border-warning-400 bg-warning-50 px-6 py-4 text-sm text-warning-700 dark:bg-warning-500/10 dark:text-warning-400">
                    Akun sedang menunggu persetujuan Admin. Anda tetap dapat melihat kelas dan pengumuman.
                </div>
            @elseif ($user->account_status === \App\Enums\VerificationStatus::REJECTED)
                <div class="border-l-4 border-error-400 bg-error-50 px-6 py-4 text-sm text-error-700 dark:bg-error-500/10 dark:text-error-400">
                    <span class="font-semibold">Verifikasi ditolak.</span>
                    @if ($user->rejection_reason)
                        Alasan: {{ $user->rejection_reason }}.
                    @endif
                    <a href="{{ route('student.account-status') }}" class="ml-1 font-semibold underline underline-offset-2">
                        Ajukan ulang &rarr;
                    </a>
                </div>
            @elseif ($user->isApproved() && $totalEnrollments === 0)
                <div class="border-l-4 border-brand-400 bg-brand-50 px-6 py-4 text-sm text-brand-700 dark:bg-brand-500/10 dark:text-brand-400">
                    Akun aktif. Belum ada pendaftaran kelas —
                    <a href="{{ route('student.courses.index') }}" class="font-semibold underline underline-offset-2">pilih kelas sekarang</a>.
                </div>
            @endif
        </section>

        {{-- Statistik + Pengumuman --}}
        <div class="grid grid-cols-12 gap-6">
            {{-- Statistik: 3 angka sebagai focal point --}}
            <aside
                aria-label="Ringkasan aktivitas peserta"
                class="col-span-12 rounded-xl border border-gray-200 bg-white p-6 lg:col-span-4 dark:border-gray-800 dark:bg-gray-900"
            >
                <h2 class="mb-5 text-sm font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Aktivitas Saya</h2>

                <div class="space-y-5">
                    <div class="flex items-end justify-between border-b border-gray-100 pb-5 dark:border-gray-800">
                        <div>
                            <p class="text-3xl font-bold tabular-nums text-gray-900 dark:text-white">{{ $activeCoursesCount }}</p>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kelas Aktif Tersedia</p>
                        </div>
                        <a
                            href="{{ route('student.courses.index') }}"
                            class="text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400"
                        >Lihat &rarr;</a>
                    </div>

                    <div class="flex items-end justify-between border-b border-gray-100 pb-5 dark:border-gray-800">
                        <div>
                            <p class="text-3xl font-bold tabular-nums text-gray-900 dark:text-white">{{ $totalEnrollments }}</p>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Total Pendaftaran</p>
                        </div>
                        <a
                            href="{{ route('student.enrollments.index') }}"
                            class="text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400"
                        >Lihat &rarr;</a>
                    </div>

                    <div class="flex items-end justify-between">
                        <div>
                            <p class="text-3xl font-bold tabular-nums text-success-700 dark:text-success-500">{{ $approvedEnrollments }}</p>
                            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Kelas Disetujui</p>
                        </div>
                        <a
                            href="{{ route('student.enrollments.index') }}"
                            class="text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400"
                        >Lihat &rarr;</a>
                    </div>
                </div>
            </aside>

            {{-- Pengumuman Terbaru --}}
            <section class="col-span-12 rounded-xl border border-gray-200 bg-white p-6 lg:col-span-8 dark:border-gray-800 dark:bg-gray-900">
                <div class="mb-5 flex items-center justify-between gap-3">
                    <h2 class="text-sm font-semibold uppercase tracking-wider text-gray-500 dark:text-gray-400">Pengumuman Terbaru</h2>
                    @if (Route::has('student.announcements.index'))
                        <a
                            href="{{ route('student.announcements.index') }}"
                            class="shrink-0 text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400"
                        >
                            Lihat semua &rarr;
                        </a>
                    @endif
                </div>

                @if ($latestAnnouncements->isEmpty())
                    <p class="py-8 text-center text-sm text-gray-500 dark:text-gray-400">Belum ada pengumuman.</p>
                @else
                    <div class="divide-y divide-gray-100 dark:divide-gray-800">
                        @foreach ($latestAnnouncements as $announcement)
                            <div class="py-4 first:pt-0 last:pb-0">
                                <div class="flex flex-wrap items-baseline justify-between gap-x-4 gap-y-1">
                                    <h3 class="text-sm font-semibold text-gray-900 dark:text-white">
                                        {{ $announcement->title }}
                                    </h3>
                                    <time
                                        datetime="{{ $announcement->created_at?->toDateString() }}"
                                        class="shrink-0 text-xs tabular-nums text-gray-400 dark:text-gray-500"
                                    >
                                        {{ $announcement->created_at?->translatedFormat('d M Y') }}
                                    </time>
                                </div>
                                <p class="mt-1.5 text-sm leading-relaxed text-gray-600 dark:text-gray-400">
                                    {{ Str::limit($announcement->content, 160) }}
                                </p>
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        </div>
    </div>
@endsection
