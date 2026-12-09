<?php

namespace Aldhi88\StarterKit\Contracts\Starter;

use Aldhi88\StarterKit\Models\Starter\AppMod;
use Illuminate\Database\Eloquent\Builder;

interface AppModSettingsInterface
{
    /** @return Builder<AppMod> */
    public function settingsQuery(): Builder;

    public function findForSettings(int $id, bool $lock = false): AppMod;

    public function updateLabels(AppMod $module, string $name, ?string $description): void;
}
