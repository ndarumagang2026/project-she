<?php

namespace App\Helpers;

class MenuHelper
{
    /**
     * @return array<int, array{icon: string, name: string, path: string}>
     */
    public static function getMainNavItems(): array
    {
        return [
            [
                'icon' => 'dashboard',
                'name' => 'tps.sidebar.items.dashboard',
                'path' => '/',
            ],
            [
                'icon' => 'inventory',
                'name' => 'tps.sidebar.items.inventories',
                'path' => '/inventories',
            ],
            [
                'icon' => 'msds',
                'name' => 'tps.sidebar.items.msds',
                'path' => '/msds',
            ],
            [
                'icon' => 'spill',
                'name' => 'tps.sidebar.items.spills',
                'path' => '/spills',
            ],
            [
                'icon' => 'emergency',
                'name' => 'tps.sidebar.items.emergency',
                'path' => '/emergency',
            ],
            [
                'icon' => 'documents',
                'name' => 'tps.sidebar.items.documents',
                'path' => '/documents',
            ],
        ];
    }

    /**
     * @return array<int, array{icon: string, name: string, path: string}>
     */
    public static function getAdminNavItems(): array
    {
        $items = [];

        if (auth()->check() && auth()->user()?->role === 'super_admin') {
            $items[] = [
                'icon' => 'users',
                'name' => 'tps.sidebar.items.users',
                'path' => '/admin/users',
            ];
        }

        $items[] = [
            'icon' => 'audit-log',
            'name' => 'tps.sidebar.items.auditLogs',
            'path' => '/audit-logs',
        ];

        return $items;
    }

    /**
     * @return array<int, array{title: string, items: array<int, array<string, mixed>>}>
     */
    public static function getMenuGroups(): array
    {
        return [
            [
                'title' => 'tps.sidebar.groups.main',
                'items' => self::getMainNavItems(),
            ],
            [
                'title' => 'tps.sidebar.groups.admin',
                'items' => self::getAdminNavItems(),
            ],
        ];
    }

    public static function isActive(string $path): bool
    {
        $trimmed = ltrim($path, '/');

        if ($trimmed === '') {
            return request()->is('/');
        }

        return request()->is($trimmed) || request()->is($trimmed.'/*');
    }

    public static function getIconSvg(string $iconName): string
    {
        $icons = [
            'dashboard' => '<svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" xmlns="http://www.w3.org/2000/svg"><rect x="3" y="3" width="7" height="7" rx="1.5" /><rect x="14" y="3" width="7" height="7" rx="1.5" /><rect x="14" y="14" width="7" height="7" rx="1.5" /><rect x="3" y="14" width="7" height="7" rx="1.5" /></svg>',

            'inventory' => '<svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>',

            'msds' => '<svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z" /></svg>',

            'spill' => '<svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" /></svg>',

            'emergency' => '<svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" /></svg>',

            'documents' => '<svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" /></svg>',

            'users' => '<svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" /></svg>',

            'audit-log' => '<svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" /></svg>',
        ];

        return $icons[$iconName] ?? '<svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="9" /></svg>';
    }
}
