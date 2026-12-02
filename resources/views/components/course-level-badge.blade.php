@props(['level'])

<span @class([
    'mt-1 inline-flex w-fit self-start rounded-full px-2.5 py-1 text-xs font-semibold',
    'bg-emerald-100 text-emerald-800 dark:bg-emerald-950 dark:text-emerald-200' => $level === 'Pemula',
    'bg-blue-100 text-blue-800 dark:bg-blue-950 dark:text-blue-200' => $level === 'Menengah',
    'bg-violet-100 text-violet-800 dark:bg-violet-950 dark:text-violet-200' => $level === 'Lanjut',
])><span class="sr-only">Level kursus: </span>{{ $level }}</span>
