@extends('layouts.guest')

@section('title', 'Kelasin | Mulai Belajar, Tingkatkan Kemampuanmu')

@section('content')
    @php
        $startUrl = auth()->check()
            ? (auth()->user()->isAdmin() ? route('admin.dashboard') : route('student.dashboard'))
            : route('register');
        $startLabel = auth()->check() ? 'Buka Dashboard' : 'Daftar Sekarang';
    @endphp
    <div class="kelasin-landing" x-data="{ mobileNavOpen: false }" @keydown.escape.window="mobileNavOpen = false">
        <header class="sticky top-0 z-30 border-b border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="mx-auto flex h-16 max-w-[1280px] items-center justify-between px-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') }}" class="flex items-center rounded-lg" aria-label="Kelasin, halaman beranda">
                    <img src="{{ asset('images/logo.png') }}" alt="Kelasin" class="h-8 w-auto dark:rounded-lg dark:bg-white/95 dark:px-2 dark:py-1">
                </a>

                <nav aria-label="Navigasi beranda" class="hidden items-center gap-6 text-sm font-medium text-gray-600 md:flex dark:text-gray-300">
                    <a href="#beranda" class="transition-colors hover:text-gray-900 dark:hover:text-white">Beranda</a>
                    <a href="#kelas" class="transition-colors hover:text-gray-900 dark:hover:text-white">Daftar Kelas</a>
                    @if ($promoCourse)
                        <a href="#video-promosi" class="transition-colors hover:text-gray-900 dark:hover:text-white">Video Promosi</a>
                    @endif
                    <a href="#pengumuman" class="transition-colors hover:text-gray-900 dark:hover:text-white">Pengumuman</a>
                </nav>

                <div class="flex items-center gap-2">
                    <button
                        type="button"
                        @click="$store.theme.toggle()"
                        aria-label="Ubah tema"
                        class="inline-flex size-11 items-center justify-center rounded-lg border border-gray-200 text-gray-600 transition-colors hover:bg-gray-100 sm:size-10 dark:border-gray-800 dark:text-gray-300 dark:hover:bg-gray-800"
                    >
                        <svg x-show="$store.theme.theme === 'dark'" width="18" height="18" class="size-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true" x-cloak>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364 6.364-1.414-1.414M7.05 7.05 5.636 5.636m12.728 0-1.414 1.414M7.05 16.95l-1.414 1.414M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z" />
                        </svg>
                        <svg x-show="$store.theme.theme !== 'dark'" width="18" height="18" class="size-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" />
                        </svg>
                    </button>

                    @auth
                        <a
                            href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('student.dashboard') }}"
                            class="inline-flex min-h-10 items-center rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-brand-700"
                        >
                            Dashboard
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="hidden min-h-10 items-center rounded-lg px-3 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-100 sm:inline-flex dark:text-gray-200 dark:hover:bg-gray-800"
                        >
                            Masuk
                        </a>
                        <a
                            href="{{ route('register') }}"
                            class="inline-flex min-h-10 items-center rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-brand-700"
                        >
                            Daftar
                        </a>
                    @endauth

                    <button
                        type="button"
                        @click="mobileNavOpen = !mobileNavOpen"
                        :aria-expanded="mobileNavOpen"
                        aria-label="Buka menu navigasi"
                        class="inline-flex size-11 items-center justify-center rounded-lg border border-gray-200 text-gray-600 transition-colors hover:bg-gray-100 md:hidden dark:border-gray-800 dark:text-gray-300 dark:hover:bg-gray-800"
                    >
                        <svg x-show="!mobileNavOpen" width="20" height="20" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                        <svg x-show="mobileNavOpen" width="20" height="20" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true" x-cloak>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <div x-show="mobileNavOpen" x-transition x-cloak class="border-t border-gray-200 bg-white px-4 py-3 md:hidden dark:border-gray-800 dark:bg-gray-900">
                <nav aria-label="Navigasi mobile" class="flex flex-col gap-1 text-sm font-medium text-gray-700 dark:text-gray-200">
                    <a href="#beranda" @click="mobileNavOpen = false" class="flex min-h-11 items-center rounded-lg px-3 hover:bg-gray-100 dark:hover:bg-gray-800">Beranda</a>
                    <a href="#kelas" @click="mobileNavOpen = false" class="flex min-h-11 items-center rounded-lg px-3 hover:bg-gray-100 dark:hover:bg-gray-800">Daftar Kelas</a>
                    @if ($promoCourse)
                        <a href="#video-promosi" @click="mobileNavOpen = false" class="flex min-h-11 items-center rounded-lg px-3 hover:bg-gray-100 dark:hover:bg-gray-800">Video Promosi</a>
                    @endif
                    <a href="#pengumuman" @click="mobileNavOpen = false" class="flex min-h-11 items-center rounded-lg px-3 hover:bg-gray-100 dark:hover:bg-gray-800">Pengumuman</a>
                    @guest
                        <a href="{{ route('login') }}" class="flex min-h-11 items-center rounded-lg px-3 text-brand-600 hover:bg-gray-100 sm:hidden dark:text-brand-400 dark:hover:bg-gray-800">Masuk ke Akun</a>
                    @endguest
                </nav>
            </div>
        </header>


        <section id="beranda" class="landing-container landing-hero">
            <div class="landing-hero-copy">
                <h1>Mulai Belajar,<br>Tingkatkan<br>Kemampuanmu.</h1>
                <p>Temukan kelas sesuai minatmu dan kembangkan keterampilan bersama Kelasin.</p>
                <div class="landing-actions">
                    <a href="#kelas" class="landing-button">Jelajahi Kelas <span aria-hidden="true">&rarr;</span></a>
                    <a href="{{ $startUrl }}" class="landing-text-link">{{ $startLabel }}</a>
                </div>
                <p class="landing-hero-note">Dari rasa ingin tahu, jadi kemampuan baru.</p>
            </div>
            <x-landing-media
                class="landing-hero-image"
                :src="asset('images/landing/4.jpg')"
                
                alt="Peserta sedang mengikuti kursus online melalui laptop di Kelasin"
                loading="eager"
            />
        </section>

        <section class="landing-container landing-highlights" aria-label="Informasi kelas dan pendaftaran">
            <div class="landing-highlight landing-lilac">
                <img class="landing-highlight-art" src="{{ asset('images/landing/buku.png') }}" alt="" loading="lazy" decoding="async">
                <strong>{{ $courses->count() }}</strong>
                <h2>Kelas untuk dijelajahi</h2>
                <p>Temukan materi yang sesuai dengan minatmu.</p>
            </div>
            <div class="landing-highlight landing-peach">
                <img class="landing-highlight-art" src="{{ asset('images/landing/kursi.png') }}" alt="" loading="lazy" decoding="async">
                <strong>{{ $courses->sum(fn ($course) => $course->remainingQuota()) }}</strong>
                <h2>Kursi tersedia</h2>
                <p>Kuota diperbarui saat pendaftaran disetujui.</p>
            </div>
            <div class="landing-highlight landing-blue">
                <img class="landing-highlight-art" src="{{ asset('images/landing/tasklist.png') }}" alt="" loading="lazy" decoding="async">
                <strong>3 tahap</strong>
                <h2>Pendaftaran yang jelas</h2>
                <p>Verifikasi akun, pendaftaran kelas, lalu pembayaran.</p>
            </div>
        </section>

        <section id="kelas" class="landing-container landing-section landing-class-section">
            <div class="landing-section-heading">
                <h2>Temukan Kelas Pilihanmu</h2>
                <p>Kenali materinya, sesuaikan jadwalnya, dan mulai langkah belajarmu.</p>
            </div>
            <div class="landing-carousel" role="region" aria-label="Pilihan kelas" data-course-carousel>
            <div class="landing-carousel-stage" tabindex="0" aria-label="Daftar kelas, geser horizontal untuk menjelajahi">
            <div class="landing-marquee-track">
            <div class="landing-courses" id="landing-course-list">
                @php
                    $courseImages = collect([
                        'images/courses/a.jpg',
                        'images/courses/b.jpg',
                        'images/courses/c.jpg',
                        'images/courses/d.jpg',
                        'images/courses/e.png',
                    ])->shuffle()->values();
                @endphp
                @forelse ($courses as $course)
                    <article class="landing-course">
                        <x-landing-media
                            class="landing-course-image"
                            :src="asset($courseImages[$loop->index % $courseImages->count()])"
                            :alt="$course->name"
                        />
                        <div class="landing-course-body">
                            <h3>{{ $course->name }}</h3>
                            <x-course-level-badge :level="$course->level" />
                            <p class="landing-course-description">{{ Str::limit($course->description, 120) }}</p>
                            <dl class="landing-course-details">
                                <div><dt>Jadwal</dt><dd>{{ $course->schedule }}</dd></div>
                                <div><dt>Kuota</dt><dd>{{ $course->remainingQuota() }} kursi tersedia</dd></div>
                            </dl>
                            <div class="landing-course-bottom">
                                <span class="landing-price">Rp {{ number_format((float) $course->price, 0, ',', '.') }}</span>
                                @auth
                                    <a class="landing-text-link" href="{{ auth()->user()->isStudent() ? route('student.courses.show', $course) : route('admin.dashboard') }}">{{ auth()->user()->isStudent() ? 'Lihat Kelas' : 'Panel Admin' }}<span class="sr-only">: {{ $course->name }}</span></a>
                                @else
                                    <a class="landing-text-link" href="{{ route('login') }}">Masuk untuk Mendaftar<span class="sr-only">: {{ $course->name }}</span></a>
                                @endauth
                            </div>
                        </div>
                    </article>
                @empty
                    <p class="landing-empty">Belum ada kelas aktif yang tersedia saat ini.</p>
                @endforelse
            </div>
            </div>
            </div>
            <span data-marquee-pause hidden></span>
            </div>
        </section>

        <section class="landing-container landing-process landing-section">
            <div class="landing-process-intro">
                <span class="process-label">Cara Pendaftaran</span>
                <h2>Langkah kecil.<br><span class="process-heading-accent">Kesempatan baru.</span></h2>
                <p>Ikuti tiga tahap berikut untuk memulai. Status setiap pengajuan dapat kamu lihat di dashboard.</p>
                <img class="process-image" src="{{ asset('images/landing/1.png') }}" alt="Peserta belajar menggunakan laptop" loading="lazy" decoding="async">
            </div>
            <ol class="landing-steps">
                <li><span class="process-number" aria-hidden="true">01</span><span class="process-icon" aria-hidden="true"><svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="7" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2H4Z"/></svg></span><div class="process-step-copy"><h3>Registrasi dan Verifikasi Akun</h3><p>Buat akun peserta dan tunggu verifikasi admin sebelum mendaftar kelas.</p></div></li>
                <li><span class="process-number" aria-hidden="true">02</span><span class="process-icon" aria-hidden="true"><svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3 10 5-10 5L2 8l10-5Zm-10 9 10 5 10-5M2 16l10 5 10-5"/></svg></span><div class="process-step-copy"><h3>Pilih dan Daftar Kelas</h3><p>Temukan kelas yang kamu minati. Kursi ditetapkan setelah pendaftaran disetujui.</p></div></li>
                <li><span class="process-number" aria-hidden="true">03</span><span class="process-icon" aria-hidden="true"><svg width="42" height="42" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="4" width="20" height="16" rx="2"/><path d="M2 9h20M6 15h3m2 0h2"/></svg></span><div class="process-step-copy"><h3>Pembayaran dan Konfirmasi</h3><p>Lakukan pembayaran sesuai harga kelas, lalu unggah bukti transfer untuk diverifikasi.</p></div></li>
            </ol>
        </section>

        @if ($promoCourse)
            <section id="video-promosi" class="landing-container landing-section">
                <div class="landing-feature">
                    <div class="landing-video">
                        <iframe src="{{ $promoCourse->video_url }}" title="Video Promosi {{ $promoCourse->name }}" loading="lazy" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                    <div class="landing-feature-copy">
                        <span class="landing-preview-label">Preview Materi</span>
                        <h2>Kenali Materi Sebelum Mendaftar</h2>
                        <p>Tonton cuplikan materi untuk mengenal apa yang akan kamu pelajari sebelum memilih kelas.</p>
                        <p class="landing-feature-schedule">
                            <svg aria-hidden="true" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M16 3v4M8 3v4M3 11h18M8 15h2m4 0h2m-8 3h2"/></svg>
                            <span>{{ $promoCourse->schedule }}</span>
                        </p>
                        <a href="#kelas" class="landing-preview-button">
                            <svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linejoin="round"><path d="m8 4 12 8-12 8V4Z"/></svg>
                            Lihat Pilihan Kelas
                        </a>
                    </div>
                </div>
            </section>
        @endif

        <section id="pengumuman" class="landing-container landing-section">
            <div class="landing-section-heading landing-heading-left">
                <h2>Kabar Terbaru dari Kelasin</h2>
                <p>Informasi pendaftaran, jadwal, dan kegiatan yang perlu kamu tahu.</p>
            </div>
            <div class="landing-news">
                @forelse ($announcements as $announcement)
                    <article>
                        <x-landing-media
                            class="landing-news-image"
                            :src="$announcement->image_path ? Storage::url($announcement->image_path) : null"
                            :alt="$announcement->title"
                        />
                        <time datetime="{{ $announcement->created_at?->toDateString() }}">{{ $announcement->created_at?->translatedFormat('d M Y') }}</time>
                        <h3>{{ $announcement->title }}</h3>
                        <p>{{ Str::limit($announcement->content, 210) }}</p>
                    </article>
                @empty
                    <p class="landing-empty">Belum ada pengumuman terbaru.</p>
                @endforelse
            </div>
        </section>

        <section class="landing-container landing-section">
            <div class="landing-final">
                <div>
                    <h2>Siap Memulai Perjalanan Belajarmu?</h2>
                    <p>Pilih kelas yang sesuai dengan minatmu dan mulai tingkatkan kemampuan bersama Kelasin.</p>
                    <a href="{{ $startUrl }}" class="landing-button">{{ $startLabel }}</a>
                </div>
                <x-landing-media class="landing-final-image" :src="asset('images/landing/5.png')" alt="Peserta belajar dengan laptop di Kelasin" />
            </div>
        </section>

        <footer class="landing-container landing-footer">
            <div class="landing-footer-top">
                <div><a href="{{ route('home') }}" class="landing-logo inline-block" aria-label="Kelasin, halaman beranda"><img src="{{ asset('images/logo.png') }}" alt="Kelasin" class="h-8 w-auto dark:rounded-lg dark:bg-white/95 dark:px-2 dark:py-1"></a><p>Tempat menemukan kelas<br>dan memulai kemampuan baru.</p></div>
                <nav aria-label="Navigasi footer"><a href="#beranda">Beranda</a><a href="#kelas">Daftar Kelas</a>@if ($promoCourse)<a href="#video-promosi">Video Promosi</a>@endif<a href="#pengumuman">Pengumuman</a></nav>
            </div>
            <p class="landing-copyright">&copy; {{ date('Y') }} Kelasin. Aplikasi Pendaftaran Kursus Online.</p>
        </footer>
    </div>
@endsection
