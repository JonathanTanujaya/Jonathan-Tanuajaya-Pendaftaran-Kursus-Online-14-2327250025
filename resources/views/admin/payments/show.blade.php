@extends('layouts.app')

@section('title', 'Detail Pembayaran — Kelasin')
@section('page_title', 'Detail & Preview Bukti Pembayaran')

@section('content')
    <div class="mx-auto max-w-4xl space-y-6">
        <a href="{{ route('admin.payments.index') }}" class="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200">
            &larr; Kembali ke Verifikasi Pembayaran
        </a>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <div class="flex flex-col justify-between gap-4 border-b border-gray-100 pb-5 sm:flex-row sm:items-center dark:border-gray-800">
                <div>
                    <h1 class="text-xl font-bold text-gray-900 dark:text-white">{{ $payment->enrollment->user->name }}</h1>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        {{ $payment->enrollment->user->email }} • {{ $payment->enrollment->course->name }}
                    </p>
                </div>
                <x-status-badge :status="$payment->status" />
            </div>

            <dl class="mt-5 grid grid-cols-1 gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Nominal Pembayaran</dt>
                    <dd class="mt-1 text-lg font-bold text-brand-600 dark:text-brand-400">
                        Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Harga Kelas</dt>
                    <dd class="mt-1 font-medium text-gray-900 dark:text-white">
                        Rp {{ number_format((float) $payment->enrollment->course->price, 0, ',', '.') }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Bank / Pengirim</dt>
                    <dd class="mt-1 font-medium text-gray-900 dark:text-white">
                        {{ $payment->bank_name }} — a.n. {{ $payment->account_holder }}
                    </dd>
                </div>
                <div>
                    <dt class="text-xs font-medium text-gray-500 dark:text-gray-400">Tanggal Transfer</dt>
                    <dd class="mt-1 font-medium text-gray-900 dark:text-white">
                        {{ $payment->paid_at->translatedFormat('d M Y') }}
                    </dd>
                </div>
            </dl>

            @if ($payment->status === \App\Enums\VerificationStatus::REJECTED && $payment->rejection_reason)
                <div class="mt-5 rounded-xl border border-error-100 bg-error-50 p-4 text-sm text-error-700 dark:border-error-500/20 dark:bg-error-500/10 dark:text-error-500">
                    <span class="font-semibold">Alasan Penolakan:</span> {{ $payment->rejection_reason }}
                </div>
            @endif

            <div class="mt-6 border-t border-gray-100 pt-6 dark:border-gray-800">
                <div class="mb-3 flex items-center justify-between">
                    <h2 class="text-sm font-semibold text-gray-900 dark:text-white">Preview Bukti Transfer (Privat)</h2>
                    <a
                        href="{{ route('admin.payments.proof', $payment) }}"
                        target="_blank"
                        class="text-xs font-medium text-brand-500 hover:text-brand-600"
                    >
                        Buka di Tab Baru &nearr;
                    </a>
                </div>

                <div class="overflow-hidden rounded-xl border border-gray-200 bg-gray-50 p-3 dark:border-gray-800 dark:bg-gray-800/50">
                    @if ($isPdf)
                        <iframe
                            src="{{ route('admin.payments.proof', $payment) }}"
                            title="Bukti Transfer PDF"
                            class="h-[520px] w-full rounded-lg bg-white"
                        ></iframe>
                    @else
                        <img
                            src="{{ route('admin.payments.proof', $payment) }}"
                            alt="Bukti Transfer {{ $payment->enrollment->user->name }}"
                            class="mx-auto max-h-[520px] rounded-lg object-contain"
                        >
                    @endif
                </div>
            </div>

            @if ($payment->status === \App\Enums\VerificationStatus::PENDING)
                <div class="mt-6 flex flex-wrap items-start gap-4 border-t border-gray-100 pt-6 dark:border-gray-800">
                    <form method="POST" action="{{ route('admin.payments.approve', $payment) }}">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="rounded-lg bg-success-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-success-700">
                            Setujui Pembayaran
                        </button>
                    </form>

                    <form
                        method="POST"
                        action="{{ route('admin.payments.reject', $payment) }}"
                        data-confirm="Apakah Anda yakin ingin menolak pembayaran ini?"
                        data-confirm-title="Konfirmasi Penolakan"
                        data-confirm-button="Ya, Tolak"
                        class="flex flex-1 flex-col gap-2 sm:flex-row sm:items-center"
                    >
                        @csrf
                        @method('PATCH')
                        <input
                            type="text"
                            name="rejection_reason"
                            required
                            minlength="5"
                            placeholder="Alasan penolakan (minimal 5 karakter)"
                            class="h-10 flex-1 rounded-lg border border-gray-300 bg-white px-3.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        >
                        <button type="submit" class="rounded-lg bg-error-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-error-700">
                            Tolak Pembayaran
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endsection
