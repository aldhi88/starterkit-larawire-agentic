<?php

use Aldhi88\StarterKit\Livewire\Starter\UserManagement\RolesTable;
use Aldhi88\StarterKit\Livewire\Starter\UserManagement\UsersTable;
use Aldhi88\StarterKit\Models\Starter\ClientLogin;
use Aldhi88\StarterKit\Models\Starter\ClientRole;
use Aldhi88\StarterKit\Repositories\Starter\ClientLoginRepository;
use Aldhi88\StarterKit\Support\Starter\StarterPaths;
use PowerComponents\LivewirePowerGrid\Providers\PowerGridServiceProvider;
use PowerComponents\Turbine\Components\Filters\FilterManager;
use PowerComponents\Turbine\Components\Filters\FilterSelect;
use PowerComponents\Turbine\DataSource\Processors\Database\Pipelines\Filters;
use PowerComponents\Turbine\DataSource\Processors\Database\Pipelines\Sorting;

it('uses an async role select without eagerly loading role options', function (string $table, string $column, string $field): void {
    app()->bind('filter', FilterManager::class);

    $filter = collect((new $table)->filters())->first(fn ($candidate): bool => $candidate->column === $column);

    expect($filter)->toBeInstanceOf(FilterSelect::class)
        ->and($filter->key)->toBe('multi_select')
        ->and($filter->field)->toBe($field)
        ->and($filter->component)->toBe('starter-role-select-filter')
        ->and($filter->dataSource)->toBe([]);
})->with([
    'roles table' => [RolesTable::class, 'name', 'name'],
    'user status' => [UsersTable::class, 'status_label', 'starter_client_logins.status'],
    'users table' => [UsersTable::class, 'role_name', 'list_role.name'],
]);

it('combines user role and status selections, restores them, and clears them independently', function (): void {
    app()->register(PowerGridServiceProvider::class);
    config(['livewire-powergrid.persist_driver' => 'session']);
    (require StarterPaths::path('database/migrations/starter/2026_07_27_185232_create_starter_identity_tables.php'))->up();
    $viewer = new ClientLogin;
    $viewer->setRelation('role', new ClientRole(['code' => 'superuser']));

    foreach (['Editor', 'Reviewer', 'Guest'] as $roleName) {
        $role = ClientRole::create(['code' => strtolower($roleName), 'name' => $roleName]);
        foreach (['active', 'locked', 'inactive'] as $status) {
            $name = $roleName.'-'.$status;
            ClientLogin::create(['client_role_id' => $role->id, 'status' => $status, 'name' => $name, 'username' => $name, 'email' => $name.'@example.test']);
        }
    }

    $mount = function (): UsersTable {
        $table = new UsersTable;
        $table->boot();
        $table->mount();

        return $table;
    };
    $names = function (UsersTable $table) use ($viewer): array {
        $query = (new ClientLoginRepository)->tableQueryForViewer($viewer);
        (new Filters($table))->handle($query, fn ($filtered) => $filtered);
        (new Sorting($table))->handle($query, fn ($sorted) => $sorted);

        return $query->get()->pluck('name')->all();
    };

    $table = $mount();
    $table->multiSelectChanged('list_role.name', 'Role', ['Editor', 'Reviewer']);
    $table->multiSelectChanged('starter_client_logins.status', 'Status', ['active', 'locked']);
    $expected = ['Editor-active', 'Editor-locked', 'Reviewer-active', 'Reviewer-locked'];
    expect($names($table))->toBe($expected);

    $restored = $mount();
    expect($names($restored))->toBe($expected);
    $restored->multiSelectChanged('list_role.name', 'Role', []);
    expect($names($restored))->toBe([...$expected, 'Guest-active', 'Guest-locked']);
});
