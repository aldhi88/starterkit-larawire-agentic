<?php

namespace Aldhi88\StarterKit\Contracts\Starter;

use Aldhi88\StarterKit\Models\Starter\ClientLogin;
use Aldhi88\StarterKit\Models\Starter\ClientRole;
use Aldhi88\StarterKit\Models\Starter\ModuleGroup;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

interface ModuleGroupInterface
{
    public function find(int $id, bool $lock = false): ModuleGroup;

    /** @return Collection<int, ModuleGroup> */
    public function options(array $selectedIds = []): Collection;

    /** @return LengthAwarePaginator<int, ModuleGroup> */
    public function paginate(string $search): LengthAwarePaginator;

    public function lockRole(int $id): ?ClientRole;

    public function lockRoles(int $groupId): void;

    /** @param array<int,int|string> $groupIds */
    public function moduleIds(array $groupIds, bool $lock = false): array;

    public function syncRoleGroups(ClientRole $role, array $ids, ClientLogin $actor): void;

    public function syncMembership(BelongsToMany $relation, array $ids, ClientLogin $actor): void;
}
