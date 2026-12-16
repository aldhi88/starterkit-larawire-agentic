<?php

namespace Aldhi88\StarterKit\Themes\Starter;

use PowerComponents\LivewirePowerGrid\Themes\Tailwind;

class StarterPowerGridTheme extends Tailwind
{
    public function header(): array
    {
        $header = parent::header();
        $header['header']['layout']['container'] .= ' starter-grid-controls';

        return $header;
    }

    public function filter(): array
    {
        $filters = parent::filter();
        $filters['filter']['input_text']['base'] .= ' starter-text-filter';
        $filters['filter']['number']['base'] .= ' starter-range-filter';

        return $filters;
    }

    public function views(): array
    {
        return array_replace(parent::views(), [
            'footer' => 'starter-shared::components.powergrid-footer',
        ]);
    }
}
