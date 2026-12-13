<?php

namespace Aldhi88\StarterKit\Repositories\Starter;

use Aldhi88\StarterKit\Contracts\Starter\AppModInterface;
use Aldhi88\StarterKit\Contracts\Starter\AppModSettingsInterface;
use Aldhi88\StarterKit\Contracts\Starter\ModuleOrderInterface;
use Aldhi88\StarterKit\Models\Starter\App;
use Aldhi88\StarterKit\Models\Starter\AppMod;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class AppModRepository implements AppModInterface, AppModSettingsInterface, ModuleOrderInterface
{
    public function allForUserAccessPreview(): Collection
    {
        return AppMod::query()
            ->with('app')
            ->orderBy('app_id')
            ->orderByRaw('CASE WHEN display_order IS NULL THEN 1 ELSE 0 END')
            ->orderBy('display_order')->orderBy('name')
            ->get();
    }

    public function allForRoleAccessManagement(): Collection
    {
        return AppMod::query()
            ->with([
                'app',
                'menus' => function ($query): void {
                    $query
                        ->with('route')
                        ->whereNotNull('app_route_id')
                        ->orderBy('order');
                },
            ])
            ->orderBy('app_id')
            ->orderByRaw('CASE WHEN display_order IS NULL THEN 1 ELSE 0 END')
            ->orderBy('display_order')->orderBy('name')
            ->get();
    }

    public function forIdsWithNavigableMenus(array $ids): Collection
    {
        return AppMod::query()
            ->with([
                'app',
                'menus' => function ($query): void {
                    $query
                        ->with('route')
                        ->whereNotNull('app_route_id')
                        ->orderBy('order');
                },
            ])
            ->whereIn('id', $ids)
            ->get();
    }

    public function accessStats(): array
    {
        $stats = AppMod::query()
            ->selectRaw('COUNT(*) as modules_count, COUNT(DISTINCT app_id) as apps_count')
            ->first();

        return [
            'apps' => (int) $stats->apps_count,
            'modules' => (int) $stats->modules_count,
        ];
    }

    public function forApp(App $app, array $with = [], array $onlyIds = []): EloquentCollection
    {
        $query = AppMod::query()->whereBelongsTo($app)->with($with)
            ->when($onlyIds !== [], fn ($query) => $query->whereKey($onlyIds));

        return $this->inAppOrder($query, $app)->get();
    }

    /** @param Builder<AppMod> $query
     * @return Builder<AppMod>
     */
    private function inAppOrder(Builder $query, App $app): Builder
    {
        $query->orderByRaw('CASE WHEN starter_app_mods.display_order IS NULL THEN 1 ELSE 0 END')
            ->orderBy('starter_app_mods.display_order');
        $codes = array_keys(config("apps.{$app->subdomain}.mods", []));
        if ($codes !== []) {
            $cases = [];
            foreach (array_keys($codes) as $index) {
                $cases[] = "WHEN ? THEN {$index}";
            }
            $query->orderByRaw('CASE starter_app_mods.code '.implode(' ', $cases).' ELSE '.count($codes).' END', $codes);
        }

        return $query->orderBy('starter_app_mods.id');
    }

    public function settingsQuery(): Builder
    {
        return AppMod::query()
            ->join('starter_apps', 'starter_apps.id', '=', 'starter_app_mods.app_id')
            ->select('starter_app_mods.*', 'starter_apps.name as app_name');
    }

    public function orderSettingsQuery(Builder $query, ?int $appId): Builder
    {
        $app = $appId ? App::query()->find($appId) : null;
        if ($app) {
            return $this->inAppOrder($query, $app);
        }

        return $query->orderByRaw('CASE WHEN starter_app_mods.display_order IS NULL THEN 1 ELSE 0 END')
            ->orderByRaw('CASE WHEN starter_app_mods.display_order IS NOT NULL THEN starter_apps.name END')
            ->orderBy('starter_app_mods.display_order')->orderBy('starter_app_mods.name')->orderBy('starter_app_mods.id');
    }

    public function moveInApp(int $appId, int $id, ?int $anchor, bool $after): array
    {
        $app = App::query()->lockForUpdate()->findOrFail($appId);
        $modules = $this->inAppOrder(AppMod::query()->whereBelongsTo($app), $app)->lockForUpdate()->get();
        $before = $modules->modelKeys();
        $from = array_search($id, $before, true);
        if ($from === false || ($anchor !== null && ! in_array($anchor, $before, true))) {
            throw ValidationException::withMessages(['moduleOrder' => 'Modul sudah berubah. Muat ulang daftar modul.']);
        }

        $order = $before;
        if ($anchor !== $id) {
            array_splice($order, $from, 1);
            $to = $anchor === null
                ? max(0, min(count($order), $from + ($after ? 1 : -1)))
                : array_search($anchor, $order, true) + ($after ? 1 : 0);
            array_splice($order, $to, 0, [$id]);
        }
        if ($order !== $before) {
            $byId = $modules->keyBy('id');
            foreach ($order as $index => $moduleId) {
                $module = $byId->get($moduleId);
                if ($module->display_order !== $index + 1) {
                    $module->display_order = $index + 1;
                    $module->save();
                }
            }
        }

        return ['before' => $before, 'after' => $order];
    }

    public function findForSettings(int $id, bool $lock = false): AppMod
    {
        $query = AppMod::query()->with('app');
        if ($lock) {
            $query->lockForUpdate();
        }

        return $query->findOrFail($id);
    }

    public function updateLabels(AppMod $module, string $name, ?string $description): void
    {
        $defaults = config("apps.{$module->app->subdomain}.mods.{$module->code}");
        if ($name !== $module->name) {
            $module->name = $name;
            $module->custom_name = $name !== ($defaults['name'] ?? null);
        }
        if ($description !== $module->desc) {
            $module->desc = $description;
            $module->custom_desc = $description !== ($defaults['desc'] ?? null);
        }
        $module->save();
    }
}
