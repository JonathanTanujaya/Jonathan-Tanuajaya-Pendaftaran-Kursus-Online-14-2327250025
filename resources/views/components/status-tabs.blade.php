@props(['route', 'statusFilter' => null])

@php
    $tabs = [
        null => 'Semua',
        'pending' => 'Menunggu Verifikasi',
        'approved' => 'Disetujui',
        'rejected' => 'Ditolak',
    ];
@endphp

<div class="flex flex-wrap gap-2" role="navigation" aria-label="Filter status">
    @foreach ($tabs as $value => $label)
        @php
            $isActive = ($statusFilter ?? '') === (string) $value;
        @endphp
        <a
            href="{{ $value ? route($route, ['status' => $value]) : route($route) }}"
            @if ($isActive) aria-current="page" @endif
            @class([
                'inline-flex min-h-11 items-center rounded-lg px-4 py-2 text-xs font-medium transition-colors sm:min-h-10',
                'bg-brand-600 text-white' => $isActive,
                'border border-gray-200 bg-white text-gray-700 hover:bg-gray-50 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 dark:hover:bg-gray-800' => ! $isActive,
            ])
        >
            {{ $label }}
        </a>
    @endforeach
</div>