<?php

use Aldhi88\StarterKit\Livewire\Starter\UserManagement\RolesTable;
use Aldhi88\StarterKit\Livewire\Starter\UserManagement\UsersTable;
use PowerComponents\LivewirePowerGrid\Components\Filters\FilterInputText;
use PowerComponents\LivewirePowerGrid\Components\Filters\FilterManager;

it('filters role names on the server without loading role options', function (string $table, string $column, string $field): void {
    app()->bind('filter', FilterManager::class);

    $filter = collect((new $table)->filters())->first(fn ($candidate): bool => $candidate->column === $column);

    expect($filter)->toBeInstanceOf(FilterInputText::class)
        ->and($filter->field)->toBe($field)
        ->and($filter->operators)->toBe(['contains']);
})->with([
    'roles table' => [RolesTable::class, 'name', 'name'],
    'users table' => [UsersTable::class, 'role_name', 'list_role.name'],
]);
