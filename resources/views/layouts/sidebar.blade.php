@php
    use App\Helpers\MenuHelper;
    $menuGroups = MenuHelper::getMenuGroups();
@endphp

<aside id="sidebar"
    class="fixed start-0 top-0 z-50 mt-0 flex h-screen w-[90px] flex-col border-gray-200 bg-white px-5 text-gray-900 transition-all duration-300 ease-in-out ltr:border-r rtl:border-l max-xl:z-101 max-xl:w-[290px] max-xl:duration-200 dark:border-gray-800 dark:bg-gray-900 [.sidebar-expanded_&]:min-w-[290px]"
    x-data
    :class="{
        'translate-x-0': $store.sidebar.isMobileOpen,
        'max-xl:-translate-x-full max-xl:rtl:translate-x-full': !$store.sidebar.isMobileOpen
    }"
    @mouseenter="if (!$store.sidebar.isExpanded) $store.sidebar.setHovered(true)"
    @mouseleave="$store.sidebar.setHovered(false)">
    <!-- Logo Section -->
    <div class="flex items-center gap-2 py-6"
        :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'justify-center' : 'justify-between'">
        <a href="{{ url('/') }}" class="block focus:outline-none">
            <div class="hidden [.sidebar-expanded_&]:block">
                <x-svg.sanoh-logo />
            </div>
            <div class="block [.sidebar-expanded_&]:hidden">
                <x-svg.sanoh-monogram />
            </div>
        </a>
    </div>

    <!-- Navigation Menu -->
    <div class="no-scrollbar flex flex-1 flex-col overflow-y-auto duration-300 ease-linear">
        <nav class="mb-6">
            <div class="flex flex-col gap-5">
                @foreach ($menuGroups as $menuGroup)
                    <div>
                        <!-- Menu Group Title -->
                        <h2 class="mb-3 flex text-xs font-semibold uppercase leading-5 tracking-wider text-gray-400 dark:text-gray-500"
                            :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'lg:justify-center' : 'justify-start'">
                            <template x-if="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen">
                                <span>{{ __($menuGroup['title']) }}</span>
                            </template>
                            <template x-if="!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen">
                                <x-svg.horizontal-dots class="size-5 text-gray-400" />
                            </template>
                        </h2>

                        <!-- Menu Items -->
                        <ul class="flex flex-col gap-1">
                            @foreach ($menuGroup['items'] as $item)
                                @php
                                    $active = MenuHelper::isActive($item['path']);
                                @endphp
                                <li>
                                    <a href="{{ url($item['path']) }}"
                                        class="menu-item group {{ $active ? 'bg-brand-50 font-semibold text-brand-700 dark:bg-brand-500/15 dark:text-brand-300' : 'menu-item-inactive' }}"
                                        :class="(!$store.sidebar.isExpanded && !$store.sidebar.isHovered && !$store.sidebar.isMobileOpen) ? 'xl:justify-center' : 'justify-start'">
                                        @if ($active)
                                            <span class="absolute start-0 top-2 bottom-2 w-1 rounded-e-full bg-brand-600 dark:bg-brand-400" aria-hidden="true"></span>
                                        @endif

                                        <span class="{{ $active ? 'text-brand-600 dark:text-brand-400' : 'menu-item-icon-inactive' }}">
                                            {!! MenuHelper::getIconSvg($item['icon']) !!}
                                        </span>

                                        <span x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
                                            class="menu-item-text truncate">
                                            {{ __($item['name']) }}
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </nav>

        <!-- Sidebar Emergency Widget -->
        <div x-show="$store.sidebar.isExpanded || $store.sidebar.isHovered || $store.sidebar.isMobileOpen"
            x-transition class="mt-auto">
            @include('layouts.sidebar-widget')
        </div>
    </div>
</aside>
