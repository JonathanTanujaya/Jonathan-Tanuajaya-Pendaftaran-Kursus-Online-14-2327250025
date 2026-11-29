@extends('layouts.guest')

@section('title', '403 | Akses Ditolak')

@section('content')
    <div class="flex min-h-screen flex-col items-center justify-center px-6 py-12 text-center">
        <div class="w-full max-w-md rounded-xl border border-gray-200 bg-white p-8 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm font-medium text-error-700 dark:text-error-400">Error 403</p>
            <h1 class="mt-2 text-3xl font-semibold text-gray-900 dark:text-white">Akses Ditolak</h1>
            <p class="mt-3 text-sm text-gray-600 dark:text-gray-400">
                Anda tidak memiliki akses ke halaman ini.
            </p>
            <div class="mt-6 flex justify-center">
                <a href="{{ route('home') }}" class="inline-flex min-h-11 items-center rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-brand-700">
                    Kembali ke Beranda
                </a>
            </div>
        </div>
    </div>
@endsection
