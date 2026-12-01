@extends('layouts.app')

@section('title', 'Pengumuman | Kelasin')
@section('page_title', 'Pengumuman')

@section('content')
    <div class="student-announcements space-y-6">
        <div>
            <h1 class="text-xl font-semibold text-gray-900 dark:text-white">Pengumuman Kelasin</h1>
        </div>

        @if ($announcements->isEmpty())
            <div class="rounded-xl border border-gray-200 bg-white p-10 text-center text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
                Belum ada pengumuman saat ini.
            </div>
        @else
            <div class="divide-y divide-gray-200 rounded-xl border border-gray-200 bg-white dark:divide-gray-800 dark:border-gray-800 dark:bg-gray-900">
                @foreach ($announcements as $announcement)
                    <article class="flex flex-col gap-5 p-6 sm:flex-row sm:items-start">
                        <div class="announcement-image" style="background-image: url('{{ asset('images/z.jpg') }}')">
                            @if ($announcement->image_path)
                                <img src="{{ Storage::url($announcement->image_path) }}" alt="{{ $announcement->title }}" loading="lazy" decoding="async">
                            @endif
                        </div>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2 text-xs text-gray-600 dark:text-gray-400">
                                <svg aria-hidden="true" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M8 3v4m8-4v4M3 11h18M8 15h2"/></svg>
                                <time datetime="{{ $announcement->created_at?->toIso8601String() }}" class="tabular-nums">{{ $announcement->created_at?->translatedFormat('d M Y, H:i') }}</time>
                                <span aria-hidden="true">&bull;</span>
                                <span class="announcement-author">Oleh {{ $announcement->admin?->name ?? 'Administrator Kelasin' }}</span>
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