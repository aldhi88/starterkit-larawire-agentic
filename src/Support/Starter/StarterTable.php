<?php

namespace Aldhi88\StarterKit\Support\Starter;

use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\Turbine\Components\SetUp\Footer;

final class StarterTable
{
    public const PER_PAGE = 20;

    public const PAGE_SIZES = [10, self::PER_PAGE, 25, 50, 100];

    /** @return array<string, bool|int|string> */
    public static function dateRange(bool $withTime): array
    {
        return [
            'mode' => 'range',
            'locale' => 'starter-id',
            'disableMobile' => true,
            'enableTime' => $withTime,
            'time_24hr' => true,
            'minuteIncrement' => 1,
            // PowerGrid parses the original input with Carbon. Localize only the visible copy.
            'dateFormat' => $withTime ? 'Y-m-d H:i' : 'Y-m-d',
            'altInput' => true,
            'altFormat' => $withTime ? 'd/m/Y H:i' : 'd/m/Y',
            'ariaDateFormat' => 'j F Y',
        ];
    }

    public static function footer(): Footer
    {
        return PowerGrid::footer()->showPerPage(self::PER_PAGE, self::PAGE_SIZES)->showRecordCount();
    }
}
