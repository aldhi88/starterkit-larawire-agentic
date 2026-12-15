<?php

namespace Aldhi88\StarterKit\Contracts\Starter;

use Aldhi88\StarterKit\Models\Starter\App;
use Aldhi88\StarterKit\Models\Starter\ClientRole;
use Illuminate\Support\Collection;

interface MenuLayoutInterface
{
    public function application(int $appId, bool $lock): App;

    public function roles(int $appId, ClientRole $actor): Collection;

    public function overrides(int $appId, int $roleId): array;

    public function store(int $appId, int $roleId, array $changes): void;
}
