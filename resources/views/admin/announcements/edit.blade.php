@extends('layouts.app')

@section('title', 'Edit Pengumuman | Kelasin')
@section('page_title', 'Edit Pengumuman')

@section('content')
    <div class="announcement-editor space-y-6">
        <a href="{{ route('admin.announcements.index') }}" class="inline-flex min-h-10 items-center gap-2 text-sm text-gray-600 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200">
            <svg width="16" height="16" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Daftar Pengumuman
        </a>

        <div class="announcement-editor-main">
            <h1 class="mb-5 text-xl font-semibold text-gray-900 dark:text-white">Edit Pengumuman</h1>

            <form method="POST" action="{{ route('admin.announcements.update', $announcement) }}" enctype="multipart/form-data" class="space-y-6" x-data="{ submitting: false }" @submit="submitting = true">
                @csrf
                @method('PUT')
                @include('admin.announcements._form', ['announcement' => $announcement])

            </form>
        </div>
    </div>
@endsection