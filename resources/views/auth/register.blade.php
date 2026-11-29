@extends('layouts.guest')

@section('title', 'Daftar Akun | ' . config('app.name', 'Kelasin'))

@section('content')
    <div class="flex min-h-screen flex-col lg:flex-row">
        <div class="flex w-full flex-1 flex-col justify-center px-6 py-10 sm:px-10 lg:w-1/2">
            <div class="mx-auto w-full max-w-md">
                <a href="{{ route('home') }}" class="mb-8 inline-flex min-h-10 items-center gap-2 text-sm text-gray-600 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200">
                    <svg width="16" height="16" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
                    </svg>
                    Kembali ke Beranda
                </a>

                <div class="mb-6">
                    <h1 class="text-title-sm font-semibold text-gray-900 dark:text-white">Daftar Akun Peserta</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Lengkapi data di bawah ini untuk membuat akun Student Kelasin</p>
                </div>

                <form method="POST" action="{{ route('register.store') }}" class="space-y-4" x-data="{ submitting: false }" @submit="submitting = true">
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
                            autocomplete="name"
                            placeholder="Masukkan nama lengkap"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-500 focus:border-brand-400 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white/90 dark:placeholder:text-gray-400"
                        >
                        @error('name')
                            <p class="mt-1 text-xs text-error-700 dark:text-error-400">{{ $message }}</p>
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
                            autocomplete="email"
                            placeholder="nama@contoh.com"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-500 focus:border-brand-400 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white/90 dark:placeholder:text-gray-400"
                        >
                        @error('email')
                            <p class="mt-1 text-xs text-error-700 dark:text-error-400">{{ $message }}</p>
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
                            autocomplete="tel"
                            placeholder="081234567890"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-500 focus:border-brand-400 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white/90 dark:placeholder:text-gray-400"
                        >
                        @error('phone')
                            <p class="mt-1 text-xs text-error-700 dark:text-error-400">{{ $message }}</p>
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
                                autocomplete="new-password"
                                placeholder="Minimal 8 karakter"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-white py-2.5 pr-16 pl-4 text-sm text-gray-800 placeholder:text-gray-500 focus:border-brand-400 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white/90 dark:placeholder:text-gray-400"
                            >
                            <button
                                type="button"
                                @click="showPassword = !showPassword"
                                :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'"
                                class="absolute top-1/2 right-1.5 inline-flex min-h-9 -translate-y-1/2 items-center rounded-md px-2.5 text-xs font-medium text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white"
                            >
                                <span x-text="showPassword ? 'Tutup' : 'Lihat'"></span>
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1 text-xs text-error-700 dark:text-error-400">{{ $message }}</p>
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
                            autocomplete="new-password"
                            placeholder="Ulangi kata sandi"
                            class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-500 focus:border-brand-400 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white/90 dark:placeholder:text-gray-400"
                        >
                    </div>

                    <button
                        type="submit"
                        :disabled="submitting"
                        class="flex h-11 w-full items-center justify-center rounded-lg bg-brand-600 px-4 text-sm font-medium text-white transition-colors hover:bg-brand-700 disabled:opacity-60"
                    >
                        <span x-text="submitting ? 'Mengirim...' : 'Daftar Akun'">Daftar Akun</span>
                    </button>
                </form>

                <p class="mt-5 text-center text-sm text-gray-600 sm:text-left dark:text-gray-400">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400">Masuk di sini</a>
                </p>
            </div>
        </div>

        <div class="hidden items-center justify-center bg-brand-950 p-12 text-white lg:flex lg:w-1/2 dark:bg-gray-900">
            <div class="max-w-sm space-y-4">
                <div class="text-2xl font-semibold tracking-tight">Kelasin</div>
                <p class="text-sm leading-relaxed text-brand-200 dark:text-gray-300">
                    Setelah mendaftar, akun Anda diverifikasi Admin terlebih dahulu sebelum memilih kelas dan mengirim bukti pembayaran.
                </p>
                <div class="border-t border-white/15 pt-4 text-xs text-brand-200 dark:text-gray-400">
                    Tahap Verifikasi: Akun &rarr; Kelas &rarr; Pembayaran
                </div>
            </div>
        </div>
    </div>
@endsection