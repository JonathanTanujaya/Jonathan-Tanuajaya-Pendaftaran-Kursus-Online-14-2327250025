@php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin() ?? false;

    $navItems = $isAdmin
        ? [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'icon' => 'home'],
            ['label' => 'Verifikasi Akun', 'route' => 'admin.accounts.index', 'active' => 'admin.accounts.*', 'icon' => 'users'],
            ['label' => 'Verifikasi Kelas', 'route' => 'admin.enrollments.index', 'active' => 'admin.enrollments.*', 'icon' => 'book'],
            ['label' => 'Verifikasi Pembayaran', 'route' => 'admin.payments.index', 'active' => 'admin.payments.*', 'icon' => 'receipt'],
            ['label' => 'Pengumuman', 'route' => 'admin.announcements.index', 'active' => 'admin.announcements.*', 'icon' => 'megaphone'],
        ]
        : [
            ['label' => 'Dashboard', 'route' => 'student.dashboard', 'active' => 'student.dashboard', 'icon' => 'home'],
            ['label' => 'Status Akun', 'route' => 'student.account-status', 'active' => 'student.account-status', 'icon' => 'shield'],
            ['label' => 'Daftar Kelas', 'route' => 'student.courses.index', 'active' => 'student.courses.*', 'icon' => 'book'],
            ['label' => 'Pendaftaran Saya', 'route' => 'student.enrollments.index', 'active' => 'student.enrollments.*', 'icon' => 'clipboard'],
            ['label' => 'Pengumuman', 'route' => 'student.announcements.index', 'active' => 'student.announcements.*', 'icon' => 'megaphone'],
        ];
@endphp

<aside
    id="sidebar"
    aria-label="Navigasi utama"
    class="fixed top-0 left-0 z-50 flex h-screen flex-col border-r border-gray-200 bg-white px-4 transition-[width,transform] duration-200 ease-out dark:border-gray-800 dark:bg-gray-900"
    :class="[
        ($store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen) ? 'w-[280px]' : 'w-[80px]',
        $store.sidebar.isMobileOpen ? 'translate-x-0' : '-translate-x-full xl:translate-x-0'
    ]"
    @mouseenter="if (!$store.sidebar.isExpanded) $store.sidebar.setHovered(true)"
    @mouseleave="$store.sidebar.setHovered(false)"
>
    <div
        class="flex h-16 items-center"
        :class="($store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen) ? 'justify-between px-2' : 'justify-center'"
    >
        <a href="{{ route('home') }}" aria-label="Beranda Kelasin" class="flex items-center gap-2.5 rounded-lg">
            <span class="flex size-8 shrink-0 items-center justify-center rounded-lg bg-brand-600 text-white">
                <svg width="18" height="18" class="size-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 6.75A2.75 2.75 0 0 1 6.75 4h10.5A2.75 2.75 0 0 1 20 6.75v10.5A2.75 2.75 0 0 1 17.25 20H6.75A2.75 2.75 0 0 1 4 17.25V6.75Zm4.5 2.75h7m-7 3.5h7m-7 3.5h4.5" />
                </svg>
            </span>
            <span
                x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                class="text-lg font-semibold tracking-tight text-gray-900 dark:text-white"
            >
                Kelasin
            </span>
        </a>

        <button
            type="button"
            x-show="$store.sidebar.isMobileOpen"
            @click="$store.sidebar.setMobileOpen(false)"
            aria-label="Tutup menu navigasi"
            class="inline-flex size-11 items-center justify-center rounded-lg text-gray-600 hover:bg-gray-100 xl:hidden dark:text-gray-300 dark:hover:bg-gray-800"
            x-cloak
        >
            <svg width="20" height="20" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div class="no-scrollbar flex flex-1 flex-col overflow-y-auto pt-4 pb-6">
        <div
            x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
            class="mb-2 px-3 text-xs font-medium text-gray-500 dark:text-gray-400"
        >
            {{ $isAdmin ? 'Menu Admin' : 'Menu Peserta' }}
        </div>

        <nav class="space-y-1">
            @foreach ($navItems as $item)
                @php
                    $isActive = request()->routeIs($item['active']);
                @endphp
                <a
                    href="{{ route($item['route']) }}"
                    title="{{ $item['label'] }}"
                    aria-label="{{ $item['label'] }}"
                    @if ($isActive) aria-current="page" @endif
                    @class([
                        'menu-item min-h-11 xl:min-h-10',
                        'menu-item-active' => $isActive,
                        'menu-item-inactive' => ! $isActive,
                    ])
                    :class="($store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen) ? 'justify-start' : 'xl:justify-center'"
                >
                    <span class="flex size-5 shrink-0 items-center justify-center {{ $isActive ? 'text-brand-700 dark:text-brand-300' : 'text-gray-500 dark:text-gray-400' }}">
                        @switch($item['icon'])
                            @case('home')
                                <svg width="18" height="18" class="size-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 10.5 12 3l9 7.5V20a1 1 0 0 1-1 1h-5.5v-6h-5v6H4a1 1 0 0 1-1-1v-9.5Z" />
                                </svg>
                                @break
                            @case('users')
                                <svg width="18" height="18" class="size-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 1 1-8 0 4 4 0 0 1 8 0Zm-11 13a7 7 0 0 1 14 0" />
                                </svg>
                                @break
                            @case('shield')
                                <svg width="18" height="18" class="size-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 3 4.5 6v5.25c0 4.5 3.15 8.6 7.5 9.75 4.35-1.15 7.5-5.25 7.5-9.75V6L12 3Zm-2.25 9 1.5 1.5 3-3" />
                                </svg>
                                @break
                            @case('book')
                                <svg width="18" height="18" class="size-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 5.25A2.25 2.25 0 0 1 6.75 3H19.5v16.5H6.75A2.25 2.25 0 0 0 4.5 21V5.25Zm0 14.25h15" />
                                </svg>
                                @break
                            @case('clipboard')
                                <svg width="18" height="18" class="size-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V7a2 2 0 0 0-2-2h-2M9 5a2 2 0 0 1 2-2h2a2 2 0 0 1 2 2M9 5h6m-6 7h6m-6 4h4" />
                                </svg>
                                @break
                            @case('receipt')
                                <svg width="18" height="18" class="size-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 4.5h14v15l-2.5-1.5-2.25 1.5L12 18l-2.25 1.5L7.5 18 5 19.5v-15Zm3.5 4.5h7m-7 3.5h5" />
                                </svg>
                                @break
                            @case('megaphone')
                                <svg width="18" height="18" class="size-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M18 8.5v7M5 10.5h3.5l7-4v11l-7-4H5a1.5 1.5 0 0 1-1.5-1.5v0A1.5 1.5 0 0 1 5 10.5Zm3.5 3v4.25a1.25 1.25 0 0 0 2.5 0V14" />
                                </svg>
                                @break
                        @endswitch
                    </span>
                    <span
                        x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                        class="truncate"
                    >
                        {{ $item['label'] }}
                    </span>
                </a>
            @endforeach
        </nav>

        <div class="mt-auto border-t border-gray-200 pt-4 dark:border-gray-800">
            <a
                href="{{ route('home') }}"
                title="Beranda Publik"
                aria-label="Beranda Publik"
                class="menu-item menu-item-inactive min-h-11 xl:min-h-10"
                :class="($store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen) ? 'justify-start' : 'xl:justify-center'"
            >
                <span class="flex size-5 shrink-0 items-center justify-center text-gray-500 dark:text-gray-400">
                    <svg width="18" height="18" class="size-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M14 5h5v5m0-5-9 9m-4-5v9a1 1 0 0 0 1 1h9" />
                    </svg>
                </span>
                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen">
                    Beranda Publik
                </span>
            </a>
        </div>
    </div>
</aside>