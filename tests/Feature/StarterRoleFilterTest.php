<?php

use Aldhi88\StarterKit\Livewire\Starter\UserManagement\RolesTable;
use Aldhi88\StarterKit\Livewire\Starter\UserManagement\UsersTable;
use PowerComponents\LivewirePowerGrid\Components\Filters\FilterManager;
use PowerComponents\LivewirePowerGrid\Components\Filters\FilterSelect;

it('uses an async role select without eagerly loading role options', function (string $table, string $column, string $field): void {
    app()->bind('filter', FilterManager::class);

    $filter = collect((new $table)->filters())->first(fn ($candidate): bool => $candidate->column === $column);

    expect($filter)->toBeInstanceOf(FilterSelect::class)
        ->and($filter->field)->toBe($field)
        ->and($filter->component)->toBe('starter-role-select-filter')
        ->and($filter->dataSource)->toBe([]);
})->with([
    'roles table' => [RolesTable::class, 'name', 'name'],
    'users table' => [UsersTable::class, 'role_name', 'list_role.name'],
]);
