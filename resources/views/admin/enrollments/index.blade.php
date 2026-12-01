@extends('layouts.app')

@section('title', 'Verifikasi Pendaftaran Kelas | Kelasin')
@section('page_title', 'Verifikasi Pendaftaran Kelas')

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
                <h1 class="text-xl font-semibold text-gray-900 dark:text-white">Verifikasi Pendaftaran Kelas</h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Kuota kelas terpakai saat pendaftaran disetujui Admin</p>
            </div>

            <x-status-tabs route="admin.enrollments.index" :status-filter="$statusFilter" />
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                    <thead class="bg-gray-50 dark:bg-gray-800/60">
                        <tr class="text-left text-xs font-medium text-gray-600 dark:text-gray-300">
                            <th class="px-5 py-3.5">Peserta</th>
                            <th class="px-5 py-3.5">Kelas &amp; Sisa Kuota</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Catatan</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($enrollments as $enrollment)
                            @php
                                $remaining = $enrollment->course->remainingQuota();
                            @endphp
                            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                                <td class="px-5 py-4">
                                    <div class="verification-person">
                                        <span class="verification-avatar" aria-hidden="true">{{ Str::upper(Str::substr($enrollment->user->name, 0, 1)) }}</span>
                                        <div class="verification-person-copy">
                                    <p class="font-medium text-gray-900 dark:text-white">{{ $enrollment->user->name }}</p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">{{ $enrollment->user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-gray-900 dark:text-white">{{ $enrollment->course->name }}</p>
                                    <p class="text-xs tabular-nums {{ $remaining > 0 ? 'text-gray-600 dark:text-gray-400' : 'text-error-700 dark:text-error-400' }}">
                                        Sisa Kuota: {{ $remaining }} / {{ $enrollment->course->quota }}
                                    </p>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <x-status-badge class="verification-badge" :data-state="$enrollment->status->value" :status="$enrollment->status" />
                                </td>
                                <td class="max-w-xs px-5 py-4 text-xs text-gray-600 dark:text-gray-400">
                                    @if ($enrollment->status === \App\Enums\VerificationStatus::REJECTED && $enrollment->rejection_reason)
                                        <span class="text-error-700 dark:text-error-400">{{ $enrollment->rejection_reason }}</span>
                                    @elseif ($enrollment->verified_at)
                                        Diverifikasi {{ $enrollment->verified_at->translatedFormat('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    @if ($enrollment->status === \App\Enums\VerificationStatus::PENDING)
                                        <div class="inline-flex items-center gap-2">
                                            <form method="POST" action="{{ route('admin.enrollments.approve', $enrollment) }}" x-data="{ submitting: false }" @submit="submitting = true">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" :disabled="submitting" class="verification-approve inline-flex min-h-11 items-center rounded-lg bg-success-700 px-3.5 py-2 text-xs font-medium text-white transition-colors hover:bg-success-800 disabled:opacity-60 sm:min-h-10">
                                                    <span x-text="submitting ? 'Memproses...' : 'Setujui'">Setujui</span>
                                                </button>
                                            </form>

                                            <button
                                                type="button"
                                                @click="openReject('{{ route('admin.enrollments.reject', $enrollment) }}', @js($enrollment->user->name . ' · ' . $enrollment->course->name))"
                                                class="verification-reject inline-flex min-h-11 items-center rounded-lg bg-error-600 px-3.5 py-2 text-xs font-medium text-white transition-colors hover:bg-error-700 sm:min-h-10"
                                            >
                                                Tolak
                                            </button>
                                        </div>
                                    @else
                                        <span class="text-xs text-gray-500 dark:text-gray-400">Selesai</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-5 py-8 text-center text-sm text-gray-600 dark:text-gray-400">
                                    Tidak ada data pendaftaran kelas untuk filter ini.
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

        <x-reject-modal
            title="Tolak Pendaftaran Kelas"
            confirm-text="Apakah Anda yakin ingin menolak pendaftaran kelas ini?"
            placeholder="Contoh: Prasyarat kelas belum terpenuhi."
            submit-label="Tolak Pendaftaran"
        />
    </div>
@endsection