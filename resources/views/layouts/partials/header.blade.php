@php
    $user = auth()->user();
@endphp

<header class="sticky top-0 z-30 flex h-16 w-full items-center justify-between border-b border-gray-200 bg-white px-4 md:px-6 dark:border-gray-800 dark:bg-gray-900">
    <div class="flex items-center gap-3">
        <button
            type="button"
            @click.stop="$store.sidebar.toggleExpanded()"
            :aria-expanded="$store.sidebar.isExpanded"
            aria-label="Ubah lebar sidebar"
            class="hidden size-10 items-center justify-center rounded-lg border border-gray-200 text-gray-600 transition-colors hover:bg-gray-100 xl:inline-flex dark:border-gray-800 dark:text-gray-300 dark:hover:bg-gray-800"
        >
            <svg width="20" height="20" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h10" />
            </svg>
        </button>

        <button
            type="button"
            @click.stop="$store.sidebar.toggleMobileOpen()"
            :aria-expanded="$store.sidebar.isMobileOpen"
            aria-label="Buka menu navigasi"
            class="inline-flex size-11 items-center justify-center rounded-lg border border-gray-200 text-gray-600 transition-colors hover:bg-gray-100 xl:hidden dark:border-gray-800 dark:text-gray-300 dark:hover:bg-gray-800"
        >
            <svg width="20" height="20" class="size-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>

        <span class="truncate text-sm font-medium text-gray-600 dark:text-gray-300">
            @yield('page_title', 'Panel Kelasin')
        </span>
    </div>

    <div class="flex items-center gap-2 sm:gap-3">
        <button
            type="button"
            @click="$store.theme.toggle()"
            aria-label="Ubah tema"
            class="inline-flex size-11 items-center justify-center rounded-lg border border-gray-200 text-gray-600 transition-colors hover:bg-gray-100 xl:size-10 dark:border-gray-800 dark:text-gray-300 dark:hover:bg-gray-800"
        >
            <svg x-show="$store.theme.theme === 'dark'" width="18" height="18" class="size-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true" x-cloak>
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2m0 14v2m9-9h-2M5 12H3m15.364 6.364-1.414-1.414M7.05 7.05 5.636 5.636m12.728 0-1.414 1.414M7.05 16.95l-1.414 1.414M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Z" />
            </svg>
            <svg x-show="$store.theme.theme !== 'dark'" width="18" height="18" class="size-4.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z" />
            </svg>
        </button>

        @if ($user)
            <div x-data="{ open: false }" @keydown.escape="open = false" class="relative">
                <button
                    type="button"
                    @click="open = !open"
                    @click.outside="open = false"
                    :aria-expanded="open"
                    aria-haspopup="menu"
                    aria-label="Menu akun {{ $user->name }}"
                    class="flex min-h-11 items-center gap-2.5 rounded-lg border border-gray-200 px-3 py-1.5 text-left transition-colors hover:bg-gray-50 xl:min-h-10 dark:border-gray-800 dark:hover:bg-gray-800"
                >
                    <span class="flex size-8 items-center justify-center rounded-lg bg-brand-50 text-xs font-semibold text-brand-700 dark:bg-brand-500/15 dark:text-brand-300">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                    <span class="hidden sm:block">
                        <span class="block text-sm font-medium text-gray-800 dark:text-white/90">{{ $user->name }}</span>
                        <span class="block text-xs text-gray-500 dark:text-gray-400">{{ $user->role->label() }}</span>
                    </span>
                </button>

                <div
                    x-show="open"
                    x-transition
                    x-cloak
                    role="menu"
                    class="absolute right-0 mt-2 w-56 rounded-xl border border-gray-200 bg-white p-2 shadow-theme-lg dark:border-gray-800 dark:bg-gray-900"
                >
                    <div class="border-b border-gray-100 px-3 py-2 dark:border-gray-800">
                        <p class="truncate text-sm font-medium text-gray-800 dark:text-white">{{ $user->name }}</p>
                        <p class="truncate text-xs text-gray-500 dark:text-gray-400">{{ $user->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" class="mt-1">
                        @csrf
                        <button
                            type="submit"
                            role="menuitem"
                            class="flex min-h-11 w-full items-center rounded-lg px-3 py-2 text-left text-sm font-medium text-error-700 transition-colors hover:bg-error-50 dark:text-error-400 dark:hover:bg-error-500/10"
                        >
                            Keluar
                        </button>
                    </form>
                </div>
            </div>
        @endif
    </div>
</header>