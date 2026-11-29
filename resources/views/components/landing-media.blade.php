@props(['src' => null, 'alt' => '', 'loading' => 'lazy'])

{{-- Area kosong disengaja. Berikan src dan alt saat aset final tersedia. --}}
<div {{ $attributes->class(['landing-media']) }} @if (! $src) aria-hidden="true" @endif>
    @if ($src)
        <img src="{{ $src }}" alt="{{ $alt }}" loading="{{ $loading }}" decoding="async">
    @endif
</div>
