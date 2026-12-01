@extends('layouts.guest')

@section('title', 'Daftar Akun | ' . config('app.name', 'Kelasin'))

@section('content')
    <div class="login-page login-redesign register-redesign">
        <div class="login-shell">
            <section class="login-form-panel" aria-labelledby="register-heading">
                <div class="login-form-content register-form-content">
                    <a href="{{ route('home') }}" class="login-brand" aria-label="Kelasin, halaman beranda">
                        <img src="{{ asset('images/logo.png') }}" alt="Kelasin" class="h-9 w-auto dark:rounded-lg dark:bg-white/95 dark:px-2.5 dark:py-1">
                    </a>
                    <h1 id="register-heading">Mulai Belajar Bersama Kelasin</h1>
                    <p class="login-intro">Buat akun dan mulai perjalanan belajarmu.</p>

                    <form method="POST" action="{{ route('register.store') }}" x-data="{ submitting: false, showPassword: false }" @submit="submitting = true">
                        @csrf
                        <div class="login-field">
                            <label for="name">Nama lengkap</label>
                            <input type="text" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" placeholder="Masukkan nama lengkap" @error('name') aria-invalid="true" aria-describedby="register-name-error" @enderror>
                            @error('name')<p id="register-name-error" class="login-error">{{ $message }}</p>@enderror
                        </div>

                        <div class="register-row">
                            <div class="login-field">
                                <label for="email">Email</label>
                                <input type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" placeholder="nama@contoh.com" @error('email') aria-invalid="true" aria-describedby="register-email-error" @enderror>
                                @error('email')<p id="register-email-error" class="login-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="login-field">
                                <label for="phone">Telepon (opsional)</label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone') }}" autocomplete="tel" placeholder="081234567890" @error('phone') aria-invalid="true" aria-describedby="register-phone-error" @enderror>
                                @error('phone')<p id="register-phone-error" class="login-error">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="register-row">
                            <div class="login-field">
                                <label for="password">Kata sandi</label>
                                <div class="login-password">
                                    <input type="password" :type="showPassword ? 'text' : 'password'" id="password" name="password" required autocomplete="new-password" placeholder="Min. 8 karakter" @error('password') aria-invalid="true" aria-describedby="register-password-error" @enderror>
                                    <button type="button" @click="showPassword = !showPassword" :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Lihat kata sandi'" :aria-pressed="showPassword" aria-controls="password"><span x-text="showPassword ? 'Tutup' : 'Lihat'">Lihat</span></button>
                                </div>
                                @error('password')<p id="register-password-error" class="login-error">{{ $message }}</p>@enderror
                            </div>
                            <div class="login-field">
                                <label for="password_confirmation">Konfirmasi sandi</label>
                                <input type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password" placeholder="Ulangi kata sandi">
                            </div>
                        </div>

                        <button type="submit" class="login-submit" :disabled="submitting"><span x-text="submitting ? 'Memproses...' : 'Daftar Akun'">Daftar Akun</span><span aria-hidden="true">&rarr;</span></button>
                    </form>
                    <p class="login-register">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
                </div>
            </section>

            <aside class="login-visual" aria-label="Pendaftaran akun Kelasin">
                <img src="{{ asset('images/auth/6.jpg') }}" class="login-photo" alt="" decoding="async">
                <div class="login-visual-copy">
                    <span>Belajar di Kelasin</span>
                    <h2>Satu Akun, Banyak Kesempatan Belajar</h2>
                    <p>Temukan kelas sesuai minatmu dan kembangkan kemampuan bersama Kelasin. Akunmu akan diverifikasi admin sebelum mendaftar kelas.</p>
                </div>
            </aside>
        </div>
    </div>
@endsection
