@extends('layouts.app')

@section('title', 'Pengumuman — Kelasin')
@section('page_title', 'Pengumuman')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <div>
            <h1 class="text-xl font-bold text-gray-900 dark:text-white">Pengumuman Kelasin</h1>
            <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Informasi terbaru untuk seluruh calon peserta dan peserta kursus.</p>
        </div>

        @if ($announcements->isEmpty())
            <div class="rounded-2xl border border-gray-200 bg-white p-10 text-center text-sm text-gray-500 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
                Belum ada pengumuman saat ini.
            </div>
        @else
            <div class="space-y-5">
                @foreach ($announcements as $announcement)
                    <article class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                        @if ($announcement->image_path)
                            <div class="aspect-video max-h-72 w-full overflow-hidden bg-gray-100 dark:bg-gray-800">
                                <img src="{{ Storage::url($announcement->image_path) }}" alt="{{ $announcement->title }}" class="h-full w-full object-cover">
                            </div>
                        @endif

                        <div class="p-6">
                            <div class="flex flex-wrap items-center gap-2 text-xs text-gray-500 dark:text-gray-400">
                                <span>{{ $announcement->created_at?->translatedFormat('d M Y, H:i') }}</span>
                                <span>•</span>
                                <span>Oleh {{ $announcement->admin->name }}</span>
                            </div>

                            <h2 class="mt-2 text-lg font-bold text-gray-900 dark:text-white">
                                {{ $announcement->title }}
                            </h2>

                            <p class="mt-3 whitespace-pre-line text-sm leading-relaxed text-gray-600 dark:text-gray-300">{{ $announcement->content }}</p>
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
