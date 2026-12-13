<?php

namespace Aldhi88\StarterKit\Livewire\Concerns;

use Aldhi88\StarterKit\Support\Starter\StarterTheme;
use PowerComponents\LivewirePowerGrid\Themes\Theme;

use function Livewire\store;

trait UsesStarterTable
{
    // The bootUsesStarterTable lifecycle hook receives each grid's dependencies before mount and hydration.
    public function template(): Theme
    {
        return new (StarterTheme::powerGridTheme());
    }

    public function renderGridPartials(bool $includeThead = false): void
    {
        // The v7 tbody fragment drops inline filters. Keep them and the starter toolbar in the same Livewire render.
        store($this)->set('forceRender', true);
    }
}
