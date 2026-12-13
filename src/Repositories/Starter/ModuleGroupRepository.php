<?php

namespace Aldhi88\StarterKit\Repositories\Starter;

use Aldhi88\StarterKit\Contracts\Starter\ModuleGroupInterface;
use Aldhi88\StarterKit\Models\Starter\ClientLogin;
use Aldhi88\StarterKit\Models\Starter\ClientRole;
use Aldhi88\StarterKit\Models\Starter\ModuleGroup;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Validation\ValidationException;

class ModuleGroupRepository implements ModuleGroupInterface
{
    public function find(int $id, bool $lock = false): ModuleGroup
    {
        $query = ModuleGroup::query();

        return ($lock ? $query->lockForUpdate() : $query)->findOrFail($id);
    }

    public function options(array $selectedIds = []): Collection
    {
        $groups = ModuleGroup::query()->withCount('modules')->orderBy('name')->get();
        $groups->whereIn('id', $selectedIds)->load(['modules' => fn ($query) => $query
            ->select('starter_app_mods.id', 'starter_app_mods.name')->orderBy('starter_app_mods.name')->orderBy('starter_app_mods.id')]);

        return $groups;
    }

    public function paginate(string $search): LengthAwarePaginator
    {
        return ModuleGroup::query()->withCount(['modules', 'roles'])
            ->with(['roles', 'modules' => fn ($modules) => $modules
                ->select('starter_app_mods.id', 'starter_app_mods.name')
                ->orderBy('starter_app_mods.name')->orderBy('starter_app_mods.id')->limit(3)])
            ->when(trim($search) !== '', fn ($query) => $query->where('name', 'like', '%'.trim($search).'%'))
            ->orderBy('name')->paginate(12, ['*'], 'groupsPage');
    }

    public function lockRole(int $id): ?ClientRole
    {
        return ClientRole::query()->lockForUpdate()->find($id);
    }

    public function lockRoles(int $groupId): void
    {
        ClientRole::withTrashed()->whereHas('moduleGroups', fn ($q) => $q->whereKey($groupId))
            ->orderBy('id')->lockForUpdate()->get();
    }

    /** @param array<int,int|string> $groupIds */
    public function moduleIds(array $groupIds, bool $lock = false): array
    {
        $ids = collect($groupIds)->unique()->values();
        $query = ModuleGroup::query()->whereKey($ids->all())->orderBy('id')->with('modules');
        $groups = ($lock ? $query->lockForUpdate() : $query)->get();
        if ($groups->count() !== $ids->count()) {
            throw ValidationException::withMessages(['groupIds' => 'Grup yang dipilih telah berubah. Muat ulang pilihan grup.']);
        }

        return $groups->flatMap(fn ($group) => $group->modules->modelKeys())->unique()->values()->all();
    }

    public function syncRoleGroups(ClientRole $role, array $ids, ClientLogin $actor): void
    {
        $current = $role->moduleGroups()->allRelatedIds()->all();
        $changed = array_merge(array_diff($current, $ids), array_diff($ids, $current));
        if ($changed) {
            $this->syncMembership($role->moduleGroups(), $ids, $actor);
            ModuleGroup::query()->whereKey($changed)->increment('revision', 1, ['updated_by' => $actor->id]);
        }
    }

    public function syncMembership(BelongsToMany $relation, array $ids, ClientLogin $actor): void
    {
        $current = $relation->allRelatedIds()->all();
        $relation->detach(array_diff($current, $ids));
        $relation->attach(array_diff($ids, $current), ['created_by' => $actor->id, 'updated_by' => $actor->id]);
    }
}
