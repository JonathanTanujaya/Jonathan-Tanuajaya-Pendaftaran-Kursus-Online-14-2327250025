@extends('layouts.app')

@section('title', 'Pengumuman | Kelasin')
@section('page_title', 'Pengumuman')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <div>
            <h1 class="text-xl font-semibold text-gray-900 dark:text-white">Pengumuman Kelasin</h1>
            <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Informasi terbaru untuk seluruh calon peserta dan peserta kursus</p>
        </div>

        @if ($announcements->isEmpty())
            <div class="rounded-xl border border-gray-200 bg-white p-10 text-center text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
                Belum ada pengumuman saat ini.
            </div>
        @else
            <div class="divide-y divide-gray-200 rounded-xl border border-gray-200 bg-white dark:divide-gray-800 dark:border-gray-800 dark:bg-gray-900">
                @foreach ($announcements as $announcement)
                    <article class="flex flex-col gap-5 p-6 sm:flex-row sm:items-start">
                        @if ($announcement->image_path)
                            <div class="aspect-video w-full shrink-0 overflow-hidden rounded-lg bg-gray-100 sm:w-56 dark:bg-gray-800">
                                <img src="{{ Storage::url($announcement->image_path) }}" alt="{{ $announcement->title }}" loading="lazy" class="h-full w-full object-cover">
                            </div>
                        @endif

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2 text-xs text-gray-600 dark:text-gray-400">
                                <span class="tabular-nums">{{ $announcement->created_at?->translatedFormat('d M Y, H:i') }}</span>
                                <span aria-hidden="true">&bull;</span>
                                <span>Oleh {{ $announcement->admin->name }}</span>
                            </div>

                            <h2 class="mt-2 text-lg font-semibold text-gray-900 dark:text-white">
                                {{ $announcement->title }}
                            </h2>

                            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-gray-600 dark:text-gray-300">{{ $announcement->content }}</p>
                        </div>
                    </article>
                @endforeach
            </div>

            @if ($announcements->hasPages())
                <div>{{ $announcements->links() }}</div>
            @endif
        @endif
    </div>
@endsection