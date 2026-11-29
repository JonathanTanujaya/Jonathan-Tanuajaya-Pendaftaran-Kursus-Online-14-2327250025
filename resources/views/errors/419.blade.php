@extends('layouts.guest')

@section('title', '419 — Sesi Berakhir')

@section('content')
    <div class="flex min-h-screen flex-col items-center justify-center px-6 py-12 text-center">
        <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-8 shadow-theme-sm dark:border-gray-800 dark:bg-gray-900">
            <p class="text-sm font-semibold tracking-wider text-warning-500 uppercase">Error 419</p>
            <h1 class="mt-2 text-4xl font-bold text-gray-900 dark:text-white">Sesi Berakhir</h1>
            <p class="mt-3 text-sm text-gray-600 dark:text-gray-400">
                Sesi berakhir, silakan coba lagi.
            </p>
            <div class="mt-6 flex justify-center gap-3">
                <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('login') }}" class="rounded-lg bg-brand-500 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-brand-600">
                    Coba Lagi
                </a>
            </div>
        </div>
    </div>
@endsection
