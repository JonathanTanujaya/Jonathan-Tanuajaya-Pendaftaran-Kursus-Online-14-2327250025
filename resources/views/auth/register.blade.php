@extends('layouts.guest')

@section('title', 'Daftar Akun | ' . config('app.name', 'Kelasin'))

@section('content')
    <div class="login-page">
        <div class="login-shell">
            <section class="login-form-panel" aria-labelledby="register-heading">
                <a href="{{ route('home') }}" class="login-back">Kembali ke Beranda</a>
                <div class="login-form-content register-form-content">
                    <h1 id="register-heading">Buat akun baru.</h1>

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

                        <button type="submit" class="login-submit" :disabled="submitting"><span x-text="submitting ? 'Memproses...' : 'Daftar Akun'">Daftar Akun</span></button>
                    </form>
                    <p class="login-register">Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a></p>
                </div>
                <p class="login-footer">&copy; {{ date('Y') }} Kelasin</p>
            </section>

            <aside class="login-visual" aria-label="Pendaftaran akun Kelasin">
                {{-- Area foto kosong sesuai permintaan. Tambahkan img berkelas login-photo saat foto siap. --}}
                <div class="login-mosaic" aria-hidden="true">
                    <span class="mosaic-arch"></span><span class="mosaic-disc"></span><span></span><span class="mosaic-rings"></span>
                    <span class="mosaic-quarter"></span><span></span><span class="mosaic-arch"></span><span></span>
                    <span></span><span class="mosaic-rings"></span><span></span><span class="mosaic-disc"></span>
                    <span class="mosaic-disc"></span><span></span><span class="mosaic-quarter"></span><span></span>
                    <span class="mosaic-quarter"></span><span class="mosaic-arch"></span><span></span><span class="mosaic-rings"></span>
                </div>
                <div class="login-visual-copy">
                    <a href="{{ route('home') }}" class="register-visual-brand" aria-label="Kelasin, halaman beranda">
                        <img src="{{ asset('images/logo.png') }}" alt="Kelasin" class="h-8 w-auto dark:rounded-lg dark:bg-white/95 dark:px-2.5 dark:py-1">
                    </a>
                    <span class="block">Langkah pertama.</span>
                    <h2>Satu akun,<br>akses semua kelas.</h2>
                    <p>Lengkapi data dirimu untuk mulai belajar. Akun diverifikasi Admin sebelum memilih kelas dan mengirim bukti pembayaran.</p>
                </div>
                <span class="login-visual-caption">Tahap verifikasi: Akun &rarr; Kelas &rarr; Pembayaran</span>
            </aside>
        </div>
    </div>
@endsection
