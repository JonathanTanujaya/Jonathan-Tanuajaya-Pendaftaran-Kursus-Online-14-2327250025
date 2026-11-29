@extends('layouts.guest')

@section('title', 'Kelasin — Platform Pendaftaran Kursus Online')

@section('content')
    <div class="min-h-screen bg-gray-50 dark:bg-gray-900">
        {{-- Navbar --}}
        <header class="sticky top-0 z-30 border-b border-gray-200 bg-white/95 backdrop-blur-xs dark:border-gray-800 dark:bg-gray-900/95">
            <div class="mx-auto flex h-16 max-w-(--breakpoint-xl) items-center justify-between px-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5">
                    <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-brand-500 text-base font-bold text-white">
                        K
                    </span>
                    <span class="text-xl font-bold tracking-tight text-gray-900 dark:text-white">Kelasin</span>
                </a>

                <nav class="hidden items-center gap-6 text-sm font-medium text-gray-600 md:flex dark:text-gray-300">
                    <a href="#kelas" class="transition hover:text-brand-500">Daftar Kelas</a>
                    <a href="#video-promosi" class="transition hover:text-brand-500">Video Promosi</a>
                    <a href="#pengumuman" class="transition hover:text-brand-500">Pengumuman</a>
                </nav>

                <div class="flex items-center gap-2.5">
                    <button
                        type="button"
                        @click="$store.theme.toggle()"
                        aria-label="Ubah tema"
                        class="inline-flex h-9 w-9 items-center justify-center rounded-lg border border-gray-200 text-gray-600 transition hover:bg-gray-100 dark:border-gray-800 dark:text-gray-300 dark:hover:bg-gray-800"
                    >
                        <svg x-show="$store.theme.theme === 'dark'" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364 6.364-1.414-1.414M7.05 7.05 5.636 5.636m12.728 0-1.414 1.414M7.05 16.95l-1.414 1.414M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z" />
                        </svg>
                        <svg x-show="$store.theme.theme !== 'dark'" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" />
                        </svg>
                    </button>

                    @auth
                        <a
                            href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('student.dashboard') }}"
                            class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600"
                        >
                            Dashboard
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-100 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800"
                        >
                            Masuk
                        </a>
                        <a
                            href="{{ route('register') }}"
                            class="rounded-lg bg-brand-500 px-4 py-2 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600"
                        >
                            Daftar
                        </a>
                    @endauth
                </div>
            </div>
        </header>

        {{-- Hero --}}
        <section class="border-b border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="mx-auto grid max-w-(--breakpoint-xl) grid-cols-1 items-center gap-10 px-4 py-14 sm:px-6 lg:grid-cols-12 lg:px-8 lg:py-20">
                <div class="lg:col-span-7">
                    <span class="inline-flex items-center rounded-full bg-brand-50 px-3 py-1 text-xs font-semibold text-brand-600 dark:bg-brand-500/15 dark:text-brand-400">
                        Pendaftaran Kursus Online Terstruktur
                    </span>
                    <h1 class="mt-4 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl lg:text-5xl dark:text-white">
                        Tingkatkan Keahlian Digital Bersama <span class="text-brand-500">Kelasin</span>
                    </h1>
                    <p class="mt-4 max-w-2xl text-base leading-relaxed text-gray-600 dark:text-gray-300">
                        Pilih kelas sesuai minat Anda, ikuti proses verifikasi akun dan kuota secara transparan, serta konfirmasi pembayaran dengan mudah dalam satu platform.
                    </p>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a
                            href="{{ auth()->check() ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('student.dashboard')) : route('register') }}"
                            class="rounded-lg bg-brand-500 px-6 py-3 text-sm font-medium text-white shadow-theme-sm transition hover:bg-brand-600"
                        >
                            {{ auth()->check() ? 'Buka Dashboard' : 'Mulai Daftar Sekarang' }}
                        </a>
                        <a
                            href="#kelas"
                            class="rounded-lg border border-gray-200 bg-white px-6 py-3 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-200 dark:hover:bg-gray-700"
                        >
                            Jelajahi Kelas
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="rounded-2xl border border-gray-200 bg-gray-50 p-6 shadow-theme-sm dark:border-gray-800 dark:bg-gray-800/60">
                        <h2 class="text-base font-semibold text-gray-900 dark:text-white">Alur Pendaftaran 3 Tahap</h2>
                        <ol class="mt-4 space-y-4">
                            <li class="flex gap-3">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-500 text-xs font-semibold text-white">1</span>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">Registrasi & Verifikasi Akun</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Buat akun Student dan tunggu persetujuan Admin.</p>
                                </div>
                            </li>
                            <li class="flex gap-3">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-500 text-xs font-semibold text-white">2</span>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">Pilih & Verifikasi Kelas</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Daftar kelas aktif yang masih memiliki kuota tersedia.</p>
                                </div>
                            </li>
                            <li class="flex gap-3">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-brand-500 text-xs font-semibold text-white">3</span>
                                <div>
                                    <p class="text-sm font-medium text-gray-900 dark:text-white">Konfirmasi Pembayaran</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">Unggah bukti transfer sesuai harga kelas hingga dinyatakan lunas.</p>
                                </div>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>
        </section>

        {{-- Daftar Kelas Aktif --}}
        <section id="kelas" class="mx-auto max-w-(--breakpoint-xl) px-4 py-14 sm:px-6 lg:px-8">
            <div class="mb-8 flex flex-col justify-between gap-3 sm:flex-row sm:items-end">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Daftar Kelas Tersedia</h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Pilih kelas aktif sesuai jadwal dan kuota yang tersedia.</p>
                </div>
            </div>

            @if ($courses->isEmpty())
                <div class="rounded-2xl border border-gray-200 bg-white p-10 text-center text-sm text-gray-500 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
                    Belum ada kelas aktif yang tersedia saat ini.
                </div>
            @else
                <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                    @foreach ($courses as $course)
                        @php
                            $remaining = $course->remainingQuota();
                        @endphp
                        <article class="flex flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs transition hover:shadow-theme-md dark:border-gray-800 dark:bg-gray-900">
                            <div class="aspect-video w-full overflow-hidden bg-gray-100 dark:bg-gray-800">
                                @if ($course->thumbnail_path)
                                    <img
                                        src="{{ Storage::url($course->thumbnail_path) }}"
                                        alt="{{ $course->name }}"
                                        class="h-full w-full object-cover"
                                    >
                                @else
                                    <div class="flex h-full w-full items-center justify-center bg-brand-50 text-sm font-semibold text-brand-600 dark:bg-brand-500/10 dark:text-brand-400">
                                        {{ $course->name }}
                                    </div>
                                @endif
                            </div>

                            <div class="flex flex-1 flex-col p-5">
                                <div class="flex items-center justify-between gap-2">
                                    <x-status-badge :status="$course->status" />
                                    <span class="text-xs font-medium text-gray-500 dark:text-gray-400">
                                        Sisa Kuota: {{ $remaining }} / {{ $course->quota }}
                                    </span>
                                </div>

                                <h3 class="mt-3 text-lg font-semibold text-gray-900 dark:text-white">
                                    {{ $course->name }}
                                </h3>
                                <p class="mt-2 line-clamp-3 flex-1 text-sm text-gray-600 dark:text-gray-400">
                                    {{ $course->description }}
                                </p>

                                <div class="mt-4 space-y-1.5 border-t border-gray-100 pt-4 text-xs text-gray-500 dark:border-gray-800 dark:text-gray-400">
                                    <p><span class="font-medium text-gray-700 dark:text-gray-300">Jadwal:</span> {{ $course->schedule }}</p>
                                    <p class="text-base font-bold text-brand-600 dark:text-brand-400">
                                        Rp {{ number_format((float) $course->price, 0, ',', '.') }}
                                    </p>
                                </div>

                                <div class="mt-4">
                                    @auth
                                        @if (auth()->user()->isStudent() && Route::has('student.courses.show'))
                                            <a
                                                href="{{ route('student.courses.show', $course) }}"
                                                class="flex w-full items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600"
                                            >
                                                Lihat Detail Kelas
                                            </a>
                                        @elseif (auth()->user()->isStudent())
                                            <a
                                                href="{{ route('student.dashboard') }}"
                                                class="flex w-full items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600"
                                            >
                                                Ke Dashboard Student
                                            </a>
                                        @else
                                            <a
                                                href="{{ route('admin.dashboard') }}"
                                                class="flex w-full items-center justify-center rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800"
                                            >
                                                Kelola via Panel Admin
                                            </a>
                                        @endif
                                    @else
                                        <a
                                            href="{{ route('login') }}"
                                            class="flex w-full items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600"
                                        >
                                            Masuk untuk Mendaftar
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        {{-- Video Promosi --}}
        @if ($promoCourse)
            <section id="video-promosi" class="border-y border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
                <div class="mx-auto grid max-w-(--breakpoint-xl) grid-cols-1 items-center gap-8 px-4 py-14 sm:px-6 lg:grid-cols-12 lg:px-8">
                    <div class="lg:col-span-5">
                        <span class="text-xs font-semibold tracking-wider text-brand-500 uppercase">Video Promosi</span>
                        <h2 class="mt-2 text-2xl font-bold text-gray-900 dark:text-white">
                            Cuplikan Materi: {{ $promoCourse->name }}
                        </h2>
                        <p class="mt-3 text-sm leading-relaxed text-gray-600 dark:text-gray-400">
                            {{ $promoCourse->description }}
                        </p>
                        <p class="mt-4 text-xs text-gray-500 dark:text-gray-400">
                            Jadwal: {{ $promoCourse->schedule }}
                        </p>
                    </div>

                    <div class="lg:col-span-7">
                        <div class="aspect-video w-full overflow-hidden rounded-2xl border border-gray-200 bg-gray-950 shadow-theme-md dark:border-gray-800">
                            <iframe
                                src="{{ $promoCourse->video_url }}"
                                title="Video Promosi {{ $promoCourse->name }}"
                                class="h-full w-full"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                            ></iframe>
                        </div>
                    </div>
                </div>
            </section>
        @endif

        {{-- Pengumuman Terbaru --}}
        <section id="pengumuman" class="mx-auto max-w-(--breakpoint-xl) px-4 py-14 sm:px-6 lg:px-8">
            <div class="mb-8">
                <h2 class="text-2xl font-bold text-gray-900 dark:text-white">Pengumuman Terbaru</h2>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Informasi penting seputar jadwal pendaftaran dan verifikasi Kelasin.</p>
            </div>

            @if ($announcements->isEmpty())
                <div class="rounded-2xl border border-gray-200 bg-white p-8 text-center text-sm text-gray-500 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
                    Belum ada pengumuman terbaru.
                </div>
            @else
                <div class="grid grid-cols-1 gap-6 md:grid-cols-3">
                    @foreach ($announcements as $announcement)
                        <article class="flex flex-col overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                            @if ($announcement->image_path)
                                <div class="aspect-video w-full overflow-hidden bg-gray-100 dark:bg-gray-800">
                                    <img
                                        src="{{ Storage::url($announcement->image_path) }}"
                                        alt="{{ $announcement->title }}"
                                        class="h-full w-full object-cover"
                                    >
                                </div>
                            @endif

                            <div class="flex flex-1 flex-col p-5">
                                <span class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $announcement->created_at?->translatedFormat('d M Y') }}
                                </span>
                                <h3 class="mt-2 text-base font-semibold text-gray-900 dark:text-white">
                                    {{ $announcement->title }}
                                </h3>
                                <p class="mt-2 line-clamp-3 flex-1 text-sm text-gray-600 dark:text-gray-400">
                                    {{ $announcement->content }}
                                </p>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>

        <footer class="border-t border-gray-200 bg-white py-6 text-center text-xs text-gray-500 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
            &copy; {{ date('Y') }} Kelasin. Aplikasi Pendaftaran Kursus Online.
        </footer>
    </div>
@endsection
