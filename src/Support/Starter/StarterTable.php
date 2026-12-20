<?php

namespace Aldhi88\StarterKit\Support\Starter;

use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\Turbine\Components\SetUp\Footer;

final class StarterTable
{
    public const PER_PAGE = 20;

    public const PAGE_SIZES = [10, self::PER_PAGE, 25, 50, 100];

    public static function footer(): Footer
    {
        return PowerGrid::footer()->showPerPage(self::PER_PAGE, self::PAGE_SIZES)->showRecordCount();
    }
}
