@extends('layouts.app')

@section('title', 'Daftar Kelas | Kelasin')
@section('page_title', 'Daftar Kelas')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-semibold text-gray-900 dark:text-white">Katalog Kelas Aktif</h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Lihat detail kelas, jadwal, harga, dan sisa kuota yang tersedia</p>
            </div>
        </div>

        @if (! auth()->user()->isApproved())
            <div class="rounded-lg border border-warning-100 bg-warning-50 p-4 text-sm text-warning-700 dark:border-warning-500/20 dark:bg-warning-500/10 dark:text-warning-500">
                Akun Anda belum disetujui Admin. Anda dapat melihat daftar kelas, namun pendaftaran hanya tersedia setelah akun berstatus <strong>Disetujui</strong>.
            </div>
        @endif

        @if ($courses->isEmpty())
            <div class="rounded-xl border border-gray-200 bg-white p-10 text-center text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
                Belum ada kelas aktif saat ini.
            </div>
        @else
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($courses as $course)
                    @php
                        $remaining = $course->remainingQuota();
                        $enrollment = $userEnrollments->get($course->id);
                    @endphp
                    <article class="flex flex-col overflow-hidden rounded-xl border border-gray-200 bg-white transition-colors hover:border-gray-300 dark:border-gray-800 dark:bg-gray-900 dark:hover:border-gray-700">
                        <div class="aspect-video w-full overflow-hidden bg-gray-100 dark:bg-gray-800">
                            @if ($course->thumbnail_path)
                                <img src="{{ Storage::url($course->thumbnail_path) }}" alt="{{ $course->name }}" loading="lazy" class="h-full w-full object-cover">
                            @else
                                <div class="flex h-full w-full items-center justify-center bg-gray-100 text-xs font-medium text-gray-600 dark:bg-gray-800 dark:text-gray-400">
                                    Thumbnail kelas belum tersedia
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-1 flex-col p-5">
                            <div class="flex items-start justify-between gap-3">
                                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">{{ $course->name }}</h2>
                                <span class="shrink-0 text-xs font-medium tabular-nums {{ $remaining > 0 ? 'text-gray-600 dark:text-gray-400' : 'text-error-700 dark:text-error-400' }}">
                                    {{ $remaining }} / {{ $course->quota }} kursi
                                </span>
                            </div>

                            <p class="mt-2 line-clamp-3 flex-1 text-sm text-gray-600 dark:text-gray-400">{{ $course->description }}</p>

                            <div class="mt-4 space-y-1 border-t border-gray-100 pt-4 text-xs text-gray-600 dark:border-gray-800 dark:text-gray-400">
                                <p><span class="font-medium text-gray-700 dark:text-gray-300">Jadwal:</span> {{ $course->schedule }}</p>
                                <p class="text-base font-semibold text-brand-600 tabular-nums dark:text-brand-400">
                                    Rp {{ number_format((float) $course->price, 0, ',', '.') }}
                                </p>
                            </div>

                            @if ($enrollment)
                                <div class="mt-3 flex items-center justify-between rounded-lg bg-gray-50 px-3 py-2 text-xs dark:bg-gray-800">
                                    <span class="text-gray-600 dark:text-gray-300">Status Pendaftaran</span>
                                    <x-status-badge :status="$enrollment->status" />
                                </div>
                            @endif

                            <a
                                href="{{ route('student.courses.show', $course) }}"
                                class="mt-4 flex min-h-11 w-full items-center justify-center rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-brand-700"
                            >
                                Lihat Detail
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($courses->hasPages())
                <div>{{ $courses->links() }}</div>
            @endif
        @endif
    </div>
@endsection