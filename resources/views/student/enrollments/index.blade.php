@extends('layouts.app')

@section('title', 'Pendaftaran Saya | Kelasin')
@section('page_title', 'Pendaftaran Kelas Saya')

@section('content')
    <div class="student-enrollments space-y-6">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-semibold text-gray-900 dark:text-white">Pendaftaran Saya</h1>
            </div>
            <a href="{{ route('student.courses.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-lg bg-brand-600 px-4 py-2.5 text-sm font-medium text-white transition-colors hover:bg-brand-700">
                Jelajahi Kelas <span aria-hidden="true" class="ml-4">&rarr;</span>
            </a>
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                    <thead class="bg-gray-50 dark:bg-gray-800/60">
                        <tr class="text-left text-xs font-medium text-gray-600 dark:text-gray-300">
                            <th class="px-5 py-3.5">Kelas</th>
                            <th class="px-5 py-3.5">Biaya</th>
                            <th class="px-5 py-3.5">Status Kelas</th>
                            <th class="px-5 py-3.5">Status Pembayaran</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($enrollments as $enrollment)
                            @php
                                $payment = $enrollment->latestPayment;
                            @endphp
                            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                                <td class="px-5 py-4">
                                    <a href="{{ route('student.courses.show', $enrollment->course) }}" class="font-medium text-gray-900 hover:text-brand-600 dark:text-white dark:hover:text-brand-400">
                                        {{ $enrollment->course->name }}
                                    </a>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">{{ $enrollment->course->schedule }}</p>
                                    @if ($enrollment->status === \App\Enums\VerificationStatus::REJECTED && $enrollment->rejection_reason)
                                        <p class="mt-1 text-xs text-error-700 dark:text-error-400">
                                            Alasan tolak: {{ $enrollment->rejection_reason }}
                                        </p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap font-medium text-gray-900 tabular-nums dark:text-white">
                                    Rp {{ number_format((float) $enrollment->course->price, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <x-status-badge class="enrollment-status" :data-state="$enrollment->status->value" :status="$enrollment->status" />
                                </td>
                                <td class="px-5 py-4">
                                    @if ($payment)
                                        <div class="space-y-1">
                                            @if ($payment->status === \App\Enums\VerificationStatus::APPROVED)
                                                <span class="enrollment-status enrollment-paid">Lunas</span>
                                            @else
                                                <x-status-badge class="enrollment-status" :data-state="$payment->status->value" :status="$payment->status" />
                                            @endif
                                            @if ($payment->status === \App\Enums\VerificationStatus::REJECTED && $payment->rejection_reason)
                                                <p class="text-xs text-error-700 dark:text-error-400">{{ $payment->rejection_reason }}</p>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-600 dark:text-gray-400">Belum Dibayar</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    @if ($enrollment->status === \App\Enums\VerificationStatus::REJECTED)
                                        <form method="POST" action="{{ route('student.enrollments.reapply', $enrollment) }}" class="inline" x-data="{ submitting: false }" @submit="submitting = true">
                                            @csrf
                                            <button type="submit" :disabled="submitting" class="inline-flex min-h-11 items-center rounded-lg bg-brand-600 px-3.5 py-2 text-xs font-medium text-white transition-colors hover:bg-brand-700 disabled:opacity-60 sm:min-h-10">
                                                <span x-text="submitting ? 'Mengirim...' : 'Ajukan Ulang'">Ajukan Ulang</span>
                                            </button>
                                        </form>
                                    @elseif ($enrollment->status === \App\Enums\VerificationStatus::APPROVED && Route::has('student.payments.create'))
                                        @if (! $payment || $payment->status === \App\Enums\VerificationStatus::REJECTED)
                                            <a href="{{ route('student.payments.create', $enrollment) }}" class="inline-flex min-h-11 items-center rounded-lg bg-brand-600 px-3.5 py-2 text-xs font-medium text-white transition-colors hover:bg-brand-700 sm:min-h-10">
                                                {{ $payment ? 'Unggah Ulang Bukti' : 'Konfirmasi Bayar' }}
                                            </a>
                                        @else
                                            <a href="{{ route('student.payments.create', $enrollment) }}" class="inline-flex min-h-11 items-center rounded-lg border border-gray-200 px-3.5 py-2 text-xs font-medium text-gray-700 transition-colors hover:bg-gray-50 sm:min-h-10 dark:border-gray-700 dark:text-gray-300 dark:hover:bg-gray-800">
                                                Detail Pembayaran
                                            </a>
                                        @endif
                                    @else
                                        <span class="text-xs text-gray-500 dark:text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-sm text-gray-600 dark:text-gray-400">
                                    Anda belum mendaftar kelas apa pun.
                                    <a href="{{ route('student.courses.index') }}" class="ml-1 font-medium text-brand-600 hover:underline dark:text-brand-400">Lihat daftar kelas tersedia</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($enrollments->hasPages())
                <div class="border-t border-gray-100 px-5 py-4 dark:border-gray-800">
                    {{ $enrollments->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection