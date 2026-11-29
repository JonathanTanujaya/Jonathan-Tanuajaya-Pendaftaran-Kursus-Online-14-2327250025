@extends('layouts.guest')

@section('title', 'Daftar Akun — ' . config('app.name', 'Kelasin'))

@section('content')
    <div class="flex min-h-screen flex-col lg:flex-row">
        <div class="flex w-full flex-1 flex-col justify-center px-6 py-10 sm:px-10 lg:w-1/2">
            <div class="mx-auto w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 inline-flex items-center gap-2 text-sm text-gray-500 transition hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                    &larr; Kembali ke Beranda
                </a>

                <div class="mb-6">
                    <h1 class="text-title-sm font-semibold text-gray-900 dark:text-white">Daftar Akun Peserta</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Lengkapi data di bawah ini untuk membuat akun Student Kelasin.</p>
                </div>

                <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
                    @csrf

                    <div>
                        <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Nama Lengkap <span class="text-error-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name') }}"
                            required
                            autofocus
                            placeholder="Masukkan nama lengkap"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >
                        @error('name')
                            <p class="mt-1 text-xs text-error-600 dark:text-error-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Email <span class="text-error-500">*</span>
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email') }}"
                            required
                            placeholder="nama@contoh.com"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >
                        @error('email')
                            <p class="mt-1 text-xs text-error-600 dark:text-error-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Nomor Telepon
                        </label>
                        <input
                            type="text"
                            id="phone"
                            name="phone"
                            value="{{ old('phone') }}"
                            placeholder="081234567890"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >
                        @error('phone')
                            <p class="mt-1 text-xs text-error-600 dark:text-error-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Kata Sandi <span class="text-error-500">*</span>
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            placeholder="Minimal 8 karakter"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >
                        @error('password')
                            <p class="mt-1 text-xs text-error-600 dark:text-error-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Konfirmasi Kata Sandi <span class="text-error-500">*</span>
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            placeholder="Ulangi kata sandi"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >
                    </div>

                    <button type="submit" class="flex h-11 w-full items-center justify-center rounded-lg bg-brand-500 px-4 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600">
                        Daftar Akun
                    </button>
                </form>

                <p class="mt-5 text-center text-sm text-gray-600 sm:text-left dark:text-gray-400">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-medium text-brand-500 hover:text-brand-600 dark:text-brand-400">Masuk di sini</a>
                </p>
            </div>
        </div>

        <div class="hidden items-center justify-center bg-brand-950 p-12 text-white lg:flex lg:w-1/2">
            <div class="max-w-sm text-center">
                <div class="mb-3 text-3xl font-bold tracking-tight">Kelasin</div>
                <p class="text-sm leading-relaxed text-brand-200">
                    Setelah mendaftar, akun Anda akan diverifikasi oleh Admin sebelum dapat mendaftar kursus dan melakukan konfirmasi pembayaran.
                </p>
            </div>
        </div>
    </div>
@endsection
