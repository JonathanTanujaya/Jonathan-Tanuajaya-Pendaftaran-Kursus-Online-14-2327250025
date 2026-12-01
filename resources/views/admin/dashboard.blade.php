@extends('layouts.app')

@section('title', 'Dashboard Admin | Kelasin')
@section('page_title', 'Dashboard Admin')

@section('content')
    <div class="admin-overview">
        <div class="admin-overview-heading">
            <h1>Ringkasan Data Aktif</h1>
            <a class="admin-primary-button" href="{{ route('admin.announcements.create') }}">Buat Pengumuman Baru <span aria-hidden="true">+</span></a>
        </div>
        <section class="admin-summary-grid" aria-label="Ringkasan data aktif">
            @foreach ([['approved_students', 'Peserta Disetujui', 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M16 3a4 4 0 0 1 0 8m6 10v-2a4 4 0 0 0-3-3.87'], ['active_courses', 'Kelas Aktif', 'm2 8 10-5 10 5-10 5L2 8Zm4 2v7l6 3 6-3v-7'], ['announcements', 'Total Pengumuman', 'm3 10 15-6v16L3 14v-4Zm3 5 2 6h4l-2-5M21 9v6']] as [$key, $label, $icon])
                <div class="admin-summary-card">
                    <span class="admin-summary-icon" aria-hidden="true"><svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="{{ $icon }}"/>@if ($key === 'approved_students')<circle cx="9" cy="7" r="4"/>@endif</svg></span>
                    <div><p>{{ $label }}</p><strong>{{ $stats[$key] }}</strong></div>
                </div>
            @endforeach
        </section>

        <h2 class="admin-queue-title">Antrean Verifikasi</h2>
        <div class="admin-queue-grid">
            @php
                $queues = [
                    ['title' => 'Akun Peserta', 'count' => $stats['pending_accounts'], 'url' => route('admin.accounts.index', ['status' => 'pending']), 'items' => $recentPendingAccounts, 'kind' => 'account', 'empty' => 'Tidak ada akun yang menunggu verifikasi.'],
                    ['title' => 'Pendaftaran Kelas', 'count' => $stats['pending_enrollments'], 'url' => route('admin.enrollments.index', ['status' => 'pending']), 'items' => $recentPendingEnrollments, 'kind' => 'enrollment', 'empty' => 'Tidak ada pendaftaran kelas yang menunggu verifikasi.'],
                    ['title' => 'Pembayaran', 'count' => $stats['pending_payments'], 'url' => route('admin.payments.index', ['status' => 'pending']), 'items' => $recentPendingPayments, 'kind' => 'payment', 'empty' => 'Tidak ada pembayaran yang menunggu verifikasi.'],
                ];
            @endphp
            @foreach ($queues as $queue)
                <section class="admin-queue-card">
                    <header><div><h3>{{ $queue['title'] }}</h3><p>Menunggu verifikasi <span class="admin-queue-count">{{ $queue['count'] }}</span></p></div><a href="{{ $queue['url'] }}" class="admin-outline-button">Kelola Semua</a></header>
                    @if ($queue['items']->isEmpty())
                        <div class="admin-queue-empty">
                            <svg aria-hidden="true" width="72" height="72" viewBox="0 0 72 72" fill="none"><ellipse cx="36" cy="59" rx="28" ry="6" fill="currentColor" opacity=".09"/><path d="M13 35 24 19h24l11 16v20H13V35Z" fill="currentColor" opacity=".16"/><path d="M13 35h14l5 7h8l5-7h14" stroke="currentColor" stroke-width="2" stroke-linejoin="round"/><path d="m27 10-3-5m12 3V2m9 8 3-5" stroke="currentColor" stroke-width="3" stroke-linecap="round"/></svg>
                            <p>{{ $queue['empty'] }}</p>
                        </div>
                    @else
                        <ul class="admin-queue-list">
                            @foreach ($queue['items'] as $item)
                                <li>
                                    @if ($queue['kind'] === 'account')
                                        <strong>{{ $item->name }}</strong><p>{{ $item->email }}</p>
                                    @elseif ($queue['kind'] === 'enrollment')
                                        <strong>{{ $item->user?->name }}</strong><p>{{ $item->course?->name }}</p>
                                    @else
                                        <strong>{{ $item->enrollment?->user?->name }}</strong><p>{{ $item->enrollment?->course?->name }}</p><span class="admin-payment-amount">Rp {{ number_format((float) $item->amount, 0, ',', '.') }}</span>
                                    @endif
                                    <time datetime="{{ $item->created_at?->toIso8601String() }}">{{ $item->created_at?->translatedFormat('d M Y, H:i') }}</time>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </section>
            @endforeach
        </div>
    </div>
@endsection
