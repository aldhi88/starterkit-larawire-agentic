<?php

use Aldhi88\StarterKit\Livewire\Cms\ContentTable;
use Aldhi88\StarterKit\Livewire\Starter\Logs\ActivityLogIndex;
use Aldhi88\StarterKit\Livewire\Starter\Logs\ActivityLogsTable;
use Aldhi88\StarterKit\Livewire\Starter\Settings\ModulesTable;
use Aldhi88\StarterKit\Livewire\Starter\UserManagement\RolesTable;
use Aldhi88\StarterKit\Livewire\Starter\UserManagement\UsersTable;
use Aldhi88\StarterKit\Support\Starter\StarterPaths;
use Aldhi88\StarterKit\Support\Starter\StarterTable;
use PowerComponents\LivewirePowerGrid\Providers\PowerGridServiceProvider;

it('starts every starter grid at twenty rows and retains the other bounded page sizes', function (string $table) {
    app()->register(PowerGridServiceProvider::class);
    $footer = (new $table)->setUp()['footer'];

    expect($footer->perPage)->toBe(20)
        ->and($footer->perPageValues)->toBe([10, 20, 25, 50, 100])
        ->and($footer->recordCount)->toBe('full');
})->with([UsersTable::class, RolesTable::class, ModulesTable::class, ActivityLogsTable::class, ContentTable::class]);

it('separates the Indonesian range display from the PowerGrid wire format', function (bool $withTime) {
    expect(StarterTable::dateRange($withTime))->toMatchArray([
        'mode' => 'range',
        'locale' => 'starter-id',
        'enableTime' => $withTime,
        'disableMobile' => true,
        'time_24hr' => true,
        'altInput' => true,
        'dateFormat' => $withTime ? 'Y-m-d H:i' : 'Y-m-d',
        'altFormat' => $withTime ? 'd/m/Y H:i' : 'd/m/Y',
    ]);
})->with([true, false]);

it('keeps the log index aligned with the grid on invalid size and reset', function () {
    $index = new ActivityLogIndex;
    expect($index->perPage)->toBe(20);
    $index->perPage = 25;
    $index->updated('perPage');
    expect($index->perPage)->toBe(25);
    $index->perPage = 999;
    $index->updated('perPage');
    expect($index->perPage)->toBe(20);
    $index->perPage = 10;
    $index->resetFilters();
    expect($index->perPage)->toBe(20);
});

it('routes existing and new hosts to preventive input and table rules', function () {
    foreach (['AGENTS.md', 'installer/templates/agents-connector.md'] as $path) {
        expect(file_get_contents(StarterPaths::path($path)))
            ->toContain('Prevent input mistakes before submission', 'Flatpickr', '20-row');
    }

    expect(file_get_contents(StarterPaths::path('docs/rules/ui-ux.md')))
        ->toContain('## Input controls', 'year selector', 'disableMobile: true', 'leading zeros', 'adaptive mask', 'StarterTable::footer()');
});
