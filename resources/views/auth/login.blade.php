@extends('layouts.guest')

@section('title', 'Masuk — ' . config('app.name', 'Kelasin'))

@section('content')
    <div class="flex min-h-screen flex-col lg:flex-row">
        <div class="flex w-full flex-1 flex-col justify-center px-6 py-10 sm:px-10 lg:w-1/2">
            <div class="mx-auto w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 inline-flex items-center gap-2 text-sm text-gray-500 transition hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-300">
                    &larr; Kembali ke Beranda
                </a>

                <div class="mb-6">
                    <h1 class="text-title-sm font-semibold text-gray-900 dark:text-white">Masuk ke Kelasin</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Masukkan email dan kata sandi akun Anda.</p>
                </div>

                <form method="POST" action="{{ route('login.store') }}" class="space-y-5">
                    @csrf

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
                            autofocus
                            placeholder="nama@contoh.com"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                        >
                        @error('email')
                            <p class="mt-1 text-xs text-error-600 dark:text-error-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Kata Sandi <span class="text-error-500">*</span>
                        </label>
                        <div x-data="{ showPassword: false }" class="relative">
                            <input
                                :type="showPassword ? 'text' : 'password'"
                                id="password"
                                name="password"
                                required
                                placeholder="Masukkan kata sandi"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-white py-2.5 pr-16 pl-4 text-sm text-gray-800 shadow-theme-xs placeholder:text-gray-400 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-900 dark:text-white/90"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                class="absolute top-1/2 right-3 -translate-y-1/2 text-xs font-medium text-gray-500 hover:text-gray-700 dark:text-gray-400"
                            >
                                <span x-text="showPassword ? 'Tutup' : 'Lihat'"></span>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 text-xs text-error-600 dark:text-error-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center">
                        <input id="remember" name="remember" type="checkbox" value="1" class="h-4 w-4 rounded border-gray-300 text-brand-500 focus:ring-brand-500">
                        <label for="remember" class="ml-2 block text-sm text-gray-700 dark:text-gray-300">Ingat saya</label>
                    </div>

                    <button type="submit" class="flex h-11 w-full items-center justify-center rounded-lg bg-brand-500 px-4 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600">
                        Masuk
                    </button>
                </form>

                <p class="mt-5 text-center text-sm text-gray-600 sm:text-left dark:text-gray-400">
                    Belum punya akun?
                    <a href="{{ route('register') }}" class="font-medium text-brand-500 hover:text-brand-600 dark:text-brand-400">Daftar Sekarang</a>
                </p>
            </div>
        </div>

        <div class="hidden items-center justify-center bg-brand-950 p-12 text-white lg:flex lg:w-1/2">
            <div class="max-w-sm text-center">
                <div class="mb-3 text-3xl font-bold tracking-tight">Kelasin</div>
                <p class="text-sm leading-relaxed text-brand-200">
                    Platform pendaftaran kursus online dengan verifikasi akun, pemilihan kelas terstruktur, dan konfirmasi pembayaran yang transparan.
                </p>
            </div>
        </div>
    </div>
@endsection
