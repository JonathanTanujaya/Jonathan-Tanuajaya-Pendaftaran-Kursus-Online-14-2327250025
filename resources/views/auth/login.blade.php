@extends('layouts.guest')

@section('title', 'Masuk | ' . config('app.name', 'Kelasin'))

@section('content')
    <div class="login-page">
        <div class="login-shell">
            <section class="login-form-panel" aria-labelledby="login-heading">
                <a href="{{ route('home') }}" class="login-back">Kembali ke Beranda</a>
                <div class="login-form-content">
                    <a href="{{ route('home') }}" class="login-brand" aria-label="Kelasin, halaman beranda">
                        <svg width="40" height="40" viewBox="0 0 40 40" fill="none" aria-hidden="true"><rect width="40" height="40" rx="11" fill="currentColor"/><path d="M12 11h7v18h-7V11Zm10 0h7l-7 9 7 9h-7l-7-9 7-9Z" fill="white"/></svg>
                        <span>Kelasin</span>
                    </a>
                    <h1 id="login-heading">Selamat datang kembali.</h1>
                    <p class="login-intro">Masuk dan lanjutkan langkah belajarmu.</p>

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
                        <button type="submit" class="login-submit" :disabled="submitting"><span x-text="submitting ? 'Memproses...' : 'Masuk'">Masuk</span></button>
                    </form>
                    <p class="login-register">Belum punya akun? <a href="{{ route('register') }}">Daftar Sekarang</a></p>
                </div>
                <p class="login-footer">&copy; {{ date('Y') }} Kelasin</p>
            </section>

            <aside class="login-visual" aria-label="Belajar bersama Kelasin">
                {{-- Area foto kosong sesuai permintaan. Tambahkan img berkelas login-photo saat foto siap. --}}
                <div class="login-mosaic" aria-hidden="true">
                    <span class="mosaic-arch"></span><span class="mosaic-disc"></span><span></span><span class="mosaic-rings"></span>
                    <span class="mosaic-quarter"></span><span></span><span class="mosaic-arch"></span><span></span>
                    <span></span><span class="mosaic-rings"></span><span></span><span class="mosaic-disc"></span>
                    <span class="mosaic-disc"></span><span></span><span class="mosaic-quarter"></span><span></span>
                    <span class="mosaic-quarter"></span><span class="mosaic-arch"></span><span></span><span class="mosaic-rings"></span>
                </div>
                <div class="login-visual-copy"><span>Ruang untuk bertumbuh.</span><h2>Kemampuan baru,<br>dimulai dari kamu.</h2><p>Temukan kelas yang sesuai minatmu.<br>Mulai langkah berikutnya bersama Kelasin.</p></div>
                <span class="login-visual-caption">Belajar bersama Kelasin</span>
            </aside>
        </div>
    </div>
@endsection
