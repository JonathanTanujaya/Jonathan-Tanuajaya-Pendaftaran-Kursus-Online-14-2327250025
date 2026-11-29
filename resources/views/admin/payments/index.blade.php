@extends('layouts.app')

@section('title', 'Verifikasi Pembayaran — Kelasin')
@section('page_title', 'Verifikasi Pembayaran')

@section('content')
    <div
        class="space-y-6"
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
                <h1 class="text-xl font-bold text-gray-900 dark:text-white">Verifikasi Pembayaran Peserta</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Tinjau bukti transfer dan verifikasi pembayaran kelas.</p>
            </div>

            <div class="flex flex-wrap gap-2">
                @php
                    $tabs = [
                        null => 'Semua',
                        'pending' => 'Menunggu Verifikasi',
                        'approved' => 'Disetujui',
                        'rejected' => 'Ditolak',
                    ];
                @endphp
                @foreach ($tabs as $value => $label)
                    <a
                        href="{{ $value ? route('admin.payments.index', ['status' => $value]) : route('admin.payments.index') }}"
                        @class([
                            'rounded-lg px-3.5 py-2 text-xs font-medium transition',
                            'bg-brand-500 text-white' => $statusFilter === $value,
                            'border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300' => $statusFilter !== $value,
                        ])
                    >
                        {{ $label }}
                    </a>
                @endforeach
            </div>
        </div>

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                    <thead class="bg-gray-50 dark:bg-gray-800/60">
                        <tr class="text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-400">
                            <th class="px-5 py-3.5">Peserta & Kelas</th>
                            <th class="px-5 py-3.5">Transfer</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Catatan</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($payments as $payment)
                            <tr>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-gray-900 dark:text-white">{{ $payment->enrollment->user->name }}</p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $payment->enrollment->course->name }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-gray-900 dark:text-white">
                                        Rp {{ number_format((float) $payment->amount, 0, ',', '.') }}
                                    </p>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">
                                        {{ $payment->bank_name }} — {{ $payment->account_holder }} ({{ $payment->paid_at->translatedFormat('d M Y') }})
                                    </p>
                                </td>
                                <td class="px-5 py-4">
                                    <x-status-badge :status="$payment->status" />
                                </td>
                                <td class="max-w-xs px-5 py-4 text-xs text-gray-500 dark:text-gray-400">
                                    @if ($payment->status === \App\Enums\VerificationStatus::REJECTED && $payment->rejection_reason)
                                        <span class="text-error-600 dark:text-error-500">{{ $payment->rejection_reason }}</span>
                                    @elseif ($payment->verified_at)
                                        Diverifikasi {{ $payment->verified_at->translatedFormat('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right">
                                    <div class="inline-flex items-center gap-2">
                                        <a href="{{ route('admin.payments.show', $payment) }}" class="rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                                            Detail & Bukti
                                        </a>

                                        @if ($payment->status === \App\Enums\VerificationStatus::PENDING)
                                            <form method="POST" action="{{ route('admin.payments.approve', $payment) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="rounded-lg bg-success-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-success-700">
                                                    Setujui
                                                </button>
                                            </form>

                                            <button
                                                type="button"
                                                @click="openReject('{{ route('admin.payments.reject', $payment) }}', @js($payment->enrollment->user->name . ' — Rp ' . number_format((float) $payment->amount, 0, ',', '.')))"
                                                class="rounded-lg bg-error-600 px-3 py-1.5 text-xs font-medium text-white hover:bg-error-700"
                                            >
                                                Tolak
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Tidak ada data pembayaran.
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

        {{-- Modal Penolakan --}}
        <div x-show="rejectModalOpen" x-cloak class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4">
            <div @click.outside="rejectModalOpen = false" class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Tolak Pembayaran</h2>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400" x-text="rejectLabel"></p>

                <form
                    method="POST"
                    :action="rejectUrl"
                    data-confirm="Apakah Anda yakin ingin menolak pembayaran ini?"
                    data-confirm-title="Konfirmasi Penolakan"
                    data-confirm-button="Ya, Tolak"
                    class="mt-4 space-y-4"
                >
                    @csrf
                    @method('PATCH')

                    <div>
                        <label for="rejection_reason" class="mb-1.5 block text-sm font-medium text-gray-700 dark:text-gray-300">
                            Alasan Penolakan <span class="text-error-500">*</span>
                        </label>
                        <textarea
                            id="rejection_reason"
                            name="rejection_reason"
                            rows="3"
                            required
                            minlength="5"
                            placeholder="Contoh: Bukti transfer buram atau data pengirim tidak sesuai."
                            class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-2.5 text-sm text-gray-800 focus:border-brand-300 focus:ring-3 focus:ring-brand-500/10 focus:outline-none dark:border-gray-700 dark:bg-gray-800 dark:text-white"
                        ></textarea>
                    </div>

                    <div class="flex justify-end gap-2">
                        <button type="button" @click="rejectModalOpen = false" class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                            Batal
                        </button>
                        <button type="submit" class="rounded-lg bg-error-600 px-4 py-2 text-sm font-medium text-white hover:bg-error-700">
                            Tolak Pembayaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
