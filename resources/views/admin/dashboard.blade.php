@extends('layouts.app')

@section('title', 'Dashboard Admin — Kelasin')
@section('page_title', 'Dashboard Admin')

@section('content')
    <div class="space-y-6">
        <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <a href="{{ route('admin.accounts.index', ['status' => 'pending']) }}" class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs transition hover:border-brand-300 dark:border-gray-800 dark:bg-gray-900">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Akun Menunggu Verifikasi</p>
                <p class="mt-2 text-3xl font-bold text-warning-600 dark:text-warning-500">{{ $stats['pending_accounts'] }}</p>
            </a>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Student Disetujui</p>
                <p class="mt-2 text-3xl font-bold text-success-600 dark:text-success-500">{{ $stats['approved_students'] }}</p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Pendaftaran Kelas Pending</p>
                <p class="mt-2 text-3xl font-bold text-brand-600 dark:text-brand-400">{{ $stats['pending_enrollments'] }}</p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Pembayaran Menunggu Verifikasi</p>
                <p class="mt-2 text-3xl font-bold text-warning-600 dark:text-warning-500">{{ $stats['pending_payments'] }}</p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Kelas Aktif</p>
                <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['active_courses'] }}</p>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
                <p class="text-xs font-medium text-gray-500 dark:text-gray-400">Total Pengumuman</p>
                <p class="mt-2 text-3xl font-bold text-gray-900 dark:text-white">{{ $stats['announcements'] }}</p>
            </div>
        </div>

        <div class="rounded-2xl border border-gray-200 bg-white p-6 shadow-theme-xs dark:border-gray-800 dark:bg-gray-900">
            <div class="mb-4 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-gray-900 dark:text-white">Akun Peserta Terbaru Menunggu Verifikasi</h2>
                <a href="{{ route('admin.accounts.index') }}" class="text-sm font-medium text-brand-500 hover:text-brand-600">
                    Kelola Semua &rarr;
                </a>
            </div>

            @if ($recentPendingAccounts->isEmpty())
                <p class="text-sm text-gray-500 dark:text-gray-400">Tidak ada akun yang menunggu verifikasi.</p>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm dark:divide-gray-800">
                        <thead>
                            <tr class="text-left text-xs font-medium tracking-wider text-gray-500 uppercase dark:text-gray-400">
                                <th class="py-3 pr-4">Nama</th>
                                <th class="py-3 pr-4">Email</th>
                                <th class="py-3 pr-4">Tanggal Daftar</th>
                                <th class="py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @foreach ($recentPendingAccounts as $account)
                                <tr>
                                    <td class="py-3 pr-4 font-medium text-gray-900 dark:text-white">{{ $account->name }}</td>
                                    <td class="py-3 pr-4 text-gray-600 dark:text-gray-300">{{ $account->email }}</td>
                                    <td class="py-3 pr-4 text-gray-500 dark:text-gray-400">{{ $account->created_at?->translatedFormat('d M Y, H:i') }}</td>
                                    <td class="py-3"><x-status-badge :status="$account->account_status" /></td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
