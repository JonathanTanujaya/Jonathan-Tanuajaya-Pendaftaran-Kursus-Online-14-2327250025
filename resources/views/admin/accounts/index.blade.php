@extends('layouts.app')

@section('title', 'Verifikasi Akun Peserta | Kelasin')
@section('page_title', 'Verifikasi Akun Peserta')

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
                <h1 class="text-xl font-semibold text-gray-900 dark:text-white">Daftar Akun Student</h1>
                <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">Setujui atau tolak pendaftaran akun calon peserta kursus</p>
            </div>

            <x-status-tabs route="admin.accounts.index" :status-filter="$statusFilter" />
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-gray-900">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                    <thead class="bg-gray-50 dark:bg-gray-800/60">
                        <tr class="text-left text-xs font-medium text-gray-600 dark:text-gray-300">
                            <th class="px-5 py-3.5">Peserta</th>
                            <th class="px-5 py-3.5">Telepon</th>
                            <th class="px-5 py-3.5">Status</th>
                            <th class="px-5 py-3.5">Catatan</th>
                            <th class="px-5 py-3.5 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        @forelse ($accounts as $account)
                            <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                                <td class="px-5 py-4">
                                    <div class="verification-person">
                                        <span class="verification-avatar" aria-hidden="true">{{ Str::upper(Str::substr($account->name, 0, 1)) }}</span>
                                        <div class="verification-person-copy">
                                    <p class="font-medium text-gray-900 dark:text-white">{{ $account->name }}</p>
                                    <p class="text-xs text-gray-600 dark:text-gray-400">{{ $account->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-5 py-4 whitespace-nowrap text-gray-600 tabular-nums dark:text-gray-300">{{ $account->phone ?: '-' }}</td>
                                <td class="px-5 py-4 whitespace-nowrap">
                                    <x-status-badge class="verification-badge" :data-state="$account->account_status->value" :status="$account->account_status" />
                                </td>
                                <td class="max-w-xs px-5 py-4 text-xs text-gray-600 dark:text-gray-400">
                                    @if ($account->account_status === \App\Enums\VerificationStatus::REJECTED && $account->rejection_reason)
                                        <span class="text-error-700 dark:text-error-400">{{ $account->rejection_reason }}</span>
                                    @elseif ($account->verified_at)
                                        Diverifikasi {{ $account->verified_at->translatedFormat('d M Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-right whitespace-nowrap">
                                    @if ($account->account_status === \App\Enums\VerificationStatus::PENDING)
                                        <div class="inline-flex items-center gap-2">
                                            <form method="POST" action="{{ route('admin.accounts.approve', $account) }}" x-data="{ submitting: false }" @submit="submitting = true">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    :disabled="submitting"
                                                    class="verification-approve inline-flex min-h-11 items-center rounded-lg bg-success-700 px-3.5 py-2 text-xs font-medium text-white transition-colors hover:bg-success-800 disabled:opacity-60 sm:min-h-10"
                                                >
                                                    <span x-text="submitting ? 'Memproses...' : 'Setujui'">Setujui</span>
                                                </button>
                                            </form>

                                            <button
                                                type="button"
                                                @click="openReject('{{ route('admin.accounts.reject', $account) }}', @js($account->name))"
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
                                    Tidak ada data akun peserta untuk filter ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($accounts->hasPages())
                <div class="border-t border-gray-100 px-5 py-4 dark:border-gray-800">
                    {{ $accounts->links() }}
                </div>
            @endif
        </div>

        <x-reject-modal
            title="Tolak Akun Peserta"
            confirm-text="Apakah Anda yakin ingin menolak akun peserta ini?"
            placeholder="Contoh: Nomor telepon tidak aktif atau nama tidak sesuai identitas."
            submit-label="Tolak Akun"
        />
    </div>
@endsection