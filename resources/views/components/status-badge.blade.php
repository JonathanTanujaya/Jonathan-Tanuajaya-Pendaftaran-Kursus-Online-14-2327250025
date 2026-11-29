@props(['status'])

@php
    $value = $status instanceof \BackedEnum ? $status->value : (string) $status;

    [$label, $classes] = match ($value) {
        'approved' => ['Disetujui', 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500'],
        'rejected' => ['Ditolak', 'bg-error-50 text-error-600 dark:bg-error-500/15 dark:text-error-500'],
        'pending' => ['Menunggu Verifikasi', 'bg-warning-50 text-warning-600 dark:bg-warning-500/15 dark:text-warning-500'],
        'active' => ['Aktif', 'bg-success-50 text-success-600 dark:bg-success-500/15 dark:text-success-500'],
        'inactive' => ['Nonaktif', 'bg-gray-100 text-gray-700 dark:bg-white/10 dark:text-gray-300'],
        default => [ucfirst($value), 'bg-gray-100 text-gray-700 dark:bg-white/10 dark:text-gray-300'],
    };
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-lg px-2.5 py-0.5 text-xs font-medium {$classes}"]) }}>
    {{ $label }}
</span>
