<?php

namespace Aldhi88\StarterKit\Livewire\Starter\Settings;

use Aldhi88\StarterKit\Contracts\Starter\AppInterface;
use Aldhi88\StarterKit\Livewire\Concerns\UsesStarterTable;
use Aldhi88\StarterKit\Models\Starter\AppMod;
use Aldhi88\StarterKit\Services\Starter\ModuleSettingsService;
use Aldhi88\StarterKit\Support\Starter\StarterTable;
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
    use UsesStarterTable;

    public string $tableName = 'starter-modules-table';

    public string $sortField = '';

    public bool $showFilters = true;

    protected array $queryString = [
        'filters.app_name.value' => ['as' => 'aplikasi', 'except' => '', 'history' => false],
        'filters.name.value' => ['as' => 'nama', 'except' => '', 'history' => false],
        'filters.code.value' => ['as' => 'kode', 'except' => '', 'history' => false],
        'filters.desc.value' => ['as' => 'deskripsi', 'except' => '', 'history' => false],
    ];

    private ModuleSettingsService $modules;

    private AppInterface $apps;

    public function bootUsesStarterTable(ModuleSettingsService $modules, AppInterface $apps): void
    {
        $this->modules = $modules;
        $this->apps = $apps;
    }

    public function setUp(): array
    {
        $this->persist(['sorting']);

        return [
            'header' => PowerGrid::header()->includeViewOnTop('starter-shared::components.module-toolbar'),
            'footer' => StarterTable::footer(),
        ];
    }

    public function datasource(): Builder
    {
        return $this->modules->tableQuery($this->selectedAppId(), $this->sortField === '');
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
            Filter::select('app_name', 'starter_app_mods.app_id')
                ->dataSource($this->apps->allOrderedByName()->map->only(['id', 'name']))
                ->optionLabel('name')->optionValue('id'),
            Filter::inputText('name', 'starter_app_mods.name')->operators(['contains']),
            Filter::inputText('code', 'starter_app_mods.code')->operators(['contains']),
            Filter::inputText('desc', 'starter_app_mods.desc')->operators(['contains']),
        ];
    }

    public function selectedAppId(): ?int
    {
        return (int) filter_var(data_get($this->filters, 'app_name.value'), FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) ?: null;
    }

    public function afterFilterChanged(string $field, array $record): void
    {
        if ($this->filterBagKey($field) === 'app_name' && $this->selectedAppId() !== null) {
            $this->useModuleOrder();
        }
    }

    public function useModuleOrder(): void
    {
        $this->sortField = '';
        $this->sortDirection = 'asc';
        $this->resetPage();
        $this->persistState('sorting');
    }

    public function moveModule(int $id, ?int $anchor, bool $after): void
    {
        $appId = $this->selectedAppId();
        abort_unless($appId && $this->sortField === '', 422);
        $this->modules->move($appId, $id, $anchor, $after);
        $this->dispatch('starter-toast', type: 'success', message: 'Urutan modul tersimpan.');
    }

    public function actionsFromView(AppMod $row): View
    {
        return ViewFactory::make('starter-shared::components.module-actions', ['row' => $row, 'canReorder' => $this->selectedAppId() && $this->sortField === '']);
    }
}
