@extends('layouts.guest')

@section('title', '419 | Sesi Berakhir')

@section('content')
    <div class="flex min-h-screen flex-col items-center justify-center px-6 py-12 text-center">
        <div class="w-full max-w-md rounded-xl border border-gray-200 bg-white p-8 dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm font-medium text-warning-700 dark:text-warning-500">Error 419</p>
            <h1 class="mt-2 text-3xl font-semibold text-gray-900 dark:text-white">Sesi Berakhir</h1>
            <p class="mt-3 text-sm text-gray-600 dark:text-gray-400">
                Sesi berakhir, silakan coba lagi.
            </p>
            <div class="mt-6 flex justify-center">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('login') }}" class="inline-flex min-h-11 items-center rounded-lg bg-brand-600 px-5 py-2.5 text-sm font-medium text-white transition-colors hover:bg-brand-700">
                    Coba Lagi
                </a>
            </div>
        </div>
    </div>
@endsection
