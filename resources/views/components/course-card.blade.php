@props(['course', 'href', 'enrollment' => null, 'linkLabel' => 'Lihat Detail', 'image' => null])
@php($remaining = $course->remainingQuota())
<article {{ $attributes->class(['kelasin-course-card']) }}>
    <div class="course-card-media" @if (! $image) aria-hidden="true" @endif>
        @if ($image)
            <img src="{{ $image }}" alt="{{ $course->name }}" loading="lazy" decoding="async">
        @endif
        <span class="course-card-label" aria-hidden="true">KELASIN COURSE</span>
    </div>
    <div class="course-card-content">
        <h3>{{ $course->name }}</h3>
        <x-course-level-badge :level="$course->level" />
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
