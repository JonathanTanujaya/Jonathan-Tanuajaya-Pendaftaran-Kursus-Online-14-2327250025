@extends('layouts.app')

@section('title', 'Daftar Kelas | Kelasin')
@section('page_title', 'Daftar Kelas')

@section('content')
    <div class="space-y-6">
   

        @if (! auth()->user()->isApproved())
            <div class="rounded-lg border border-warning-100 bg-warning-50 p-4 text-sm text-warning-700 dark:border-warning-500/20 dark:bg-warning-500/10 dark:text-warning-500">
                Akun Anda belum disetujui Admin. Anda dapat melihat daftar kelas, namun pendaftaran hanya tersedia setelah akun berstatus <strong>Disetujui</strong>.
            </div>
        @endif

        @if ($courses->isEmpty())
            <div class="rounded-xl border border-gray-200 bg-white p-10 text-center text-sm text-gray-600 dark:border-gray-800 dark:bg-gray-900 dark:text-gray-400">
                Belum ada kelas aktif saat ini.
            </div>
        @else
            @php
                $courseImages = collect([
                    'images/courses/a.jpg',
                    'images/courses/b.jpg',
                    'images/courses/c.jpg',
                    'images/courses/d.jpg',
                    'images/courses/e.png',
                ])->shuffle()->values();
            @endphp
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($courses as $course)
                    @php
                        $remaining = $course->remainingQuota();
                        $enrollment = $userEnrollments->get($course->id);
                    @endphp
                    <x-course-card
                        :course="$course"
                        :enrollment="$enrollment"
                        :href="route('student.courses.show', $course)"
                        :image="asset($courseImages[$loop->index % $courseImages->count()])"
                    />
                @endforeach
            </div>

            @if ($courses->hasPages())
                <div>{{ $courses->links() }}</div>
            @endif
        @endif
    </div>
@endsection