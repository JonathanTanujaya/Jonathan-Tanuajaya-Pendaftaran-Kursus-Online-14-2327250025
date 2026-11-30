@extends('layouts.guest')

@section('title', 'Masuk | ' . config('app.name', 'Kelasin'))

@section('content')
    <div class="login-page login-redesign">
        <div class="login-shell">
            <section class="login-form-panel" aria-labelledby="login-heading">
                <div class="login-form-content">
                    <a href="{{ route('home') }}" class="login-brand" aria-label="Kelasin, halaman beranda">
                        <img src="{{ asset('images/logo.png') }}" alt="Kelasin" class="h-9 w-auto dark:rounded-lg dark:bg-white/95 dark:px-2.5 dark:py-1">
                    </a>
                    <h1 id="login-heading">Selamat Datang Kembali</h1>
                    <p class="login-intro">Masuk ke akunmu dan lanjutkan perjalanan belajarmu.</p>

                    <form method="POST" action="{{ route('login.store') }}" x-data="{ submitting: false, showPassword: false }" @submit="submitting = true">
                        @csrf
                        <div class="login-field">
                            <label for="email">Email</label>
                            <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@contoh.com" @error('email') aria-invalid="true" aria-describedby="login-email-error" @enderror>
                            @error('email')<p id="login-email-error" class="login-error">{{ $message }}</p>@enderror
                        </div>
                        <div class="login-field">
                            <label for="password">Kata sandi</label>
                            <div class="login-password">
                                <input type="password" :type="showPassword ? 'text' : 'password'" id="password" name="password" required autocomplete="current-password" placeholder="Masukkan kata sandi" @error('password') aria-invalid="true" aria-describedby="login-password-error" @enderror>
                                <button type="button" @click="showPassword = !showPassword" :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'" :aria-pressed="showPassword" aria-controls="password"><span x-text="showPassword ? 'Tutup' : 'Lihat'">Lihat</span></button>
                            </div>
                            @error('password')<p id="login-password-error" class="login-error">{{ $message }}</p>@enderror
                        </div>
                        <label class="login-remember" for="remember"><input id="remember" name="remember" type="checkbox" value="1" @checked(old('remember'))><span>Ingat saya</span></label>
                        <button type="submit" class="login-submit" :disabled="submitting"><span x-text="submitting ? 'Memproses...' : 'Masuk'">Masuk</span><span aria-hidden="true">&rarr;</span></button>
                    </form>
                    <p class="login-register">Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a></p>
                </div>
            </section>

            <aside class="login-visual" aria-label="Belajar bersama Kelasin">
                <img src="{{ asset('images/auth/6.jpg') }}" class="login-photo" alt="" decoding="async">
                <div class="login-visual-copy">
                    <span>Belajar di Kelasin</span>
                    <h2>Tingkatkan Kemampuanmu Bersama Kelasin</h2>
                    <p>Temukan kelas pilihan, pelajari materi yang relevan, dan capai tujuan belajarmu.</p>
                </div>
            </aside>
        </div>
    </div>
@endsection
