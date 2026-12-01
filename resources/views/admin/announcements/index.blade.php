@extends('layouts.app')

@section('title', 'Kelola Pengumuman | Kelasin')
@section('page_title', 'Kelola Pengumuman')

@section('content')
    <div class="admin-announcements space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-semibold text-gray-900 dark:text-white">Daftar Pengumuman</h1>
            </div>

            <a href="{{ route('admin.announcements.create') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-brand-700">
                <span aria-hidden="true" class="announcement-plus">+</span> Buat Pengumuman
            </a>
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                    <thead class="bg-gray-50 dark:bg-gray-800/60">
                        <tr class="text-left text-xs font-medium text-gray-600 dark:text-gray-300">
                            <th class="px-5 py-3.5">Pengumuman</th>
                            <th class="px-5 py-3.5">Gambar</th>
                            <th class="px-5 py-3.5">Pembuat</th>
                            <th class="px-5 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($announcements as $announcement)
                            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                                <td class="max-w-md px-5 py-4">
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $announcement->title }}</p>
                                    <p class="mt-1 line-clamp-3 text-xs text-gray-600 dark:text-gray-400">{{ $announcement->content }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <img src="{{ $announcement->image_path ? Storage::url($announcement->image_path) : asset('images/announcements/z.jpg') }}" alt="{{ $announcement->title }}" loading="lazy" decoding="async" class="admin-announcement-thumbnail">
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-gray-600 dark:text-gray-300">{{ $announcement->admin->name }}</td>
                                <td class="px-5 py-4 whitespace-nowrap text-xs text-gray-600 tabular-nums dark:text-gray-400">
                                    {{ $announcement->created_at?->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.announcements.edit', $announcement) }}" aria-label="Edit pengumuman: {{ $announcement->title }}" title="Edit pengumuman" class="announcement-edit inline-flex min-h-11 items-center rounded-lg border border-gray-200 px-3.5 py-2 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-50 sm:min-h-10 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                                            <svg aria-hidden="true" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="m16 3 5 5M4 16 16 4a3.5 3.5 0 0 1 5 5L9 21l-6 1 1-6Z"/></svg>
                                        </a>

                                        <form
                                            method="POST"
                                            action="{{ route('admin.announcements.destroy', $announcement) }}"
                                            data-confirm="Pengumuman ini akan dihapus permanen beserta lampiran gambarnya."
                                            data-confirm-title="Hapus Pengumuman?"
                                            data-confirm-button="Ya, Hapus"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" aria-label="Hapus pengumuman: {{ $announcement->title }}" title="Hapus pengumuman" class="announcement-delete inline-flex min-h-11 items-center rounded-lg bg-error-600 px-3.5 py-2 text-xs font-medium text-white transition-colors hover:bg-error-700 sm:min-h-10">
                                                <svg aria-hidden="true" width="21" height="21" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7"/></svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-sm text-gray-600 dark:text-gray-400">
                                    Belum ada pengumuman.
                                    <a href="{{ route('admin.announcements.create') }}" class="ml-1 font-medium text-brand-600 hover:underline dark:text-brand-400">Buat pengumuman pertama</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($announcements->hasPages())
                <div class="border-t border-gray-100 px-5 py-4 dark:border-gray-800">
                    {{ $announcements->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection