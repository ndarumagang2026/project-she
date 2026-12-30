<?php

namespace App\Support\Ui;

use App\Support\TwMerge;

/** Class tables for the alert. */
class AlertVariants
{
    public const BASE = "group/alert relative grid w-full items-start gap-0.5 rounded-xl border px-4 py-3 text-start text-sm has-data-[slot=alert-action]:relative has-data-[slot=alert-action]:pe-18 has-[>svg]:grid-cols-[auto_1fr] has-[>svg]:gap-x-2.5 has-data-[slot=alert-description]:[&>svg]:row-span-2 [&>svg]:translate-y-0.5 [&>svg]:text-current [&>svg:not([class*='size-'])]:size-4";

    public const VARIANTS = [
        'default' => 'bg-white text-gray-700 border-gray-200 dark:border-gray-800 dark:bg-[#1E2634] dark:text-gray-300',
        'success' => 'bg-green-50 text-green-800 border-green-300 [&>svg]:text-green-600 dark:bg-green-500/10 dark:text-green-200 dark:border-green-500/30 dark:[&>svg]:text-green-400',
        'warning' => 'bg-amber-50 text-amber-800 border-amber-300 [&>svg]:text-amber-600 dark:bg-amber-500/10 dark:text-amber-200 dark:border-amber-500/30 dark:[&>svg]:text-amber-400',
        'destructive' => 'bg-red-50 text-red-800 border-red-300 [&>svg]:text-red-600 dark:bg-red-500/10 dark:text-red-200 dark:border-red-500/30 dark:[&>svg]:text-red-400',
        'info' => 'bg-sky-50 text-sky-800 border-sky-300 [&>svg]:text-sky-600 dark:bg-sky-500/10 dark:text-sky-200 dark:border-sky-500/30 dark:[&>svg]:text-sky-400',
    ];

    public static function classes(string $variant = 'default', ?string $class = null): string
    {
        return TwMerge::merge(self::BASE, self::VARIANTS[$variant] ?? self::VARIANTS['default'], $class);
    }
}
