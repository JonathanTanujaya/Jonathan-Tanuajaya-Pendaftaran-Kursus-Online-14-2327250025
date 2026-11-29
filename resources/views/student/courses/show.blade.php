@extends('layouts.app')

@section('title', $course->name . ' | Kelasin')
@section('page_title', 'Detail Kelas')

@section('content')
    @php
        $user = auth()->user();
        $remaining = $course->remainingQuota();
        $isActive = $course->status === \App\Enums\CourseStatus::ACTIVE;
    @endphp

    <div class="mx-auto max-w-4xl space-y-6">
        <a href="{{ route('student.courses.index') }}" class="inline-flex min-h-10 items-center gap-2 text-sm text-gray-600 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200">
            <svg width="16" height="16" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Daftar Kelas
        </a>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            @if ($course->thumbnail_path)
                <div class="aspect-video w-full overflow-hidden bg-gray-100 dark:bg-gray-800">
                    <img src="{{ Storage::url($course->thumbnail_path) }}" alt="{{ $course->name }}" loading="lazy" class="h-full w-full object-cover">
                </div>
            @endif

            <div class="space-y-6 p-6">
                <div class="flex flex-col justify-between gap-4 border-b border-gray-100 pb-5 sm:flex-row sm:items-start dark:border-gray-800">
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <x-status-badge :status="$course->status" />
                            <span class="text-xs font-medium tabular-nums {{ $remaining > 0 ? 'text-gray-600 dark:text-gray-400' : 'text-error-700 dark:text-error-400' }}">
                                Sisa Kuota: {{ $remaining }} / {{ $course->quota }} kursi
                            </span>
                        </div>
                        <h1 class="mt-3 text-2xl font-semibold text-gray-900 dark:text-white">{{ $course->name }}</h1>
                        <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Jadwal: {{ $course->schedule }}</p>
                    </div>

                    <div class="sm:text-right">
                        <p class="text-xs text-gray-600 dark:text-gray-400">Biaya Kelas</p>
                        <p class="text-2xl font-semibold text-brand-600 tabular-nums dark:text-brand-400">
                            Rp {{ number_format((float) $course->price, 0, ',', '.') }}
                        </p>
                    </div>
                </div>

                <div>
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white">Deskripsi Kelas</h2>
                    <p class="mt-2 text-sm leading-relaxed text-gray-600 dark:text-gray-300">{{ $course->description }}</p>
                </div>

                @if ($course->video_url)
                    <div>
                        <h2 class="mb-3 text-sm font-semibold text-gray-900 dark:text-white">Video Pengenalan Kelas</h2>
                        <div class="aspect-video w-full overflow-hidden rounded-lg border border-gray-200 bg-gray-950 dark:border-gray-800">
                            <iframe
                                src="{{ $course->video_url }}"
                                title="Video {{ $course->name }}"
                                loading="lazy"
                                class="h-full w-full"
                                allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                allowfullscreen
                            ></iframe>
                        </div>
                    </div>
                @endif

                <div class="border-t border-gray-100 pt-5 dark:border-gray-800">
                    @if (! $user->isApproved())
                        <div class="rounded-lg border border-warning-100 bg-warning-50 p-4 text-sm text-warning-700 dark:border-warning-500/20 dark:bg-warning-500/10 dark:text-warning-500">
                            Akun Anda belum disetujui Admin.
                            <a href="{{ route('student.account-status') }}" class="font-semibold underline">Lihat Status Akun &rarr;</a>
                        </div>
                    @elseif ($enrollment)
                        <div class="space-y-4">
                            <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-800 dark:bg-gray-800/60">
                                <div>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">Status Pendaftaran Anda</p>
                                    <div class="mt-1">
                                        <x-status-badge :status="$enrollment->status" />
                                    </div>
                                </div>

                                @if ($enrollment->status === \App\Enums\VerificationStatus::APPROVED && Route::has('student.enrollments.index'))
                                    <a href="{{ route('student.enrollments.index') }}" class="inline-flex min-h-11 items-center rounded-lg bg-brand-600 px-4 py-2 text-sm font-medium text-white transition-colors hover:bg-brand-700">
                                        Lihat Pendaftaran Saya
                                    </a>
                                @endif
                            </div>

                            @if ($enrollment->status === \App\Enums\VerificationStatus::REJECTED)
                                <div class="rounded-lg border border-error-100 bg-error-50 p-4 text-sm text-error-700 dark:border-error-500/20 dark:bg-error-500/10 dark:text-error-400">
                                    <p class="font-semibold">Pendaftaran Ditolak</p>
                                    <p class="mt-1">Alasan: {{ $enrollment->rejection_reason ?: 'Tidak ada catatan.' }}</p>
                                </div>

                                @if ($isActive && $remaining > 0)
                                    <form method="POST" action="{{ route('student.enrollments.reapply', $enrollment) }}" x-data="{ submitting: false }" @submit="submitting = true">
                                        @csrf
                                        <button type="submit" :disabled="submitting" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-brand-700 disabled:opacity-60">
                                            <span x-text="submitting ? 'Mengirim...' : 'Ajukan Ulang Pendaftaran'">Ajukan Ulang Pendaftaran</span>
                                        </button>
                                    </form>
                                @else
                                    <p class="text-sm text-error-700 dark:text-error-400">
                                        {{ ! $isActive ? 'Kelas sedang nonaktif.' : 'Kuota kelas sudah penuh.' }}
                                    </p>
                                @endif
                            @endif
                        </div>
                    @elseif (! $isActive)
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4 text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-800 dark:text-gray-300">
                            Kelas ini sedang nonaktif dan tidak menerima pendaftaran baru.
                        </div>
                    @elseif ($remaining <= 0)
                        <div class="rounded-lg border border-error-100 bg-error-50 p-4 text-sm text-error-700 dark:border-error-500/20 dark:bg-error-500/10 dark:text-error-400">
                            Kuota kelas sudah penuh.
                        </div>
                    @else
                        <form method="POST" action="{{ route('student.enrollments.store', $course) }}" x-data="{ submitting: false }" @submit="submitting = true">
                            @csrf
                            <button
                                type="submit"
                                :disabled="submitting"
                                class="inline-flex min-h-11 items-center justify-center rounded-lg bg-brand-600 px-6 py-3 text-sm font-medium text-white transition-colors hover:bg-brand-700 disabled:opacity-60"
                            >
                                <span x-text="submitting ? 'Mendaftar...' : 'Daftar Kelas Ini'">Daftar Kelas Ini</span>
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection