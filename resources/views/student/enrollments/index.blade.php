@extends('layouts.app')

@section('title', 'Pendaftaran Saya — Kelasin')
@section('page_title', 'Pendaftaran Kelas Saya')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">
            <div>
                <h1 class="text-xl font-bold text-gray-900 dark:text-white">Status Pendaftaran Kelas</h1>
                <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Pantau verifikasi kelas dan status pembayaran Anda.</p>
            </div>
            <a href="{{ route('student.courses.index') }}" class="inline-flex items-center justify-center rounded-lg bg-brand-500 px-4 py-2.5 text-sm font-medium text-white hover:bg-brand-600">
                Jelajahi Kelas
            </a>
        </div>

        <div class="overflow-hidden rounded-2xl border border-gray-200 bg-white shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                    <thead class="bg-gray-50 dark:bg-gray-800/60">
                        <tr class="text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-400">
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
                            <tr>
                                <td class="px-5 py-4">
                                    <a href="{{ route('student.courses.show', $enrollment->course) }}" class="font-medium text-gray-900 hover:text-brand-500 dark:text-white">
                                        {{ $enrollment->course->name }}
                                    </a>
                                    <p class="text-xs text-gray-500 dark:text-gray-400">{{ $enrollment->course->schedule }}</p>
                                    @if ($enrollment->status === \App\Enums\VerificationStatus::REJECTED && $enrollment->rejection_reason)
                                        <p class="mt-1 text-xs text-error-600 dark:text-error-500">
                                            Alasan tolak: {{ $enrollment->rejection_reason }}
                                        </p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 font-medium text-gray-900 dark:text-white">
                                    Rp {{ number_format((float) $enrollment->course->price, 0, ',', '.') }}
                                </td>
                                <td class="px-5 py-4">
                                    <x-status-badge :status="$enrollment->status" />
                                </td>
                                <td class="px-5 py-4">
                                    @if ($payment)
                                        <div class="space-y-1">
                                            <x-status-badge :status="$payment->status" />
                                            @if ($payment->status === \App\Enums\VerificationStatus::APPROVED)
                                                <p class="text-xs font-medium text-success-600 dark:text-success-500">Lunas / Pendaftaran Selesai</p>
                                            @elseif ($payment->status === \App\Enums\VerificationStatus::REJECTED && $payment->rejection_reason)
                                                <p class="text-xs text-error-600 dark:text-error-500">{{ $payment->rejection_reason }}</p>
                                            @endif
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-500 dark:text-gray-400">Belum Dibayar</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right">
                                    @if ($enrollment->status === \App\Enums\VerificationStatus::REJECTED)
                                        <form method="POST" action="{{ route('student.enrollments.reapply', $enrollment) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="rounded-lg bg-brand-500 px-3 py-1.5 text-xs font-medium text-white hover:bg-brand-600">
                                                Ajukan Ulang
                                            </button>
                                        </form>
                                    @elseif ($enrollment->status === \App\Enums\VerificationStatus::APPROVED && Route::has('student.payments.create'))
                                        @if (! $payment || $payment->status === \App\Enums\VerificationStatus::REJECTED)
                                            <a href="{{ route('student.payments.create', $enrollment) }}" class="inline-flex rounded-lg bg-brand-500 px-3 py-1.5 text-xs font-medium text-white hover:bg-brand-600">
                                                {{ $payment ? 'Unggah Ulang Bukti' : 'Konfirmasi Bayar' }}
                                            </a>
                                        @else
                                            <a href="{{ route('student.payments.create', $enrollment) }}" class="inline-flex rounded-lg border border-gray-200 px-3 py-1.5 text-xs font-medium text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:text-gray-300">
                                                Detail Pembayaran
                                            </a>
                                        @endif
                                    @else
                                        <span class="text-xs text-gray-400">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-sm text-gray-500 dark:text-gray-400">
                                    Anda belum mendaftar kelas apa pun.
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
