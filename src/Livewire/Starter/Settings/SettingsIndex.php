<?php

namespace Aldhi88\StarterKit\Livewire\Starter\Settings;

use Aldhi88\StarterKit\Services\Starter\AuthenticatedLoginService;
use Aldhi88\StarterKit\Services\Starter\ModuleSettingsService;
use Aldhi88\StarterKit\Services\Starter\SettingsOverviewService;
use Aldhi88\StarterKit\Support\Starter\StarterTheme;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts::app')]
#[Title('Pengaturan')]
class SettingsIndex extends Component
{
    public string $section = 'roles';

    private SettingsOverviewService $overview;

    private AuthenticatedLoginService $authenticatedLogins;

    public function boot(
        SettingsOverviewService $overview,
        AuthenticatedLoginService $authenticatedLogins,
    ): void {
        $this->overview = $overview;
        $this->authenticatedLogins = $authenticatedLogins;
    }

    public function mount(): void
    {
        $section = (string) request()->query('section', 'roles');
        if ($section === 'module-groups') {
            $this->redirect(route('starter.settings', ['section' => 'modules']).'#module-groups');

            return;
        }
        $this->section = in_array($section, ['roles', 'users', 'modules', 'company', 'security', 'notifications'], true) ? $section : 'roles';
    }

    #[Locked]
    public ?int $moduleId = null;

    #[Locked]
    public string $moduleContext = '';

    public string $moduleName = '';

    public string $moduleDescription = '';

    public bool $customName = false;

    public bool $customDescription = false;

    #[Locked]
    public array $moduleDefaults = [];

    #[On('starter-module-edit')]
    public function editModule(int $id, ModuleSettingsService $modules): void
    {
        $module = $modules->find($id);
        $this->resetValidation();
        $this->moduleId = $id;
        $this->moduleContext = $module->app->name.' / '.$module->code;
        $this->moduleDefaults = $modules->defaults($module);
        $this->customName = $module->custom_name;
        $this->customDescription = $module->custom_desc;
        $this->moduleName = $module->name;
        $this->moduleDescription = (string) $module->desc;
    }

    public function cancelModuleEdit(): void
    {
        $this->reset('moduleId', 'moduleName', 'moduleDescription', 'moduleContext', 'customName', 'customDescription', 'moduleDefaults');
        $this->resetValidation();
    }

    public function saveModule(ModuleSettingsService $modules): void
    {
        abort_if($this->moduleId === null, 404);
        $this->moduleName = $this->customName ? trim($this->moduleName) : $this->moduleDefaults['name'];
        $this->moduleDescription = $this->customDescription ? trim($this->moduleDescription) : (string) $this->moduleDefaults['desc'];
        $this->validate([
            'moduleName' => ['required', 'string', 'max:255'],
            'moduleDescription' => ['nullable', 'string', 'max:2000'],
        ], [], ['moduleName' => 'nama modul', 'moduleDescription' => 'deskripsi']);

        $modules->save($this->moduleId, $this->moduleName, $this->moduleDescription === '' ? null : $this->moduleDescription, $this->customName, $this->customDescription);
        $this->cancelModuleEdit();
        $this->dispatch('pg:eventRefresh-starter-modules-table');
        $this->dispatch('starter-module-labels-updated');
        $this->dispatch('starter-toast', type: 'success', message: 'Modul berhasil diperbarui.');
    }

    public function render()
    {
        $login = $this->authenticatedLogins->settingsManager();

        return view(
            StarterTheme::viewName('starter.settings.settings-index'),
            $this->overview->forViewer($login),
        );
    }
}
