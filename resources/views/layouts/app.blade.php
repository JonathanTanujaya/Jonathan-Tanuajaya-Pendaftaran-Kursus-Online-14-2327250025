<!DOCTYPE html>
<html lang="id" class="h-full bg-gray-50 dark:bg-gray-950">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', config('app.name', 'Kelasin'))</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}" type="image/x-icon">
    <script>
        (function () {
            if (localStorage.getItem('theme') === 'dark') {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        /* Area akun berpindah halaman langsung tanpa efek transisi dokumen. */
        @view-transition { navigation: none; }
        ::view-transition-old(root),
        ::view-transition-new(root) { animation: none !important; }
    </style>
</head>
<body
    class="min-h-screen bg-gray-50 text-gray-800 antialiased dark:bg-gray-950 dark:text-white/90"
    x-data
    @keydown.escape.window="$store.sidebar.setMobileOpen(false)"
>
    <a
        href="#main-content"
        class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-60 focus:rounded-lg focus:bg-brand-600 focus:px-4 focus:py-2 focus:text-sm focus:font-medium focus:text-white"
    >
        Lewati ke konten utama
    </a>

    <div
        class="min-h-screen xl:flex"
        :class="{ 'sidebar-expanded': $store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen }"
    >
        <div
            x-show="$store.sidebar.isMobileOpen"
            @click="$store.sidebar.setMobileOpen(false)"
            class="fixed inset-0 z-40 bg-gray-900/50 xl:hidden"
            x-cloak
        ></div>

        @include('layouts.partials.sidebar')

        <div
            class="flex min-w-0 flex-1 flex-col"
            :class="$store.sidebar.isExpanded || $store.sidebar.isHovered ? 'xl:ml-[280px]' : 'xl:ml-[80px]'"
        >
            @include('layouts.partials.header')

            <main id="main-content" class="mx-auto w-full max-w-(--breakpoint-2xl) flex-1 p-4 md:p-6">
                @yield('content')
            </main>
        </div>
    </div>

    <x-alert />
    @stack('scripts')
</body>
</html>
