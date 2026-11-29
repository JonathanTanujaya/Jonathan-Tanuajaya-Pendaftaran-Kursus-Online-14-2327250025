@extends('layouts.app')

@section('title', 'Dashboard | Kelasin')
@section('page_title', 'Dashboard')

@section('content')
    <div class="student-home">
        <section class="student-welcome">
            <img src="{{ asset('images/dashboard/2.jpg') }}" alt="" class="student-banner-image" fetchpriority="high">
            <div class="student-welcome-copy">
                <h1>Selamat datang,<br><strong>{{ $user->name }}</strong> <span aria-hidden="true">👋</span></h1>
                <p>Kelola kelas, pantau pendaftaran, dan ikuti informasi terbaru seputar kursus di Kelasin.</p>
                <div class="student-home-actions"><a href="{{ route('student.courses.index') }}" class="student-home-button">Jelajahi Kelas</a><a href="{{ route('student.account-status') }}" class="student-home-button is-outline">Detail Status</a></div>
            </div>
        </section>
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

        <section class="student-home-stats" aria-label="Ringkasan aktivitas peserta">
            <div class="student-stat stat-blue"><span class="student-stat-icon" aria-hidden="true"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="m12 3 9 5-9 5-9-5 9-5Zm-9 9 9 5 9-5M3 16l9 5 9-5" stroke-linejoin="round"/></svg></span><div><strong>{{ $activeCoursesCount }}</strong><p>Kelas Aktif Tersedia</p></div></div>
            <div class="student-stat stat-orange"><span class="student-stat-icon" aria-hidden="true"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><rect x="5" y="4" width="14" height="18" rx="2"/><rect x="9" y="2" width="6" height="4" rx="1"/><path d="M9 11h6m-6 4h6"/></svg></span><div><strong>{{ $totalEnrollments }}</strong><p>Total Pendaftaran</p></div></div>
            <div class="student-stat stat-green"><span class="student-stat-icon" aria-hidden="true"><svg width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><circle cx="12" cy="12" r="9"/><path d="m7 12 3 3 7-7" stroke-linecap="round" stroke-linejoin="round"/></svg></span><div><strong>{{ $approvedEnrollments }}</strong><p>Kelas Disetujui</p></div></div>
        </section>
        <div class="student-home-bottom">
            <section class="student-news-panel">
                <div class="student-news-heading"><h2>Pengumuman Terbaru</h2><a href="{{ route('student.announcements.index') }}">Lihat semua</a></div>
                @forelse ($latestAnnouncements as $announcement)
                    <article class="student-news-row">
                        <span class="student-news-icon" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7"><path d="M4 9h4l11-5v16L8 15H4V9Zm4 6 2 6h3l-2-5M8 9v6" stroke-linejoin="round"/></svg></span>
                        <div class="student-news-content"><div class="student-news-title"><h3>{{ $announcement->title }}</h3><time datetime="{{ $announcement->created_at?->toDateString() }}">{{ $announcement->created_at?->translatedFormat('d M Y') }}</time></div><p>{{ Str::limit($announcement->content, 160) }}</p></div>
                    </article>
                @empty
                    <p class="student-news-empty">Belum ada pengumuman.</p>
                @endforelse
            </section>
            <section class="student-start-panel">
                <img src="{{ asset('images/dashboard/3.jpg') }}" alt="" class="student-banner-image" loading="lazy">
                <div class="student-start-copy"><h2>Siap Mulai Belajar?</h2><p>Temukan kelas sesuai minatmu dan tingkatkan kemampuanmu bersama Kelasin.</p><a href="{{ route('student.courses.index') }}" class="student-home-button">Lihat Daftar Kelas</a></div>
            </section>
        </div>
    </div>
@endsection
