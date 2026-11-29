@extends('layouts.app')

@section('title', 'Edit Pengumuman — Kelasin')
@section('page_title', 'Edit Pengumuman')

@section('content')
    <div class="mx-auto max-w-3xl space-y-6">
        <a href="{{ route('admin.announcements.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
            &larr; Kembali ke Daftar Pengumuman
        </a>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h1 class="mb-5 text-xl font-bold text-gray-900 dark:text-white">Edit Pengumuman</h1>

            <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                @include('admin.announcements._form', ['announcement' => $announcement])

                <div class="flex justify-end gap-3">
                    <a href="{{ route('admin.announcements.index') }}" class="rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                        Batal
                    </a>
                    <button type="submit" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600">
                        Perbarui Pengumuman
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
