@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran | Kelasin')
@section('page_title', 'Verifikasi Pembayaran')

@section('content')
    <div
        class="verification-page space-y-6"
        x-data="{
            rejectUrl: '',
            rejectLabel: '',
            rejectModalOpen: false,
            openReject(url, label) {
                this.rejectUrl = url;
                this.rejectLabel = label;
                this.rejectModalOpen = true;
            }
        }"
    >
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-semibold text-gray-900 dark:text-white">Verifikasi Pembayaran Peserta</h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Tinjau bukti transfer dan verifikasi pembayaran kelas</p>
            </div>

            <x-status-tabs route="admin.payments.index" :status-filter="$statusFilter" />
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                    <thead class="bg-gray-50 dark:bg-gray-800/60">
                        <tr class="text-left text-xs font-medium text-gray-600 dark:text-gray-300">
                            <th class="px-5 py-3.5">Peserta &amp; Kelas</th>
                            <th class="px-5 py-3.5">Transfer</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Catatan</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($payments as $payment)
                            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                                <td class="px-5 py-4">
                                    <div class="verification-person">
                                        <span class="verification-avatar" aria-hidden="true">{{ Str::upper(Str::substr($payment->enrollment->user->name, 0, 1)) }}</span>
                                        <div class="verification-person-copy">
                                    <p class="font-medium text-gray-900 dark:text-white">{{ $payment->enrollment->user->name }}</p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">{{ $payment->enrollment->course->name }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-gray-900 tabular-nums dark:text-white">
                                        Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                                    </p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">
                                        {{ $payment->bank_name }}, a.n. {{ $payment->account_holder }} ({{ $payment->paid_at->translatedFormat('d M Y') }})
                                    </p>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <x-status-badge class="verification-badge" :data-state="$payment->status->value" :status="$payment->status" />
                                </td>
                                <td class="max-w-xs px-5 py-4 text-xs text-gray-600 dark:text-gray-400">
                                    @if ($payment->status === \App\Enums\VerificationStatus::REJECTED && $payment->rejection_reason)
                                        <span class="text-error-700 dark:text-error-400">{{ $payment->rejection_reason }}</span>
                                    @elseif ($payment->verified_at)
                                        Diverifikasi {{ $payment->verified_at->translatedFormat('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.payments.show', $payment) }}" class="inline-flex min-h-11 items-center rounded-lg border border-gray-200 px-3.5 py-2 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-50 sm:min-h-10 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                                            Detail &amp; Bukti
                                        </a>

                                        @if ($payment->status === \App\Enums\VerificationStatus::PENDING)
                                            <form method="POST" action="{{ route('admin.payments.approve', $payment) }}" x-data="{ submitting: false }" @submit="submitting = true">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" :disabled="submitting" class="verification-approve inline-flex min-h-11 items-center rounded-lg bg-success-700 px-3.5 py-2 text-xs font-medium text-white transition-colors hover:bg-success-800 disabled:opacity-60 sm:min-h-10">
                                                    <span x-text="submitting ? 'Memproses...' : 'Setujui'">Setujui</span>
                                                </button>
                                            </form>

                                            <button
                                                type="button"
                                                @click="openReject('{{ route('admin.payments.reject', $payment) }}', @js($payment->enrollment->user->name . ' · Rp ' . number_format((float) $payment->amount, 0, ',', '.')))"
                                                class="verification-reject inline-flex min-h-11 items-center rounded-lg bg-error-600 px-3.5 py-2 text-xs font-medium text-white transition-colors hover:bg-error-700 sm:min-h-10"
                                            >
                                                Tolak
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-sm text-gray-600 dark:text-gray-400">
                                    Tidak ada data pembayaran untuk filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($payments->hasPages())
                <div class="border-t border-gray-100 px-5 py-4 dark:border-gray-800">
                    {{ $payments->links() }}
                </div>
            @endif
        </div>

        <x-reject-modal
            title="Tolak Pembayaran"
            confirm-text="Apakah Anda yakin ingin menolak pembayaran ini?"
            placeholder="Contoh: Bukti transfer buram atau data pengirim tidak sesuai."
            submit-label="Tolak Pembayaran"
        />
    </div>
@endsection