<?php

use Aldhi88\StarterKit\Console\Commands\Starter\SyncCommand;
use Aldhi88\StarterKit\Contracts\Starter\AppInterface;
use Aldhi88\StarterKit\Contracts\Starter\AppModInterface;
use Aldhi88\StarterKit\Contracts\Starter\AppModSettingsInterface;
use Aldhi88\StarterKit\Contracts\Starter\ClientLoginInterface;
use Aldhi88\StarterKit\Contracts\Starter\ClientRoleInterface;
use Aldhi88\StarterKit\Contracts\Starter\MenuLayoutInterface;
use Aldhi88\StarterKit\Contracts\Starter\ModuleGroupInterface;
use Aldhi88\StarterKit\Contracts\Starter\ModuleOrderInterface;
use Aldhi88\StarterKit\Http\Middleware\Starter\StarterAdmin;
use Aldhi88\StarterKit\Http\Middleware\Starter\StarterLogAccess;
use Aldhi88\StarterKit\Livewire\Starter\Settings\ModulesTable;
use Aldhi88\StarterKit\Livewire\Starter\UserManagement\RoleForm;
use Aldhi88\StarterKit\Livewire\Starter\UserManagement\UserForm;
use Aldhi88\StarterKit\Models\Starter\ActivityLog;
use Aldhi88\StarterKit\Models\Starter\App;
use Aldhi88\StarterKit\Models\Starter\ClientLogin;
use Aldhi88\StarterKit\Models\Starter\ClientRole;
use Aldhi88\StarterKit\Repositories\Starter\AppModRepository;
use Aldhi88\StarterKit\Repositories\Starter\AppRepository;
use Aldhi88\StarterKit\Repositories\Starter\ClientLoginRepository;
use Aldhi88\StarterKit\Repositories\Starter\ClientRoleRepository;
use Aldhi88\StarterKit\Repositories\Starter\MenuLayoutRepository;
use Aldhi88\StarterKit\Repositories\Starter\ModuleGroupRepository;
use Aldhi88\StarterKit\Services\Starter\AuditLogService;
use Aldhi88\StarterKit\Services\Starter\MenuLayoutService;
use Aldhi88\StarterKit\Services\Starter\ModuleGroupService;
use Aldhi88\StarterKit\Services\Starter\ModuleSettingsService;
use Aldhi88\StarterKit\Services\Starter\UserManagementRoleService;
use Aldhi88\StarterKit\Services\Starter\UserManagementUserService;
use Aldhi88\StarterKit\Support\Starter\StarterPaths;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Livewire\LivewireServiceProvider;
use PowerComponents\LivewirePowerGrid\Providers\PowerGridServiceProvider;
use Symfony\Component\HttpKernel\Exception\HttpException;

beforeEach(function (): void {
    config(['app.key' => 'base64:'.base64_encode(str_repeat('r', 32))]);
    app()->register(LivewireServiceProvider::class);
    foreach (['185232_create_starter_identity_tables', '185233_create_starter_app_metadata_tables', '185235_create_starter_logs_table'] as $name) {
        (require StarterPaths::path('database/migrations/starter/2026_07_27_'.$name.'.php'))->up();
    }
    (require StarterPaths::path('database/migrations/starter/2026_11_02_000000_add_access_aggregation_to_starter_logs.php'))->up();
    (require StarterPaths::path('database/migrations/starter/2026_12_12_071054_create_starter_module_groups.php'))->up();
    (require StarterPaths::path('database/migrations/starter/2026_12_12_194500_add_display_order_to_starter_app_mods.php'))->up();
    app()->bind(ClientLoginInterface::class, ClientLoginRepository::class);
    app()->bind(ClientRoleInterface::class, ClientRoleRepository::class);
    app()->bind(ModuleGroupInterface::class, ModuleGroupRepository::class);
    app()->bind(AppModInterface::class, AppModRepository::class);
    app()->bind(AppModSettingsInterface::class, AppModRepository::class);
    app()->bind(ModuleOrderInterface::class, AppModRepository::class);
    app()->scoped(AuditLogService::class);
    $this->managerRole = ClientRole::create(['code' => 'manager', 'name' => 'Manager', 'can_manage_settings' => true, 'can_view_logs' => false]);
    $this->logRole = ClientRole::create(['code' => 'auditor', 'name' => 'Auditor', 'can_view_logs' => true]);
    $this->manager = ClientLogin::create(['name' => 'Manager', 'username' => 'manager', 'email' => 'manager@example.test', 'client_role_id' => $this->managerRole->id]);
    $this->actingAs($this->manager);
});

it('keeps settings and log capabilities independent for all four combinations', function (bool $settings, bool $logs): void {
    $this->managerRole->update(['can_manage_settings' => $settings, 'can_view_logs' => $logs]);
    $this->manager->unsetRelation('role');
    Route::get('/settings-gate', fn () => 'settings')->middleware(StarterAdmin::class);
    Route::get('/logs-gate', fn () => 'logs')->middleware(StarterLogAccess::class);
    $this->get('/settings-gate')->assertStatus($settings ? 200 : 403);
    $this->get('/logs-gate')->assertStatus($logs ? 200 : 403);
})->with([[true, false], [false, true], [true, true], [false, false]]);

it('rejects granting log access on an existing or newly created role and audits the denial', function (bool $existing): void {
    $id = $existing ? $this->managerRole->id : null;
    try {
        app(UserManagementRoleService::class)->saveRole($this->manager, $id, [
            'code' => 'manager', 'name' => 'Manager', 'can_manage_settings' => true, 'can_view_logs' => true,
        ], []);
        $this->fail('The unauthorized grant must fail.');
    } catch (HttpException $exception) {
        expect($exception->getStatusCode())->toBe(403);
    }
    expect($this->managerRole->fresh()->can_view_logs)->toBeFalse()
        ->and(ClientRole::count())->toBe(2)
        ->and(ActivityLog::where('action_key', 'authorization.role_access_denied')->where('client_login_id', $this->manager->id)->count())->toBe(1);
})->with([true, false]);

it('allows ordinary settings role updates without enabling logs and lets a permitted manager grant logs', function (): void {
    $roles = app(UserManagementRoleService::class);
    $saved = $roles->saveRole($this->manager, $this->managerRole->id, ['code' => 'manager', 'name' => 'Updated', 'can_manage_settings' => true, 'can_view_logs' => false], []);
    expect($saved->canViewLogs())->toBeFalse();
    $this->managerRole->update(['can_view_logs' => true]);
    $this->manager->unsetRelation('role');
    $created = $roles->saveRole($this->manager, null, ['code' => 'delegate', 'name' => 'Delegate', 'can_manage_settings' => false, 'can_view_logs' => true], []);
    expect($created->canViewLogs())->toBeTrue()->and($created->canManageSettings())->toBeFalse();
});

it('rejects a forged Livewire grant even when its checkbox is disabled', function (string $theme): void {
    config(['starter.theme' => $theme]);
    View::addLocation(StarterPaths::path("resources/themes/{$theme}/views"));
    View::addNamespace('starter-shared', StarterPaths::path('resources/views'));
    require StarterPaths::path('routes/starter/global.php');
    Livewire::test(RoleForm::class)
        ->assertSee('role-can-view-logs', false)
        ->set('roleForm.code', 'forged')->set('roleForm.name', 'Forged')
        ->set('roleForm.can_manage_settings', true)->set('roleForm.can_view_logs', true)
        ->call('save')->assertForbidden();
    expect(ClientRole::where('code', 'forged')->exists())->toBeFalse();
})->with(['tabler', 'vuexy', 'dashcode']);

it('shows user-facing validation labels instead of Livewire property names', function (string $theme): void {
    config(['starter.theme' => $theme]);
    View::addLocation(StarterPaths::path("resources/themes/{$theme}/views"));
    View::addNamespace('starter-shared', StarterPaths::path('resources/views'));
    require StarterPaths::path('routes/starter/global.php');

    Livewire::test(UserForm::class)
        ->call('save')
        ->assertHasErrors(['userForm.name' => 'required', 'userForm.username' => 'required', 'userForm.role_id' => 'required'])
        ->assertSee('nama tampilan');
})->with(['tabler', 'vuexy', 'dashcode']);

it('blocks indirect elevation by role assignment and by taking over a privileged account', function (string $operation): void {
    $target = ClientLogin::create(['name' => 'Auditor', 'username' => 'auditor', 'email' => 'auditor@example.test', 'client_role_id' => $this->logRole->id]);
    $users = app(UserManagementUserService::class);
    try {
        match ($operation) {
            'self-assign' => $users->saveUser($this->manager, $this->manager->id, ['name' => 'Manager', 'username' => 'manager', 'email' => 'manager@example.test', 'client_role_id' => $this->logRole->id, 'status' => 'active']),
            'password-reset' => $users->resetPassword($this->manager, $target->id),
            'privileged-update' => $users->saveUser($this->manager, $target->id, ['name' => 'Auditor', 'username' => 'auditor', 'email' => 'changed@example.test', 'client_role_id' => $this->managerRole->id, 'status' => 'active']),
            'role-update' => app(UserManagementRoleService::class)->saveRole($this->manager, $this->logRole->id, ['code' => 'auditor', 'name' => 'Auditor', 'can_view_logs' => false], []),
            'archive' => $users->archiveUsers($this->manager, [$this->manager->id, $target->id]),
        };
        $this->fail('Indirect privilege elevation must fail.');
    } catch (HttpException $exception) {
        expect($exception->getStatusCode())->toBe(403);
    }
    expect($this->manager->fresh()->client_role_id)->toBe($this->managerRole->id)
        ->and($target->fresh()->email)->toBe('auditor@example.test')
        ->and($target->fresh()->trashed())->toBeFalse()
        ->and($this->logRole->fresh()->can_view_logs)->toBeTrue();
})->with(['self-assign', 'password-reset', 'privileged-update', 'role-update', 'archive']);

it('limits assignable roles without exposing the Superuser or roles beyond the actor authority', function (): void {
    ClientRole::create(['code' => 'superuser', 'name' => 'Superuser', 'is_system' => true]);
    expect(app(ClientRoleInterface::class)->allAssignableForViewer($this->manager)->pluck('code')->all())->toBe(['manager']);
});

it('pages searchable role options and respects archived and system role visibility', function (): void {
    $service = app(UserManagementRoleService::class);
    foreach (range(1, 23) as $index) {
        ClientRole::create(['code' => "filter-$index", 'name' => sprintf('Filter %02d', $index)]);
    }
    ClientRole::create(['code' => 'hidden', 'name' => 'Filter hidden', 'is_system' => true]);
    ClientRole::create(['code' => 'archived', 'name' => 'Filter archived'])->delete();

    $first = $service->filterPage($this->manager, 'Filter', 1);
    expect($first['options'])->toHaveCount(20)->and($first['hasMore'])->toBeTrue()
        ->and($service->filterPage($this->manager, 'Filter', 2))->toBe(['options' => ['Filter 21', 'Filter 22', 'Filter 23'], 'hasMore' => false])
        ->and($service->filterPage($this->manager, 'archived', 1, 'archived')['options'])->toBe(['Filter archived'])
        ->and($service->filterPage($this->manager, 'hidden', 1, 'all')['options'])->toBe([]);
});

it('tracks module label overrides independently and restores configuration defaults', function (): void {
    (require StarterPaths::path('database/migrations/starter/2026_12_09_034318_add_label_overrides_to_starter_app_mods.php'))->up();
    config(['apps.hr.mods.staff' => ['name' => 'Staff', 'desc' => 'Directory']]);
    $app = App::create(['name' => 'HR', 'subdomain' => 'hr']);
    $module = $app->mods()->create(['code' => 'staff', 'name' => 'Staff', 'desc' => 'Directory']);
    $service = app(ModuleSettingsService::class);
    $service->save($module->id, 'Employees', 'Directory');
    expect($module->refresh()->custom_name)->toBeTrue()->and($module->custom_desc)->toBeFalse();
    $service->save($module->id, 'Staff', null);
    expect($module->refresh()->custom_name)->toBeFalse()->and($module->custom_desc)->toBeTrue()
        ->and($module->code)->toBe('staff')->and($module->desc)->toBeNull()
        ->and(ActivityLog::where('action_key', 'module.update')->exists())->toBeTrue();
    $service->save($module->id, 'Staff', 'Ignored', true, false);
    expect($module->refresh()->custom_name)->toBeTrue()->and($module->desc)->toBe('Directory')
        ->and($module->custom_desc)->toBeFalse();
    config(['apps.hr.mods.staff.name' => 'Updated staff']);
    $service->save($module->id, 'Ignored', 'Custom description', false, true);
    expect($module->refresh()->name)->toBe('Updated staff')->and($module->custom_name)->toBeFalse()
        ->and($module->desc)->toBe('Custom description')->and($module->custom_desc)->toBeTrue();
});

it('denies module edits without settings access', function (): void {
    $this->managerRole->update(['can_manage_settings' => false]);
    $this->manager->unsetRelation('role');
    try {
        app(ModuleSettingsService::class)->save(1, 'Unauthorized', null);
        $this->fail('Module update should have been denied.');
    } catch (HttpException $exception) {
        expect($exception->getStatusCode())->toBe(403);
    }
});

it('keeps direct grants across group switches and atomically maintains the union and landings', function (): void {
    $app = App::create(['name' => 'HR', 'subdomain' => 'hr']);
    $modules = $menus = [];
    foreach (['direct', 'shared', 'extra'] as $code) {
        $mod = $app->mods()->create(['code' => $code, 'name' => $code]);
        $route = $mod->routes()->create(['name' => 'hr.'.$code.'.index', 'method' => 'GET', 'uri' => '/'.$code]);
        $modules[$code] = $mod->id;
        $menus[$code] = $mod->menus()->create(['label' => $code, 'app_route_id' => $route->id])->id;
    }
    $roles = app(UserManagementRoleService::class);
    $groups = app(ModuleGroupService::class);
    $data = ['code' => 'legacy', 'name' => 'Legacy'];
    $direct = [$modules['direct']];
    $role = $roles->saveRole($this->manager, null, $data, $direct, [$app->id => $menus['direct']]);
    $group = $groups->save($this->manager, null, 0, 'Manager', '', [$modules['shared']], []);
    $overlap = $groups->save($this->manager, null, 0, 'Manager Plus', '', [$modules['shared'], $modules['extra']], []);
    expect($role->fresh()->mods->modelKeys())->toEqual($direct);
    $role = $roles->saveRole($this->manager, $role->id, $data, $direct, [$app->id => $menus['shared']], [$group->id, $overlap->id]);
    expect($role->mods->modelKeys())->toEqualCanonicalizing([$modules['shared'], $modules['extra']])
        ->and($role->savedDirectModules->modelKeys())->toEqual($direct);
    expect(fn () => $groups->delete($this->manager, $group->id))->toThrow(ValidationException::class);
    $groups->save($this->manager, $overlap->id, $overlap->fresh()->revision, 'Manager Plus', '', [], []);
    expect($role->fresh()->mods->modelKeys())->toEqual([$modules['shared']]);
    expect(fn () => $groups->save($this->manager, $group->id, $group->fresh()->revision, 'Manager', '', [$modules['extra']], []))->toThrow(ValidationException::class);
    expect($role->fresh()->mods->modelKeys())->toEqual([$modules['shared']]);
    $group = $groups->save($this->manager, $group->id, $group->fresh()->revision, 'Manager', '', [$modules['extra']], [$role->id => [$app->id => $menus['extra']]]);
    expect($role->fresh()->landings->first()->app_menu_id)->toBe($menus['extra']);
    $groups->save($this->manager, $group->id, $group->revision, 'Manager', '', [], []);
    expect($role->fresh()->mods)->toBeEmpty()->and($role->fresh()->landings)->toBeEmpty();
    $roles->saveRole($this->manager, $role->id, $data, $direct, [$app->id => $menus['direct']], []);
    expect($role->fresh()->mods->modelKeys())->toEqual($direct)->and($role->fresh()->moduleGroups)->toBeEmpty();
    $groups->delete($this->manager, $group->id);
});

it('protects group edits when a linked role is privileged or archived and rejects a stale editor', function (): void {
    $groups = app(ModuleGroupService::class);
    $group = $groups->save($this->manager, null, 0, 'Operations', '', [], []);
    $groups->save($this->manager, $group->id, $group->revision, 'Operations v2', '', [], []);
    expect(fn () => $groups->save($this->manager, $group->id, $group->revision, 'Stale', '', [], []))->toThrow(ValidationException::class);
    $this->logRole->moduleGroups()->attach($group);
    $this->logRole->delete();
    expect(fn () => $groups->save($this->manager, $group->id, $group->fresh()->revision, 'Changed', '', [], []))->toThrow(HttpException::class);
    expect(fn () => $groups->delete($this->manager, $group->id))->toThrow(ValidationException::class);
    expect($group->fresh()->name)->toBe('Operations v2');
});

it('limits the alphabetic module preview per group without changing the membership count', function (): void {
    $app = App::create(['name' => 'CMS', 'subdomain' => 'cms']);
    $ids = [];
    foreach (['Media', 'News', 'Cards', 'Pages'] as $name) {
        $ids[] = $app->mods()->create(['code' => strtolower($name), 'name' => $name])->id;
    }

    $groups = app(ModuleGroupService::class);
    $groups->save($this->manager, null, 0, 'Editorial', '', $ids, []);
    $groups->save($this->manager, null, 0, 'Production', '', $ids, []);
    $page = app(ModuleGroupInterface::class)->paginate('');

    expect($page->total())->toBe(2);
    foreach ($page as $group) {
        expect($group->modules_count)->toBe(4)
            ->and($group->modules->pluck('name')->all())->toBe(['Cards', 'Media', 'News']);
    }
});

it('saves only the chosen source of module access from the role form', function (string $mode): void {
    View::addLocation(StarterPaths::path('resources/themes/tabler/views'));
    View::addNamespace('starter-shared', StarterPaths::path('resources/views'));
    require StarterPaths::path('routes/starter/global.php');
    $app = App::create(['name' => 'Operations', 'subdomain' => 'ops']);
    $ids = [];
    foreach (['direct', 'shared'] as $code) {
        $module = $app->mods()->create(['code' => $code, 'name' => $code]);
        $route = $module->routes()->create(['name' => 'ops.'.$code.'.index', 'method' => 'GET', 'uri' => '/'.$code]);
        $module->menus()->create(['label' => $code, 'app_route_id' => $route->id]);
        $ids[$code] = $module->id;
    }
    $group = app(ModuleGroupService::class)->save($this->manager, null, 0, 'Operations', '', [$ids['shared']], []);
    $form = Livewire::test(RoleForm::class)
        ->assertSee('Pilih modul langsung')->assertSee('Gunakan grup modul')
        ->set('roleForm.name', 'Operator')->set('roleForm.code', 'operator')
        ->set('roleForm.module_ids', [(string) $ids['direct']])
        ->set('accessMode', 'groups')->call('save')->assertHasErrors('groupIds')
        ->set('groupIds', [(string) $group->id]);
    if ($mode === 'direct') {
        $form->set('accessMode', 'direct');
    }
    $form->call('save')->assertHasNoErrors();
    $role = ClientRole::where('code', 'operator')->firstOrFail();
    expect($role->mods->modelKeys())->toEqual([$ids[$mode === 'groups' ? 'shared' : 'direct']])
        ->and($role->moduleGroups->modelKeys())->toEqual($mode === 'groups' ? [$group->id] : []);
    Livewire::test(RoleForm::class, ['roleId' => $role->id])->assertSet('accessMode', $mode);
})->with(['direct', 'groups']);

it('renders labelled two-line landing choices for both access forms', function (string $theme): void {
    config(['starter.theme' => $theme]);
    View::addLocation(StarterPaths::path('resources/themes/'.$theme.'/views'));
    View::addNamespace('starter-shared', StarterPaths::path('resources/views'));
    $module = (object) [
        'name' => 'Dashboard',
        'desc' => 'Informasi operasional',
        'app' => (object) ['name' => 'HR'],
        'menus' => collect([(object) ['id' => 17, 'label' => 'Overview']]),
    ];
    foreach (['roleForm.landing_menu_ids', 'replacements.3'] as $field) {
        $html = View::make('starter-shared::components.group-landings', [
            'appModules' => collect([5 => collect([$module])]),
            'field' => $field,
        ])->render();

        expect($html)->toContain('role="listbox"')
            ->toContain('for="'.$field.'-5"')
            ->toContain('data-value="17"')
            ->toContain('<strong>Dashboard</strong>')
            ->toContain('<small>Overview · Informasi operasional</small>');
    }
})->with(['dashcode', 'tabler', 'vuexy']);

it('preserves legacy module order on upgrade and moves relative to modules in the same application', function (): void {
    (require StarterPaths::path('database/migrations/starter/2026_12_12_194500_add_display_order_to_starter_app_mods.php'))->down();
    $app = App::create(['name' => 'Operations', 'subdomain' => 'ops']);
    $other = App::create(['name' => 'Finance', 'subdomain' => 'fin']);
    $legacy = [];
    foreach (['accounts', 'reports', 'dashboard'] as $code) {
        $legacy[$code] = $app->mods()->create(['name' => ucfirst($code), 'code' => $code])->id;
    }
    $external = $other->mods()->create(['name' => 'Reports', 'code' => 'reports']);
    $this->managerRole->mods()->sync(array_values($legacy));
    config(['apps.ops.mods' => array_fill_keys(['dashboard', 'accounts', 'reports'], [])]);
    (require StarterPaths::path('database/migrations/starter/2026_12_12_194500_add_display_order_to_starter_app_mods.php'))->up();

    $repo = app(AppModInterface::class);
    $service = app(ModuleSettingsService::class);
    [$a, $r, $d] = array_values($legacy);
    expect($repo->forApp($app)->modelKeys())->toBe([$d, $a, $r])
        ->and($app->mods()->whereNotNull('display_order')->count())->toBe(0);

    $service->move($app->id, $r, $d, false);
    $service->move($app->id, $r, $d, false);
    expect($repo->forApp($app)->modelKeys())->toBe([$r, $d, $a])
        ->and($repo->forApp($app, onlyIds: [$a, $r])->modelKeys())->toBe([$r, $a])
        ->and($service->tableQuery($app->id, true)->where('app_id', $app->id)->get()->modelKeys())->toBe([$r, $d, $a]);
    $service->move($app->id, $r, null, true);
    (require StarterPaths::path('database/migrations/starter/2026_12_09_034318_add_label_overrides_to_starter_app_mods.php'))->up();
    $source = collect(['dashboard', 'news', 'reports', 'accounts'])
        ->mapWithKeys(fn (string $code) => [$code => ['name' => ucfirst($code)]])->all();
    $sync = new ReflectionMethod(SyncCommand::class, 'syncMods');
    $synced = $sync->invoke(app(SyncCommand::class), $app, $source);
    $new = $synced->get('news');
    expect($repo->forApp($app)->modelKeys())->toBe([$d, $r, $a, $new->id])
        ->and(fn () => $service->move($app->id, $a, $external->id, true))->toThrow(ValidationException::class)
        ->and($external->fresh()->display_order)->toBeNull()
        ->and($this->managerRole->mods()->count())->toBe(3);
    $this->managerRole->update(['can_manage_settings' => false]);
    $this->manager->unsetRelation('role');
    expect(fn () => $service->move($app->id, $d, $a, true))->toThrow(HttpException::class);
});

it('resets module filters on a fresh visit and retains the saved application order', function (string $theme): void {
    app()->register(PowerGridServiceProvider::class);
    app()->bind(AppInterface::class, AppRepository::class);
    config(['starter.theme' => $theme, 'livewire-powergrid.filter' => 'inline', 'livewire-powergrid.persist_driver' => 'session']);
    View::addLocation(StarterPaths::path('resources/themes/'.$theme.'/views'));
    View::addNamespace('starter-shared', StarterPaths::path('resources/views'));
    $app = App::create(['name' => 'Operations', 'subdomain' => 'ops']);
    $other = App::create(['name' => 'Finance', 'subdomain' => 'fin']);
    $first = $app->mods()->create(['code' => 'alpha', 'name' => 'Alpha module']);
    $second = $app->mods()->create(['code' => 'beta', 'name' => 'Beta module']);
    $external = $other->mods()->create(['code' => 'gamma', 'name' => 'Gamma module']);

    $table = Livewire::test(ModulesTable::class)->call('sortBy', 'name')->assertSet('sortField', 'name')
        ->set('filters.app_name.value', (string) $app->id)->assertSet('sortField', '')
        ->assertSee('Tahan dan seret baris')->assertSeeHtml('data-module-handle="'.$second->id.'"')->assertDontSee('Gamma module');
    $table->call('moveModule', $second->id, $first->id, false)->assertHasNoErrors();
    expect(app(AppModInterface::class)->forApp($app)->modelKeys())->toBe([$second->id, $first->id])
        ->and($external->fresh()->display_order)->toBeNull();

    // A session created by an older package version can still contain filters.
    session()->put('pg7:starter-modules-table', json_encode(['filters' => $table->get('filters')], JSON_THROW_ON_ERROR));

    Livewire::test(ModulesTable::class)
        ->assertSee('Gamma module')->assertSee('Alpha module')->assertDontSeeHtml('data-module-handle="');

    Livewire::withQueryParams(['aplikasi' => $app->id, 'kode' => 'alpha'])->test(ModulesTable::class)
        ->assertSee('Alpha module')->assertDontSee('Beta module')->assertDontSee('Gamma module');

    Livewire::withQueryParams(['aplikasi' => $app->id])->test(ModulesTable::class)
        ->assertSeeHtmlInOrder(['data-module-handle="'.$second->id.'"', 'data-module-handle="'.$first->id.'"'])
        ->call('sortBy', 'name')->assertSee('Gunakan urutan modul')->assertDontSeeHtml('data-module-handle="'.$second->id.'"')
        ->call('useModuleOrder')->assertSee('Tahan dan seret baris')
        ->call('moveModule', $second->id, $external->id, true)->assertHasErrors('moduleOrder');
    expect($external->fresh()->display_order)->toBeNull();
})->with(['tabler', 'vuexy', 'dashcode']);

it('layers menu presentation by app and role without changing the registry or grants', function (): void {
    (require StarterPaths::path('database/migrations/starter/2026_09_17_000000_add_is_visible_to_starter_app_menus.php'))->up();
    app()->bind(MenuLayoutInterface::class, MenuLayoutRepository::class);
    $app = App::create(['name' => 'Finance', 'subdomain' => 'finance']);
    $other = App::create(['name' => 'Operations', 'subdomain' => 'ops']);
    $staff = $app->mods()->create(['code' => 'staff', 'name' => 'Staff']);
    $admin = $app->mods()->create(['code' => 'admin', 'name' => 'Admin']);
    $this->managerRole->mods()->attach($staff);
    $this->logRole->mods()->attach($admin);
    $route = $staff->routes()->create(['name' => 'finance.staff.index', 'uri' => 'staff', 'method' => 'GET']);
    $menu = $staff->menus()->create(['label' => 'Employees', 'app_route_id' => $route->id]);
    $admin->menus()->create(['label' => 'Back office']);
    (require StarterPaths::path('database/migrations/starter/2026_12_15_000000_create_starter_menu_layouts.php'))->up();
    config(['apps.finance' => [
        'menu_groups' => ['payroll' => 'Payroll'],
        'mods' => ['staff' => ['menus' => [['label' => 'Employees', 'group' => 'payroll', 'code' => 'employees']]]],
    ]]);
    $service = app(MenuLayoutService::class);
    $original = $service->editor($app->id, 0);
    $draft = $original['layout'];
    $key = $draft['order']['config-payroll'][0];
    expect($draft['items'])->toHaveCount(2);
    $draft['items'][$key]['label'] = 'Direktori';
    $draft['groups']['config-payroll'] = 'Layanan';
    $service->save($app->id, 0, $original['revision'], $draft);
    expect(fn () => $service->save($app->id, 0, $original['revision'], null))->toThrow(ValidationException::class);
    $role = $this->managerRole->id;
    $state = $service->editor($app->id, $role);
    expect($state['layout']['items'])->toHaveCount(1)
        ->and($state['layout']['items'][$key]['label'])->toBe('Direktori')
        ->and($service->editor($other->id, 0)['changes'])->toBeEmpty()
        ->and(fn () => $service->editor($app->id, $this->logRole->id))->toThrow(HttpException::class);
    $mine = $state['layout'];
    $mine['items'][$key]['visible'] = false;
    $service->save($app->id, $role, $state['revision'], $mine);
    $menu->update(['label' => 'Directory']);
    config(['apps.finance.mods.staff.menus.0.label' => 'Directory']);
    $after = $service->editor($app->id, $role);
    expect($after['layout']['items'][$key]['label'])->toBe('Direktori')
        ->and($after['layout']['items'][$key]['visible'])->toBeFalse()
        ->and($menu->refresh()->is_visible)->toBeTrue()
        ->and($this->managerRole->mods()->pluck('starter_app_mods.id')->all())->toBe([$staff->id]);
    $service->save($app->id, $role, $after['revision'], null);
    expect($service->editor($app->id, $role)['layout']['items'][$key]['visible'])->toBeTrue();
    $service->save($app->id, 0, $service->editor($app->id, 0)['revision'], null);
    expect($service->editor($app->id, $role)['layout']['items'][$key]['label'])->toBe('Directory')
        ->and(ActivityLog::where('action_key', 'menu.layout')->exists())->toBeTrue();
});
