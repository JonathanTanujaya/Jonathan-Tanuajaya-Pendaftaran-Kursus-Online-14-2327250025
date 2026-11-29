@php
    $user = auth()->user();
    $isAdmin = $user?->isAdmin() ?? false;

    $navItems = $isAdmin
        ? [
            ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard'],
            ['label' => 'Verifikasi Akun', 'route' => 'admin.accounts.index', 'active' => 'admin.accounts.*'],
            ['label' => 'Verifikasi Kelas', 'route' => 'admin.enrollments.index', 'active' => 'admin.enrollments.*'],
            ['label' => 'Verifikasi Pembayaran', 'route' => 'admin.payments.index', 'active' => 'admin.payments.*'],
            ['label' => 'Pengumuman', 'route' => 'admin.announcements.index', 'active' => 'admin.announcements.*'],
        ]
        : [
            ['label' => 'Dashboard', 'route' => 'student.dashboard', 'active' => 'student.dashboard'],
            ['label' => 'Status Akun', 'route' => 'student.account-status', 'active' => 'student.account-status'],
            ['label' => 'Daftar Kelas', 'route' => 'student.courses.index', 'active' => 'student.courses.*'],
            ['label' => 'Pendaftaran Saya', 'route' => 'student.enrollments.index', 'active' => 'student.enrollments.*'],
            ['label' => 'Pengumuman', 'route' => 'student.announcements.index', 'active' => 'student.announcements.*'],
        ];
@endphp

<aside
    id="sidebar"
    class="fixed top-0 left-0 z-50 flex h-screen flex-col border-r border-gray-200 bg-white px-4 transition-all duration-300 ease-in-out dark:border-gray-800 dark:bg-gray-900"
    :class="[
        ($store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen) ? 'w-[280px]' : 'w-[84px]',
        $store.sidebar.isMobileOpen ? 'translate-x-0' : '-translate-x-full xl:translate-x-0'
    ]"
    @mouseenter="$store.sidebar.setHovered(true)"
    @mouseleave="$store.sidebar.setHovered(false)"
>
    <div
        class="flex items-center py-6"
        :class="($store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen) ? 'justify-between px-2' : 'justify-center'"
    >
        <a href="{{ route('home') }}" class="flex items-center gap-2.5">
            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-brand-500 text-base font-bold text-white">
                K
            </span>
            <span
                x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                class="text-xl font-bold tracking-tight text-gray-900 dark:text-white"
            >
                Kelasin
            </span>
        </a>
    </div>

    <div class="no-scrollbar flex flex-1 flex-col overflow-y-auto pb-6">
        <div
            x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
            class="mb-3 px-3 text-xs font-medium tracking-wider text-gray-400 uppercase"
        >
            {{ $isAdmin ? 'Menu Admin' : 'Menu Peserta' }}
        </div>

        <nav class="space-y-1">
            @foreach ($navItems as $item)
                @php
                    $href = Route::has($item['route']) ? route($item['route']) : '#';
                    $isActive = request()->routeIs($item['active']);
                    $isReady = Route::has($item['route']);
                @endphp
                <a
                    href="{{ $href }}"
                    @class([
                        'menu-item',
                        'menu-item-active' => $isActive,
                        'menu-item-inactive' => ! $isActive,
                        'opacity-50 pointer-events-none' => ! $isReady,
                    ])
                    :class="($store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen) ? 'justify-start' : 'xl:justify-center'"
                >
                    <span class="flex h-5 w-5 shrink-0 items-center justify-center">
                        <span class="h-2 w-2 rounded-full {{ $isActive ? 'bg-brand-500' : 'bg-gray-400' }}"></span>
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
                class="menu-item menu-item-inactive"
                :class="($store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen) ? 'justify-start' : 'xl:justify-center'"
            >
                <span class="flex h-5 w-5 shrink-0 items-center justify-center text-xs font-semibold">↗</span>
                <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen">
                    Beranda Publik
                </span>
            </a>
        </div>
    </div>
</aside>
