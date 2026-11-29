@extends('layouts.app')

@section('title', 'Kelola Pengumuman — Kelasin')
@section('page_title', 'Kelola Pengumuman')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-bold text-gray-900 dark:text-white">Daftar Pengumuman</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Buat, ubah, dan hapus pengumuman untuk peserta Kelasin.</p>
            </div>

            <a href="{{ route('admin.announcements.create') }}" class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600">
                + Buat Pengumuman
            </a>
        </div>

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                    <thead class="bg-gray-50 dark:bg-gray-800/60">
                        <tr class="text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-400">
                            <th class="px-5 py-3.5">Pengumuman</th>
                            <th class="px-5 py-3.5">Gambar</th>
                            <th class="px-5 py-3.5">Pembuat</th>
                            <th class="px-5 py-3.5">Tanggal</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($announcements as $announcement)
                            <tr>
                                <td class="max-w-md px-5 py-4">
                                    <p class="font-semibold text-gray-900 dark:text-white">{{ $announcement->title }}</p>
                                    <p class="mt-1 line-clamp-2 text-xs text-gray-500 dark:text-gray-400">{{ $announcement->content }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($announcement->image_path)
                                        <img src="{{ Storage::url($announcement->image_path) }}" alt="{{ $announcement->title }}" class="h-12 w-20 rounded-lg object-cover">
                                    @else
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-gray-600 dark:text-gray-300">{{ $announcement->admin->name }}</td>
                                <td class="px-5 py-4 text-xs text-gray-500 dark:text-gray-400">
                                    {{ $announcement->created_at?->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.announcements.edit', $announcement) }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                                            Edit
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
                                            <button type="submit" class="rounded-lg bg-error-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-error-700">
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Belum ada pengumuman.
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
