@extends('layouts.app')

@section('title', 'Dashboard Admin | Kelasin')
@section('page_title', 'Dashboard Admin')

@section('content')
    <div class="space-y-6">
        {{-- Antrean Verifikasi Utama --}}
        <section aria-label="Antrean verifikasi">
            <h1 class="mb-3 text-base font-semibold text-gray-900 dark:text-white">Antrean Verifikasi</h1>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">
                <a href="{{ route('admin.accounts.index', ['status' => 'pending']) }}" class="rounded-xl border border-gray-200 bg-white p-5 transition-colors hover:border-brand-300 dark:border-gray-800 dark:bg-gray-900 dark:hover:border-brand-500/40">
                    <p class="text-xs font-medium text-gray-600 dark:text-gray-400">Akun Menunggu Verifikasi</p>
                    <p class="mt-2 text-3xl font-semibold text-warning-700 tabular-nums dark:text-warning-500">{{ $stats['pending_accounts'] }}</p>
                    <p class="mt-2 text-xs font-medium text-brand-600 dark:text-brand-400">Buka daftar akun &rarr;</p>
                </a>

                <a href="{{ route('admin.enrollments.index', ['status' => 'pending']) }}" class="rounded-xl border border-gray-200 bg-white p-5 transition-colors hover:border-brand-300 dark:border-gray-800 dark:bg-gray-900 dark:hover:border-brand-500/40">
                    <p class="text-xs font-medium text-gray-600 dark:text-gray-400">Pendaftaran Kelas Pending</p>
                    <p class="mt-2 text-3xl font-semibold text-brand-600 tabular-nums dark:text-brand-400">{{ $stats['pending_enrollments'] }}</p>
                    <p class="mt-2 text-xs font-medium text-brand-600 dark:text-brand-400">Buka verifikasi kelas &rarr;</p>
                </a>

                <a href="{{ route('admin.payments.index', ['status' => 'pending']) }}" class="rounded-xl border border-gray-200 bg-white p-5 transition-colors hover:border-brand-300 dark:border-gray-800 dark:bg-gray-900 dark:hover:border-brand-500/40">
                    <p class="text-xs font-medium text-gray-600 dark:text-gray-400">Pembayaran Menunggu Verifikasi</p>
                    <p class="mt-2 text-3xl font-semibold text-warning-700 tabular-nums dark:text-warning-500">{{ $stats['pending_payments'] }}</p>
                    <p class="mt-2 text-xs font-medium text-brand-600 dark:text-brand-400">Buka bukti pembayaran &rarr;</p>
                </a>
            </div>
        </section>

        {{-- Antrean Akun Terbaru + Ringkasan Data Aktif --}}
        <div class="grid grid-cols-12 gap-6">
            <section class="col-span-12 rounded-xl border border-gray-200 bg-white p-5 sm:p-6 lg:col-span-8 dark:border-gray-800 dark:bg-gray-900">
                <div class="mb-4 flex items-center justify-between gap-3">
                    <h2 class="text-base font-semibold text-gray-900 dark:text-white">Akun Peserta Terbaru Menunggu Verifikasi</h2>
                    <a href="{{ route('admin.accounts.index') }}" class="shrink-0 text-sm font-medium text-brand-600 hover:text-brand-700 dark:text-brand-400">
                        Kelola Semua
                    </a>
                </div>

                @if ($recentPendingAccounts->isEmpty())
                    <p class="py-4 text-sm text-gray-600 dark:text-gray-400">Tidak ada akun yang menunggu verifikasi saat ini.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                            <thead>
                                <tr class="text-left text-xs font-medium text-gray-500 dark:text-gray-400">
                                    <th class="py-3 pr-4">Nama</th>
                                    <th class="py-3 pr-4">Email</th>
                                    <th class="py-3 pr-4">Tanggal Daftar</th>
                                    <th class="py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                                @foreach ($recentPendingAccounts as $account)
                                    <tr class="hover:bg-gray-50/70 dark:hover:bg-white/[0.02]">
                                        <td class="py-3 pr-4 font-medium text-gray-900 dark:text-white">{{ $account->name }}</td>
                                        <td class="py-3 pr-4 text-gray-600 dark:text-gray-300">{{ $account->email }}</td>
                                        <td class="py-3 pr-4 whitespace-nowrap text-gray-600 tabular-nums dark:text-gray-400">{{ $account->created_at?->translatedFormat('d M Y, H:i') }}</td>
                                        <td class="py-3 whitespace-nowrap"><x-status-badge :status="$account->account_status" /></td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            <aside aria-label="Ringkasan data aktif" class="col-span-12 flex flex-col justify-between rounded-xl border border-gray-200 bg-white p-5 sm:p-6 lg:col-span-4 dark:border-gray-800 dark:bg-gray-900">
                <div>
                    <h2 class="text-base font-semibold text-gray-900 dark:text-white">Ringkasan Data Aktif</h2>
                    <dl class="mt-4 divide-y divide-gray-100 text-sm dark:divide-gray-800">
                        <div class="flex items-center justify-between py-3">
                            <dt class="text-gray-600 dark:text-gray-400">Student Disetujui</dt>
                            <dd class="font-semibold text-success-700 tabular-nums dark:text-success-500">{{ $stats['approved_students'] }}</dd>
                        </div>
                        <div class="flex items-center justify-between py-3">
                            <dt class="text-gray-600 dark:text-gray-400">Kelas Aktif</dt>
                            <dd class="font-semibold text-gray-900 tabular-nums dark:text-white">{{ $stats['active_courses'] }}</dd>
                        </div>
                        <div class="flex items-center justify-between py-3">
                            <dt class="text-gray-600 dark:text-gray-400">Total Pengumuman</dt>
                            <dd class="font-semibold text-gray-900 tabular-nums dark:text-white">{{ $stats['announcements'] }}</dd>
                        </div>
                    </dl>
                </div>

                <div class="mt-4 border-t border-gray-100 pt-4 dark:border-gray-800">
                    <a href="{{ route('admin.announcements.create') }}" class="flex min-h-11 w-full items-center justify-center rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-700 dark:text-gray-200 dark:hover:bg-gray-800">
                        Buat Pengumuman Baru
                    </a>
                </div>
            </aside>
        </div>
    </div>
@endsection