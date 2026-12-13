<?php

namespace Aldhi88\StarterKit\Livewire\Starter\Settings;

use Aldhi88\StarterKit\Contracts\Starter\ModuleGroupInterface;
use Aldhi88\StarterKit\Services\Starter\AuthenticatedLoginService;
use Aldhi88\StarterKit\Services\Starter\ModuleGroupService;
use Aldhi88\StarterKit\Services\Starter\UserManagementRoleService;
use Livewire\Attributes\Locked;
use Livewire\Component;
use Livewire\WithPagination;

class ModuleGroups extends Component
{
    use WithPagination;

    protected $listeners = ['starter-module-labels-updated' => '$refresh'];

    public string $search = '';

    #[Locked]
    public ?int $editingId = null;

    #[Locked]
    public int $revision = 0;

    public bool $editing = false;

    public string $name = '';

    public string $description = '';

    public array $moduleIds = [];

    public array $replacements = [];

    private ModuleGroupInterface $groups;

    private AuthenticatedLoginService $logins;

    private UserManagementRoleService $access;

    private ModuleGroupService $management;

    public function boot(ModuleGroupInterface $groups, AuthenticatedLoginService $logins, UserManagementRoleService $access, ModuleGroupService $management): void
    {
        $this->groups = $groups;
        $this->logins = $logins;
        $this->access = $access;
        $this->management = $management;
    }

    public function updatedSearch(): void
    {
        $this->resetPage('groupsPage');
    }

    public function edit(?int $id = null): void
    {
        $actor = $this->logins->settingsManager();
        $this->closeEditor();
        if ($id !== null) {
            $group = $this->groups->find($id);
            foreach ($group->roles as $role) {
                abort_unless($role->canBeManagedBy($actor->role), 403);
            }
            $this->editingId = $id;
            $this->revision = $group->revision;
            $this->name = $group->name;
            $this->description = (string) $group->description;
            $this->moduleIds = $group->modules()->allRelatedIds()->map(fn ($id) => (string) $id)->all();
        }
        $this->editing = true;
    }

    public function closeEditor(): void
    {
        $this->reset('editingId', 'revision', 'name', 'description', 'moduleIds', 'replacements', 'editing');
        $this->resetValidation();
    }

    public function save(ModuleGroupService $groups, AuthenticatedLoginService $logins): void
    {
        $groups->save($logins->settingsManager(), $this->editingId, $this->revision, $this->name, $this->description, $this->moduleIds, $this->replacements);
        $this->closeEditor();
        $this->dispatch('starter-toast', type: 'success', message: 'Grup modul berhasil disimpan.');
    }

    public function delete(int $id, ModuleGroupService $groups, AuthenticatedLoginService $logins): void
    {
        $groups->delete($logins->settingsManager(), $id);
        $this->resetPage('groupsPage');
        $this->dispatch('starter-toast', type: 'success', message: 'Grup modul berhasil dihapus.');
    }

    public function render()
    {
        $actor = $this->logins->settingsManager();
        $groups = $this->groups->paginate($this->search);
        $group = $this->editingId ? $this->groups->find($this->editingId) : null;

        return view()->make('starter-shared::components.module-groups', [
            'groups' => $groups,
            'actor' => $actor,
            'modules' => $this->editing ? $this->access->availableModules() : collect(),
            'impact' => $group ? $this->management->impact($group, $this->moduleIds) : collect(),
        ]);
    }
}
