@extends('layouts.app')

@section('title', 'Konfirmasi Pembayaran — Kelasin')
@section('page_title', 'Konfirmasi Pembayaran')

@section('content')
    @php
        $course = $enrollment->course;
        $exactPrice = rtrim(rtrim((string) $course->price, '0'), '.');
    @endphp

    <div class="mx-auto max-w-4xl space-y-6">
        <a href="{{ route('student.enrollments.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
            &larr; Kembali ke Pendaftaran Saya
        </a>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <div class="flex flex-col justify-between gap-4 border-b border-gray-100 pb-5 sm:flex-row sm:items-center dark:border-gray-800">
                <div>
                    <p class="text-xs font-medium text-gray-500 uppercase dark:text-gray-400">Kelas Terdaftar</p>
                    <h1 class="mt-1 text-xl font-bold text-gray-900 dark:text-white">{{ $course->name }}</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">{{ $course->schedule }}</p>
                </div>
                <div class="sm:text-right">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Nominal Wajib Dibayar</p>
                    <p class="text-2xl font-bold text-brand-600 dark:text-brand-400">
                        Rp {{ number_format((float) $course->price, 0, ',', '.') }}
                    </p>
                </div>
            </div>

            @if (! $hasActivePayment)
                <form method="POST" action="{{ route('student.payments.store', $enrollment) }}" enctype="multipart/form-data" class="mt-6 space-y-4">
                    @csrf

                    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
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
                                placeholder="Contoh: BCA / Mandiri / BRI"
                                class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                            >
                            @error('bank_name')
                                <p class="mt-1 text-xs text-error-600 dark:text-error-500">{{ $message }}</p>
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
                                class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                            >
                            @error('account_holder')
                                <p class="mt-1 text-xs text-error-600 dark:text-error-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="amount" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                                Nominal Transfer (Rp) <span class="text-error-500">*</span>
                            </label>
                            <input
                                type="number"
                                step="0.01"
                                id="amount"
                                name="amount"
                                value="{{ old('amount', $exactPrice) }}"
                                required
                                class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                            >
                            @error('amount')
                                <p class="mt-1 text-xs text-error-600 dark:text-error-500">{{ $message }}</p>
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
                                value="{{ old('paid_at', now()->toDateString()) }}"
                                max="{{ now()->toDateString() }}"
                                required
                                class="h-11 w-full rounded-lg border border-gray-300 bg-white px-4 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                            >
                            @error('paid_at')
                                <p class="mt-1 text-xs text-error-600 dark:text-error-500">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="proof" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Bukti Transfer (JPG, JPEG, PNG, PDF — maks. 2 MB) <span class="text-error-500">*</span>
                        </label>
                        <input
                            type="file"
                            id="proof"
                            name="proof"
                            accept=".jpg,.jpeg,.png,.pdf"
                            required
                            class="block w-full rounded-lg border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 file:mr-4 file:rounded-lg file:border-0 file:bg-brand-50 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-brand-600 hover:file:bg-brand-100 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300"
                        >
                        @error('proof')
                            <p class="mt-1 text-xs text-error-600 dark:text-error-500">{{ $message }}</p>
                        @enderror
                    </div>

                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-6 py-2.5 text-sm font-medium text-white shadow-theme-xs transition hover:bg-brand-600">
                        Kirim Konfirmasi Pembayaran
                    </button>
                </form>
            @else
                <div class="mt-6 rounded-xl border border-brand-100 bg-brand-50 p-4 text-sm text-brand-700 dark:border-brand-500/20 dark:bg-brand-500/10 dark:text-brand-300">
                    Saat ini sudah ada pembayaran yang sedang diproses atau telah disetujui untuk pendaftaran ini.
                </div>
            @endif
        </div>

        {{-- Riwayat Pembayaran --}}
        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <h2 class="mb-4 text-lg font-semibold text-gray-900 dark:text-white">Riwayat Pembayaran</h2>

            @if ($enrollment->payments->isEmpty())
                <p class="text-sm text-gray-500 dark:text-gray-400">Belum ada pengajuan pembayaran.</p>
            @else
                <div class="space-y-3">
                    @foreach ($enrollment->payments as $payment)
                        <div class="flex flex-col justify-between gap-3 rounded-xl border border-gray-200 p-4 sm:flex-row sm:items-center dark:border-gray-800">
                            <div class="space-y-1 text-sm">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="font-semibold text-gray-900 dark:text-white">
                                        Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                                    </span>
                                    <x-status-badge :status="$payment->status" />
                                </div>
                                <p class="text-xs text-gray-500 dark:text-gray-400">
                                    {{ $payment->bank_name }} — a.n. {{ $payment->account_holder }} • Transfer {{ $payment->paid_at->translatedFormat('d M Y') }}
                                </p>
                                @if ($payment->status === \App\Enums\VerificationStatus::REJECTED && $payment->rejection_reason)
                                    <p class="text-xs text-error-600 dark:text-error-500">
                                        Alasan penolakan: {{ $payment->rejection_reason }}
                                    </p>
                                @endif
                            </div>

                            <a
                                href="{{ route('student.payments.proof', $payment) }}"
                                target="_blank"
                                class="inline-flex shrink-0 items-center justify-center rounded-lg border border-gray-200 px-3.5 py-2 text-xs font-medium text-gray-700 transition hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800"
                            >
                                Lihat Bukti Transfer
                            </a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
@endsection
