<?php

namespace Aldhi88\StarterKit\View\Components\Starter;

use Illuminate\View\Component;
use PowerComponents\Turbine\Components\Filters\FilterSelect;

class RoleSelectFilter extends Component
{
    public function __construct(public string $field, public string $column) {}

    public static function make(string $column, ?string $field = null): FilterSelect
    {
        // Keep PowerGrid's custom select renderer and store the values as a multi-select for filtering and clearing.
        $filter = new FilterSelect($column, $field);
        $filter->key = 'multi_select';
        $filter->dataSource([])->optionValue('value')->optionLabel('label')->component('starter-role-select-filter');

        return $filter;
    }

    public function render(): string
    {
        return 'starter-shared::components.role-select-filter';
    }
}
