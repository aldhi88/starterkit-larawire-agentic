<?php

namespace Aldhi88\StarterKit\Services\Starter;

use Aldhi88\StarterKit\Contracts\Starter\ClientRoleInterface;
use Aldhi88\StarterKit\Contracts\Starter\ModuleGroupInterface;
use Aldhi88\StarterKit\Models\Starter\ClientLogin;
use Aldhi88\StarterKit\Models\Starter\ClientRole;
use Aldhi88\StarterKit\Models\Starter\ModuleGroup;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ModuleGroupService
{
    public function __construct(
        private readonly UserManagementRoleService $access,
        private readonly ModuleGroupInterface $groups,
        private readonly ClientRoleInterface $roles,
        private readonly AuditLogService $audit,
    ) {}

    /** Preview the same union and landing candidates that will be committed. */
    public function impact(ModuleGroup $group, array $moduleIds): Collection
    {
        $available = $this->access->availableModules()->toBase()->keyBy('id');

        return $group->roles()->with(['moduleGroups.modules', 'mods', 'landings'])->orderBy('name')->get()
            ->map(function (ClientRole $role) use ($group, $moduleIds, $available): array {
                $ids = $role->moduleGroups->except([$group->id])->flatMap(fn ($other) => $other->modules->modelKeys())
                    ->merge($moduleIds)->map(fn ($id) => (int) $id)->unique()->values();
                $current = $role->mods->modelKeys();
                $menus = $available->only($ids)->groupBy('app_id');
                $landings = $role->landings->pluck('app_menu_id', 'app_id')->all();

                return compact('role', 'menus', 'landings') + [
                    'ids' => $ids->all(),
                    'added' => $available->only($ids->diff($current))->pluck('name'),
                    'removed' => $available->only(array_diff($current, $ids->all()))->pluck('name'),
                ];
            });
    }

    public function save(ClientLogin $actor, ?int $id, int $revision, string $name, string $description, array $moduleIds, array $replacements): ModuleGroup
    {
        abort_unless($actor->role->canManageSettings(), 403);
        $name = trim($name);
        Validator::make(compact('name', 'description', 'moduleIds'), [
            'name' => ['required', 'string', 'max:255', Rule::unique('starter_module_groups')->ignore($id)],
            'description' => ['nullable', 'string', 'max:2000'],
            'moduleIds' => ['array'],
            'moduleIds.*' => ['integer', 'distinct', 'exists:starter_app_mods,id'],
        ])->validate();

        return $this->audit->withinAction('module_group.save', 'Menyimpan grup modul '.$name, function () use ($actor, $id, $revision, $name, $description, $moduleIds, $replacements) {
            $group = $id === null ? new ModuleGroup : $this->groups->find($id, lock: true);
            if ($id && $revision !== (int) $group->revision) {
                throw ValidationException::withMessages(['name' => 'Grup sudah diperbarui. Buka kembali untuk melihat perubahan terbaru.']);
            }
            if ($id) {
                $this->groups->lockRoles($id);
            }
            $before = $id ? $group->only('name', 'description') + ['module_ids' => $group->modules()->allRelatedIds()->all()] : [];
            if ($id) {
                foreach ($this->impact($group, $moduleIds) as $change) {
                    $role = $change['role'];
                    abort_unless($role->canBeManagedBy($actor->role), 403);
                    $landings = $change['landings'];
                    foreach ($change['menus'] as $appId => $modules) {
                        if (! $modules->flatMap->menus->contains('id', $landings[$appId] ?? 0)) {
                            $landings[$appId] = $replacements[$role->id][$appId] ?? null;
                        }
                    }
                    $landings = $this->access->landingMenuIds($change['ids'], $landings);
                    $this->roles->syncMods($role, $change['ids']);
                    $this->roles->syncLandings($role, $landings);
                }
            }
            $group->forceFill(['name' => $name, 'description' => trim($description) ?: null, 'revision' => $revision + 1,
                'created_by' => $group->created_by ?? $actor->id, 'updated_by' => $actor->id])->save();
            $this->groups->syncMembership($group->modules(), $moduleIds, $actor);
            $this->audit->recordManual($id ? 'updated' : 'created', ModuleGroup::class, $group->id, $before,
                $group->only('name', 'description') + ['module_ids' => $moduleIds], tableName: $group->getTable(), auditableLabel: $name);

            return $group;
        }, attempts: 3);
    }

    public function delete(ClientLogin $actor, int $id): void
    {
        abort_unless($actor->role->canManageSettings(), 403);
        $this->audit->withinAction('module_group.delete', 'Menghapus grup modul', function () use ($id): void {
            $group = $this->groups->find($id, lock: true);
            if ($group->roles()->exists()) {
                throw ValidationException::withMessages(['group' => 'Lepaskan grup dari semua role sebelum menghapusnya.']);
            }
            $this->audit->recordManual('deleted', ModuleGroup::class, $id, $group->only('name', 'description') + ['module_ids' => $group->modules()->allRelatedIds()->all()], tableName: $group->getTable(), auditableLabel: $group->name);
            $group->delete();
        });
    }
}
