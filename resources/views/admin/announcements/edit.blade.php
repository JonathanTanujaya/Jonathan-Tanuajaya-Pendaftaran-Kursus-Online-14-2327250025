@extends('layouts.app')

@section('title', 'Edit Pengumuman | Kelasin')
@section('page_title', 'Edit Pengumuman')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <a href="{{ route('admin.announcements.index') }}" class="inline-flex min-h-10 items-center gap-2 text-sm text-gray-600 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200">
            <svg width="16" height="16" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Daftar Pengumuman
        </a>

        <div class="rounded-xl border border-gray-200 bg-white p-6 dark:border-gray-800 dark:bg-gray-900">
            <h1 class="mb-5 text-xl font-semibold text-gray-900 dark:text-white">Edit Pengumuman</h1>

            <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" enctype="multipart/form-data" class="space-y-6" x-data="{ submitting: false }" @submit="submitting = true">
                @csrf
                @method('PUT')
                @include('admin.announcements._form', ['announcement' => $announcement])

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.announcements.index') }}" class="inline-flex min-h-11 items-center rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                        Batal
                    </a>
                    <button
                        type="submit"
                        :disabled="submitting"
                        class="inline-flex min-h-11 items-center rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-brand-700 disabled:opacity-60"
                    >
                        <span x-text="submitting ? 'Menyimpan...' : 'Perbarui Pengumuman'">Perbarui Pengumuman</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection