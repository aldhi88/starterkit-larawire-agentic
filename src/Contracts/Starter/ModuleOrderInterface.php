<?php

namespace Aldhi88\StarterKit\Contracts\Starter;

use Aldhi88\StarterKit\Models\Starter\AppMod;
use Illuminate\Database\Eloquent\Builder;

interface ModuleOrderInterface
{
    /**
     * @param  Builder<AppMod>  $query
     * @return Builder<AppMod>
     */
    public function orderSettingsQuery(Builder $query, ?int $appId): Builder;

    /** @return array{before: list<int>, after: list<int>} */
    public function moveInApp(int $appId, int $id, ?int $anchor, bool $after): array;
}
