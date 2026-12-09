<?php

namespace Aldhi88\StarterKit\Livewire\Starter\Settings;

use Aldhi88\StarterKit\Models\Starter\AppMod;
use Aldhi88\StarterKit\Services\Starter\ModuleSettingsService;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\View as ViewFactory;
use PowerComponents\LivewirePowerGrid\Column;
use PowerComponents\LivewirePowerGrid\Facades\Filter;
use PowerComponents\LivewirePowerGrid\Facades\PowerGrid;
use PowerComponents\LivewirePowerGrid\PowerGridComponent;
use PowerComponents\LivewirePowerGrid\PowerGridFields;

class ModulesTable extends PowerGridComponent
{
    public string $tableName = 'starter-modules-table';

    public string $sortField = 'starter_app_mods.name';

    public bool $showFilters = true;

    private ModuleSettingsService $modules;

    public function boot(ModuleSettingsService $modules): void
    {
        $this->modules = $modules;
    }

    public function setUp(): array
    {
        $this->persist(['filters', 'sorting']);

        return [
            PowerGrid::header()->includeViewOnTop('starter-shared::components.module-toolbar'),
            PowerGrid::footer()->showPerPage(10, [10, 25, 50, 100])->showRecordCount(),
        ];
    }

    public function datasource(): Builder
    {
        return $this->modules->tableQuery();
    }

    public function fields(): PowerGridFields
    {
        return PowerGrid::fields()->add('id')->add('app_name')->add('code')->add('name')->add('desc');
    }

    public function columns(): array
    {
        return [
            Column::action('Aksi'),
            Column::make('Aplikasi', 'app_name', 'starter_apps.name')->searchable()->sortable(),
            Column::make('Nama modul', 'name', 'starter_app_mods.name')->searchable()->sortable()->bodyAttribute('starter-module-name'),
            Column::make('Kode', 'code', 'starter_app_mods.code')->searchable()->sortable(),
            Column::make('Deskripsi', 'desc', 'starter_app_mods.desc')->searchable()->sortable()->bodyAttribute('starter-role-description'),
        ];
    }

    public function filters(): array
    {
        return [
            Filter::inputText('app_name', 'starter_apps.name')->operators(['contains']),
            Filter::inputText('name', 'starter_app_mods.name')->operators(['contains']),
            Filter::inputText('code', 'starter_app_mods.code')->operators(['contains']),
            Filter::inputText('desc', 'starter_app_mods.desc')->operators(['contains']),
        ];
    }

    public function actionsFromView(AppMod $row): View
    {
        return ViewFactory::make('starter-shared::components.module-actions', ['row' => $row]);
    }
}
