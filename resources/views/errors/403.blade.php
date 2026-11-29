@extends('layouts.guest')

@section('title', '403 — Akses Ditolak')

@section('content')
    <div class="flex min-h-screen flex-col items-center justify-center px-6 py-12 text-center">
        <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-8 shadow-theme-sm dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm font-semibold tracking-wider text-error-500 uppercase">Error 403</p>
            <h1 class="mt-2 text-4xl font-bold text-gray-900 dark:text-white">Akses Ditolak</h1>
            <p class="mt-3 text-sm text-gray-600 dark:text-gray-400">
                Anda tidak memiliki akses ke halaman ini.
            </p>
            <div class="mt-6 flex justify-center gap-3">
                <a href="{{ route('home') }}" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
@endsection
