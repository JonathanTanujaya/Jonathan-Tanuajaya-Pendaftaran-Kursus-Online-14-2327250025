@props(['course', 'href', 'enrollment' => null, 'linkLabel' => 'Lihat Detail'])
@php($remaining = $course->remainingQuota())
<article {{ $attributes->class(['kelasin-course-card']) }}>
    {{-- Area foto kosong. Isi src dan alt gambar di sini saat aset sudah siap. --}}
    <div class="course-card-media" aria-hidden="true"><span class="course-card-label">KELASIN COURSE</span></div>
    <div class="course-card-content">
        <h3>{{ $course->name }}</h3>
        <dl class="course-card-meta">
            <div><dt>Jadwal</dt><dd>{{ $course->schedule }}</dd></div>
            <div><dt>Sisa kuota</dt><dd>{{ $remaining }} / {{ $course->quota }} kursi</dd></div>
        </dl>
        @if ($enrollment)
            <div class="course-card-enrollment"><span>Status Pendaftaran</span><x-status-badge :status="$enrollment->status" /></div>
        @endif
        <div class="course-card-footer">
            <strong>Rp {{ number_format((float) $course->price, 0, ',', '.') }}</strong>
            <span class="course-card-availability {{ $remaining > 0 ? 'is-available' : 'is-full' }}">{{ $remaining > 0 ? 'Tersedia' : 'Penuh' }}</span>
            <a href="{{ $href }}">{{ $linkLabel }}<span class="sr-only">: {{ $course->name }}</span></a>
        </div>
    </div>
</article>
