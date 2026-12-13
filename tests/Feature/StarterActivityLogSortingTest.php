<?php

use Aldhi88\StarterKit\Contracts\Starter\ActivityLogInterface;
use Aldhi88\StarterKit\Livewire\Starter\Logs\ActivityLogsTable;
use Aldhi88\StarterKit\Models\Starter\ActivityLog;
use Aldhi88\StarterKit\Models\Starter\ClientLogin;
use Aldhi88\StarterKit\Models\Starter\ClientRole;
use Aldhi88\StarterKit\Repositories\Starter\ActivityLogRepository;
use Aldhi88\StarterKit\Services\Starter\AuthenticatedLoginService;
use Aldhi88\StarterKit\Support\Starter\StarterPaths;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Livewire\LivewireServiceProvider;
use PowerComponents\LivewirePowerGrid\Providers\PowerGridServiceProvider;
use PowerComponents\Turbine\DataSource\Processors\Database\Pipelines\Filters;
use PowerComponents\Turbine\DataSource\Processors\Database\Pipelines\Sorting;
use PowerComponents\Turbine\Providers\TurbineServiceProvider;

function activitySortingTable(): ActivityLogsTable
{
    view()->addNamespace('starter-shared', StarterPaths::path('resources/views'));
    app()->register(LivewireServiceProvider::class);
    app()->register(TurbineServiceProvider::class);
    app()->register(PowerGridServiceProvider::class);
    config(['livewire-powergrid.persist_driver' => 'session']);

    $viewer = new ClientLogin;
    $viewer->setRelation('role', new ClientRole(['code' => 'superuser']));
    $authentication = Mockery::mock(AuthenticatedLoginService::class);
    $authentication->shouldReceive('logViewer')->andReturn($viewer);
    $repository = Mockery::mock(ActivityLogInterface::class);
    $repository->shouldReceive('filterOptionsForViewer')->andReturn([
        'actors' => collect(), 'roles' => collect(), 'apps' => collect(), 'routes' => collect(),
    ]);
    $repository->shouldReceive('tableQueryForViewer')->andReturnUsing(
        fn () => (new ActivityLogRepository)->tableQueryForViewer($viewer),
    );

    $table = new ActivityLogsTable;
    $table->boot();
    $table->bootUsesStarterTable($repository, $authentication);
    $table->mount();

    return $table;
}

it('orders grouped activity by the latest timestamp before paginating rather than insertion ID', function (): void {
    Schema::create('starter_client_logins', fn (Blueprint $table) => $table->id());
    (require StarterPaths::path('database/migrations/starter/2026_07_27_185235_create_starter_logs_table.php'))->up();
    (require StarterPaths::path('database/migrations/starter/2026_11_02_000000_add_access_aggregation_to_starter_logs.php'))->up();

    foreach ([
        [1, 'newest', '2026-10-16 15:30:00'],
        [2, 'oldest', '2026-10-15 23:59:59'],
        [3, 'middle', '2026-10-16 09:00:00'],
        [4, 'middle', '2026-10-16 09:00:01'],
    ] as [$id, $action, $time]) {
        DB::table('starter_logs')->insert([
            'id' => $id, 'action_id' => $action, 'action_key' => 'test.browse',
            'action_label' => $action, 'event' => 'browse', 'auditable_type' => 'test',
            'auditable_id' => '1', 'created_at' => $time,
        ]);
    }

    $table = activitySortingTable();
    $query = (new Sorting($table))->handle($table->datasource(), fn ($query) => $query);
    $firstPage = (clone $query)->paginate(2);
    $secondPage = (clone $query)->paginate(2, ['*'], 'page', 2);

    expect($firstPage->pluck('action_id')->all())->toBe(['newest', 'middle'])
        ->and($secondPage->pluck('action_id')->all())->toBe(['oldest']);

    $table->sortBy('created_at');
    $ascending = (new Sorting($table))->handle($table->datasource(), fn ($query) => $query);
    expect($ascending->pluck('action_id')->all())->toBe(['oldest', 'middle', 'newest']);
});

it('repairs the persisted implicit ID sort while keeping filters and explicit column sorting', function (string $field, string $direction, string $expectedField, string $expectedDirection): void {
    $filters = ['action_label' => ['type' => 'input_text', 'value' => 'Login']];
    Session::put('pg7:starter-activity-logs-table', json_encode([
        'sortField' => $field, 'sortDirection' => $direction, 'sortArray' => [], 'multiSort' => false,
        'filters' => $filters, 'enabledFilters' => [],
    ], JSON_THROW_ON_ERROR));

    $table = activitySortingTable();
    expect($table->sortField)->toBe($expectedField)
        ->and($table->sortDirection)->toBe($expectedDirection)
        ->and($table->filters)->toBe($filters);

    $restored = activitySortingTable();
    expect($restored->sortField)->toBe($expectedField)
        ->and($restored->sortDirection)->toBe($expectedDirection);
})->with([
    ['id', 'asc', 'created_at', 'desc'],
    ['created_at', 'asc', 'created_at', 'asc'],
    ['action_label', 'desc', 'action_label', 'desc'],
]);

it('filters categories before pagination and persists the selection across table mounts', function (): void {
    Schema::create('starter_client_logins', fn (Blueprint $table) => $table->id());
    (require StarterPaths::path('database/migrations/starter/2026_07_27_185235_create_starter_logs_table.php'))->up();
    (require StarterPaths::path('database/migrations/starter/2026_11_02_000000_add_access_aggregation_to_starter_logs.php'))->up();
    foreach (['business' => ['updated', 'web'], 'access' => ['access', 'web'], 'security' => ['security', 'web'], 'automated' => ['updated', 'automated']] as $category => [$event, $source]) {
        for ($i = 0; $i < 3; $i++) {
            DB::table('starter_logs')->insert([
                'action_id' => $category.'-'.$i, 'action_key' => 'test.'.$category,
                'action_label' => $category, 'event' => $event, 'source' => $source,
                'auditable_type' => 'Request', 'auditable_id' => '1', 'created_at' => now(),
            ]);
        }
    }
    foreach (['business', 'access', 'security', 'automated'] as $category) {
        $table = activitySortingTable();
        $table->putFilterRecord('category', 'select', $category);
        $table->setPage(2);
        $table->commitFilters();
        expect($table->getPage())->toBe(1);
        $restored = activitySortingTable();
        expect($restored->filters)->toBe($table->filters);
        $query = (new Filters($restored))->handle($restored->datasource(), fn ($query) => $query);
        $first = (clone $query)->paginate(2);
        $last = (clone $query)->paginate(2, ['*'], 'page', 2);
        expect($first->total())->toBe(3)->and($first->count())->toBe(2)
            ->and($last->count())->toBe(1)->and($last->first()->category)->toBe($category);
    }
});

it('renders the full activity label as escaped text on the detail button for its group', function (): void {
    $id = (string) Str::ulid();
    $label = str_repeat('Pembaruan aktivitas ', 8).'<arsip> "terbaru"';
    $log = new ActivityLog(['action_id' => $id, 'action_label' => $label]);
    $render = activitySortingTable()->fields()->fields['action_label'];

    expect((string) $render($log))->toContain('data-starter-log-detail="'.$id.'"', '>'.e($label).'</button>')
        ->not->toContain('<arsip>');
});
