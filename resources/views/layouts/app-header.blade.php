@php
    $searchUrl = \Illuminate\Support\Facades\Route::has('global.search')
        ? route('global.search')
        : url('/search');

    $spillCreateUrl = \Illuminate\Support\Facades\Route::has('spills.create')
        ? route('spills.create')
        : url('/spills');
@endphp

<header
    class="sticky top-0 z-40 flex w-full shrink-0 border-gray-200 bg-white xl:border-b dark:border-gray-800 dark:bg-gray-900"
    x-data="{
        isApplicationMenuOpen: false,
        toggleApplicationMenu() {
            this.isApplicationMenuOpen = !this.isApplicationMenuOpen;
        }
    }">
    <div class="flex grow flex-col items-center justify-between xl:flex-row xl:px-6">
        <!-- Left side content -->
        <div
            class="flex w-full items-center justify-between gap-2 border-b border-gray-200 px-3 py-3 sm:gap-4 xl:justify-normal xl:border-b-0 xl:px-0 xl:py-4 dark:border-gray-800">

            <!-- Desktop sidebar toggle (xl and up) -->
            <x-ui.button variant="outline" size="icon"
                class="hidden text-gray-500 xl:inline-flex lg:size-11 dark:text-gray-400"
                aria-label="{{ __('tps.header.toggleSidebar') }}"
                @click.stop="$store.sidebar.toggleExpanded()">
                <x-svg.menu-two class="size-auto! rtl:-scale-x-100" />
            </x-ui.button>

            <!-- Mobile sidebar toggle (below xl) -->
            <x-ui.button variant="outline" size="icon"
                class="text-gray-500 xl:hidden lg:size-11 dark:text-gray-400"
                aria-label="{{ __('tps.header.toggleSidebar') }}"
                @click.stop="$store.sidebar.toggleMobileOpen()">
                <x-svg.x x-show="$store.sidebar.isMobileOpen" class="size-6" />
                <x-svg.menu-two x-show="!$store.sidebar.isMobileOpen" class="size-auto! rtl:-scale-x-100" />
            </x-ui.button>

            <!-- Logo (mobile only) -->
            <a href="{{ url('/') }}" class="xl:hidden">
                <x-svg.sanoh-logo :show-subtitle="false" svg-class="h-6 w-auto" />
            </a>

            <!-- Application menu toggle (mobile only) -->
            <x-ui.button variant="ghost" size="icon"
                aria-label="{{ __('tps.header.toggleMenu') }}"
                class="text-gray-700 xl:hidden dark:text-gray-400"
                @click="toggleApplicationMenu()">
                <x-svg.horizontal-dots />
            </x-ui.button>

            <!-- Global Search (desktop only) -->
            <div class="hidden xl:block" x-data="{}"
                @keydown.window="if (($event.metaKey || $event.ctrlKey) && $event.key.toLowerCase() === 'k') { $event.preventDefault(); $refs.searchInput?.focus(); }">
                <form method="GET" action="{{ $searchUrl }}">
                    <x-ui.field class="xl:w-107.5">
                        <x-ui.input-group class="border-gray-200 bg-transparent dark:border-gray-800 dark:bg-white/3">
                            <x-ui.input-group.addon align="inline-start">
                                <x-svg.search class="size-5 text-gray-500 dark:text-gray-400" />
                            </x-ui.input-group.addon>
                            <x-ui.input-group.input
                                x-ref="searchInput"
                                name="q"
                                type="search"
                                value="{{ request('q') }}"
                                placeholder="{{ __('tps.header.searchPlaceholder') }}"
                                class="text-gray-800 placeholder:text-gray-400 dark:text-white/90 dark:placeholder:text-white/30" />
                            <x-ui.input-group.addon align="inline-end">
                                <button
                                    type="button"
                                    @click="$refs.searchInput?.focus()"
                                    class="inline-flex cursor-pointer items-center gap-0.5 rounded-lg border border-gray-200 bg-gray-50 px-1.75 py-[4.5px] text-xs font-medium tracking-[-0.2px] text-gray-500 transition hover:bg-gray-100 dark:border-gray-800 dark:bg-white/3 dark:text-gray-400 dark:hover:bg-white/5"
                                    aria-label="{{ __('tps.common.search') }}"
                                >
                                    <span>⌘</span>
                                    <span>K</span>
                                </button>
                            </x-ui.input-group.addon>
                        </x-ui.input-group>
                    </x-ui.field>
                </form>
            </div>
        </div>

        <!-- Right side content -->
        <div :class="isApplicationMenuOpen ? 'flex' : 'hidden'"
            class="w-full flex-wrap items-center justify-between gap-3 px-5 py-4 shadow-theme-md xl:flex xl:flex-nowrap xl:justify-end xl:px-0 xl:shadow-none">
            <!-- Global Search (mobile & tablet) -->
            <form method="GET" action="{{ $searchUrl }}" class="w-full xl:hidden">
                <div class="relative">
                    <span class="pointer-events-none absolute start-3.5 top-1/2 -translate-y-1/2 text-gray-400">
                        <x-svg.search class="size-4" />
                    </span>
                    <input
                        type="search"
                        name="q"
                        value="{{ request('q') }}"
                        placeholder="{{ __('tps.header.searchPlaceholder') }}"
                        class="h-10 w-full rounded-lg border border-gray-200 bg-gray-50 py-2 ps-10 pe-4 text-sm text-gray-800 placeholder:text-gray-400 focus:border-brand-600 focus:bg-white focus:ring-2 focus:ring-brand-600/20 focus:outline-hidden dark:border-gray-800 dark:bg-white/3 dark:text-white/90 dark:placeholder:text-white/30"
                    />
                </div>
            </form>

            <div class="flex items-center gap-2.5">
                <!-- Emergency Spill Report CTA -->
                <a href="{{ $spillCreateUrl }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-error-600 px-3.5 py-2.5 text-xs font-semibold whitespace-nowrap text-white shadow-theme-xs transition hover:bg-error-700 focus-visible:outline-none focus-visible:ring-3 focus-visible:ring-error-500/20">
                    <span class="size-2 animate-pulse rounded-full bg-white"></span>
                    <span>{{ __('tps.header.reportSpill') }}</span>
                </a>

                <!-- Theme toggler -->
                <x-ui.button variant="outline" size="icon-lg" class="relative"
                    aria-label="{{ __('tps.header.toggleTheme') }}"
                    @click="$store.theme.toggle()">
                    <x-svg.sun x-show="$store.theme.resolvedTheme === 'dark'" />
                    <x-svg.moon x-show="$store.theme.resolvedTheme !== 'dark'" />
                </x-ui.button>
            </div>

            <x-header.user-dropdown />
        </div>
    </div>
</header>
