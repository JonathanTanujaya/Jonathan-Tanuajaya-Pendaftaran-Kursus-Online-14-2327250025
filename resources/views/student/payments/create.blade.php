@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran | Kelasin')
@section('page_title', 'Konfirmasi Pembayaran')

@section('content')
    @php
        $course = $enrollment->course;
        $exactPrice = (string) $course->price;
    @endphp

    <div class="payment-page mx-auto max-w-6xl space-y-4">
        <a href="{{ route('student.enrollments.index') }}" class="inline-flex min-h-10 items-center gap-2 text-sm text-gray-600 transition-colors hover:text-gray-900 dark:text-gray-400 dark:hover:text-gray-200">
            <svg width="16" height="16" class="size-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7" />
            </svg>
            Kembali ke Pendaftaran Saya
        </a>

        <div class="rounded-xl border border-gray-200 bg-white p-4 sm:px-6 dark:border-gray-800 dark:bg-gray-900">
            <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-center">
                <div class="flex items-center gap-5">
                    <span class="payment-course-icon" aria-hidden="true"><svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="4" y="3" width="16" height="13" rx="2"/><path d="M2 18h20v2H2z"/></svg></span>
                    <div>
                    <h1 class="mt-1 text-xl font-semibold text-gray-900 dark:text-white">{{ $course->name }}</h1>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $course->schedule }}</p>
                </div>
                </div>
                <div class="payment-summary-price">
                    <p class="text-xs text-gray-600 dark:text-gray-400">Nominal Wajib Dibayar</p>
                    <p class="text-2xl font-semibold text-brand-600 tabular-nums dark:text-brand-400">
                        Rp {{ number_format((float) $course->price, 0, ',', '.') }}
                    </p>
                </div>
            </div>

        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-4 sm:px-6 dark:border-gray-800 dark:bg-gray-900">
            @if (! $hasActivePayment)
                <form method="POST" action="{{ route('student.payments.store', $enrollment) }}" enctype="multipart/form-data" class="space-y-4" x-data="{ submitting: false, fileName: '', fileSize: '' }" @submit="submitting = true">
                    @csrf

                    <div class="grid grid-cols-1 gap-x-8 gap-y-4 sm:grid-cols-2">
                        <div>
                            <label for="bank_name" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Bank / Metode Transfer <span class="text-error-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="bank_name"
                                name="bank_name"
                                value="{{ old('bank_name') }}"
                                required
                                maxlength="100"
                                placeholder="Pilih bank / metode transfer"
                                list="payment-bank-options"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 text-sm text-gray-800 placeholder:text-gray-500 focus:border-brand-400 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                            >
                            <datalist id="payment-bank-options">
                                <option value="BCA"></option><option value="Mandiri"></option><option value="BRI"></option><option value="BNI"></option><option value="BSI"></option><option value="CIMB Niaga"></option><option value="Permata"></option><option value="Bank Jago"></option><option value="SeaBank"></option><option value="DANA"></option><option value="OVO"></option><option value="GoPay"></option>
                            </datalist>
                            @error('bank_name')
                                <p class="mt-1 text-xs text-error-700 dark:text-error-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="account_holder" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Nama Pemilik Rekening Pengirim <span class="text-error-500">*</span>
                            </label>
                            <input
                                type="text"
                                id="account_holder"
                                name="account_holder"
                                value="{{ old('account_holder') }}"
                                required
                                maxlength="100"
                                placeholder="Nama sesuai rekening pengirim"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 text-sm text-gray-800 placeholder:text-gray-500 focus:border-brand-400 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-400"
                            >
                            @error('account_holder')
                                <p class="mt-1 text-xs text-error-700 dark:text-error-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="amount" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Nominal Transfer <span class="text-error-500">*</span>
                            </label>
                            <div class="payment-amount">
                                <input type="text" id="amount" value="Rp {{ number_format((float) $course->price, 0, ',', '.') }}" readonly aria-readonly="true" class="h-11 w-full rounded-lg border border-gray-300 px-4 text-base font-semibold text-gray-900 dark:border-gray-700 dark:text-white">
                                <input type="hidden" name="amount" value="{{ $exactPrice }}">
                                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg>
                            </div>
                            @error('amount')
                                <p class="mt-1 text-xs text-error-700 dark:text-error-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="paid_at" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Tanggal Transfer <span class="text-error-500">*</span>
                            </label>
                            <input
                                type="date"
                                id="paid_at"
                                name="paid_at"
                                value="{{ old('paid_at') }}"
                                max="{{ now()->toDateString() }}"
                                required
                                class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 text-sm text-gray-800 focus:border-brand-400 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                            >
                            @error('paid_at')
                                <p class="mt-1 text-xs text-error-700 dark:text-error-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="proof" class="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-300">Bukti Transfer <span class="text-error-500">*</span></label>
                        <div class="payment-upload">
                            <div class="payment-upload-picker">
                                <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M7 18H6a4 4 0 0 1-.7-7.94A7 7 0 0 1 19 9a4.5 4.5 0 0 1-.5 9H17M12 12v9m-4-5 4-4 4 4" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                <div><span class="font-medium text-gray-900 dark:text-white">Unggah bukti transfer</span><p id="proof-help" class="mt-1 text-sm text-gray-600 dark:text-gray-400">Format: JPG, JPEG, PNG, PDF, maks. 2 MB</p></div>
                                <input type="file" id="proof" name="proof" x-ref="proof" accept=".jpg,.jpeg,.png,.pdf" required aria-describedby="proof-help" @change="const file = $event.target.files[0]; fileName = file ? file.name : ''; fileSize = file ? (file.size / 1024).toLocaleString('id-ID', { maximumFractionDigits: 0 }) + ' KB' : ''">
                            </div>
                            <div class="payment-file" x-show="fileName" x-cloak aria-live="polite">
                                <span class="payment-file-icon" aria-hidden="true"><svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="3"/><circle cx="8" cy="8" r="1.5"/><path d="m4 18 5-5 3 3 4-6 5 7"/></svg></span>
                                <div class="min-w-0 flex-1"><p class="truncate text-sm font-medium text-gray-900 dark:text-white" x-text="fileName" :title="fileName"></p><p class="mt-1 text-sm text-gray-600 dark:text-gray-400" x-text="fileSize"></p></div>
                                <button type="button" class="payment-file-remove" aria-label="Hapus bukti transfer yang dipilih" @click="$refs.proof.value = ''; fileName = ''; fileSize = ''; $refs.proof.focus()"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="m6 6 12 12M6 18 18 6"/></svg></button>
                            </div>
                        </div>
                        @error('proof')
                            <p class="mt-1 text-xs text-error-700 dark:text-error-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" :disabled="submitting" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-brand-600 px-6 py-2.5 text-sm font-medium text-white transition-colors hover:bg-brand-700 disabled:opacity-60">
                        <span x-text="submitting ? 'Mengirim...' : 'Kirim Konfirmasi'">Kirim Konfirmasi</span>
                    </button>
                    <p class="payment-upload-note"><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 11v6m0-10v1"/></svg><span>Bukti transfer yang diunggah harus berformat JPG, JPEG, PNG, PDF dengan ukuran maksimal 2 MB.</span></p>
                </form>
            @else
                <div class="mt-6 rounded-lg border border-brand-100 bg-brand-50 p-4 text-sm text-brand-700 dark:border-brand-500/20 dark:bg-brand-500/10 dark:text-brand-300">
                    Saat ini sudah ada pembayaran yang sedang diproses atau telah disetujui untuk pendaftaran ini.
                </div>
            @endif
        </div>

    </div>
@endsection
