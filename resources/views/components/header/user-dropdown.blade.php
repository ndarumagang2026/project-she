@php
    $user = auth()->user();
    $displayName = $user?->name ?? __('tps.userDropdown.guest');
    $displayEmail = $user?->email ?? 'she@sanoh.co.id';
    $displayDepartment = $user?->department ?? __('tps.brand.department');
    $roleKey = $user?->role ?? 'she';
    $roleLabel = __('tps.roles.'.$roleKey);

    $initials = strtoupper(
        collect(explode(' ', trim($displayName)))
            ->filter()
            ->map(fn (string $part): string => mb_substr($part, 0, 1))
            ->take(2)
            ->implode('')
    ) ?: 'SH';

    $roleBadgeClasses = match ($roleKey) {
        'super_admin' => 'border-error-200 bg-error-50 text-error-700 dark:border-error-500/30 dark:bg-error-500/15 dark:text-error-300',
        'she' => 'border-brand-200 bg-brand-50 text-brand-700 dark:border-brand-500/30 dark:bg-brand-500/15 dark:text-brand-300',
        default => 'border-gray-200 bg-gray-100 text-gray-700 dark:border-gray-700 dark:bg-gray-800 dark:text-gray-300',
    };

    $profileUrl = \Illuminate\Support\Facades\Route::has('profile.edit')
        ? route('profile.edit')
        : url('/profile');

    $logoutUrl = \Illuminate\Support\Facades\Route::has('logout')
        ? route('logout')
        : url('/logout');
@endphp

<x-ui.dropdown-menu>
    <x-ui.dropdown-menu.trigger class="dropdown-toggle flex items-center gap-2.5 text-gray-700 dark:text-gray-300">
        <span class="flex size-10 shrink-0 items-center justify-center rounded-full bg-sanoh-navy text-xs font-bold text-white dark:bg-brand-600">
            {{ $initials }}
        </span>

        <span class="hidden text-start md:block">
            <span class="block text-sm font-semibold leading-tight text-gray-800 dark:text-white/90">{{ $displayName }}</span>
            <span class="mt-0.5 flex items-center gap-1.5 text-xs text-gray-500 dark:text-gray-400">
                <span>{{ $roleLabel }}</span>
                <span>&bull;</span>
                <span>{{ $displayDepartment }}</span>
            </span>
        </span>

        <x-svg.chevron-down class="size-4 text-gray-500 duration-200 dark:text-gray-400" x-bind:class="open ? 'rotate-180' : 'rotate-0'" />
    </x-ui.dropdown-menu.trigger>

    <x-ui.dropdown-menu.content align="end" :side-offset="12" class="w-68 p-3">
        <div class="px-3 py-2 text-start">
            <div class="flex items-center justify-between gap-2">
                <span class="truncate text-sm font-semibold text-gray-800 dark:text-white/90">{{ $displayName }}</span>
                <span class="inline-flex shrink-0 items-center rounded-full border px-2 py-0.5 text-[11px] font-semibold {{ $roleBadgeClasses }}">
                    {{ $roleLabel }}
                </span>
            </div>
            <span class="mt-0.5 block truncate text-xs text-gray-500 dark:text-gray-400">{{ $displayEmail }}</span>
        </div>

        <x-ui.dropdown-menu.separator />

        <x-ui.dropdown-menu.item to="{{ $profileUrl }}">
            <x-svg.user-circle class="size-5" />
            {{ __('tps.userDropdown.profile') }}
        </x-ui.dropdown-menu.item>

        @if ($user?->role === 'super_admin')
            <x-ui.dropdown-menu.item to="{{ url('/admin/users') }}">
                <x-svg.users class="size-5" />
                {{ __('tps.userDropdown.users') }}
            </x-ui.dropdown-menu.item>
        @endif

        <x-ui.dropdown-menu.item to="{{ route('audit-logs.index') }}">
            <x-svg.list class="size-5" />
            {{ __('tps.userDropdown.auditLogs') }}
        </x-ui.dropdown-menu.item>

        <x-ui.dropdown-menu.separator />

        <form id="logout-form" method="POST" action="{{ $logoutUrl }}" class="hidden">@csrf</form>
        <x-ui.dropdown-menu.item variant="destructive" x-on:click.capture="document.getElementById('logout-form').submit()">
            <x-svg.log-out class="size-5" />
            {{ __('tps.userDropdown.signOut') }}
        </x-ui.dropdown-menu.item>
    </x-ui.dropdown-menu.content>
</x-ui.dropdown-menu>
