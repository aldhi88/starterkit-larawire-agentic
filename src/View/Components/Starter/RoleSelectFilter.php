<?php

namespace Aldhi88\StarterKit\View\Components\Starter;

use Illuminate\View\Component;

class RoleSelectFilter extends Component
{
    public function __construct(public string $field) {}

    public function render(): string
    {
        return 'starter-shared::components.role-select-filter';
    }
}
