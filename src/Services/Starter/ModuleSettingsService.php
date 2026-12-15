<?php

namespace Aldhi88\StarterKit\Services\Starter;

use Aldhi88\StarterKit\Contracts\Starter\AppModSettingsInterface;
use Aldhi88\StarterKit\Contracts\Starter\ModuleOrderInterface;
use Aldhi88\StarterKit\Models\Starter\App;
use Aldhi88\StarterKit\Models\Starter\AppMod;
use Illuminate\Database\Eloquent\Builder;

class ModuleSettingsService
{
    public function __construct(
        private readonly AppModSettingsInterface $modules,
        private readonly ModuleOrderInterface $order,
        private readonly AuthenticatedLoginService $logins,
        private readonly AuditLogService $audit,
    ) {}

    /** @return Builder<AppMod> */
    public function tableQuery(?int $orderedAppId = null, bool $defaultOrder = false): Builder
    {
        $this->logins->settingsManager();

        $query = $this->modules->settingsQuery();

        return $defaultOrder ? $this->order->orderSettingsQuery($query, $orderedAppId) : $query;
    }

    public function move(int $appId, int $id, ?int $anchor, bool $after): void
    {
        $this->logins->settingsManager();
        $this->audit->withinAction('module.reorder', 'Mengatur urutan modul', function () use ($appId, $id, $anchor, $after): void {
            $order = $this->order->moveInApp($appId, $id, $anchor, $after);
            if ($order['before'] !== $order['after']) {
                $this->audit->recordManual('updated', App::class, $appId,
                    ['module_order' => $order['before']], ['module_order' => $order['after']], tableName: 'starter_apps');
            }
        }, attempts: 3);
    }

    public function find(int $id): AppMod
    {
        $this->logins->settingsManager();

        return $this->modules->findForSettings($id);
    }

    public function defaults(AppMod $module): array
    {
        $config = config("apps.{$module->app->subdomain}.mods.{$module->code}");

        return ['name' => $config['name'] ?? $module->name, 'desc' => $config['desc'] ?? null];
    }

    public function save(int $id, string $name, ?string $description, ?bool $customName = null, ?bool $customDescription = null): void
    {
        $this->logins->settingsManager();
        $this->audit->withinAction('module.update', 'Mengubah informasi modul', function () use ($id, $name, $description, $customName, $customDescription): void {
            $module = $this->modules->findForSettings($id, lock: true);
            $before = $module->only(['name', 'desc', 'custom_name', 'custom_desc']);
            // Explicit switches can pin a value equal to today's default. Older callers infer flags from changes.
            $defaults = $this->defaults($module);
            if ($customName !== null) {
                $module->custom_name = $customName;
                $module->name = $customName ? $name : $defaults['name'];
            }
            if ($customDescription !== null) {
                $module->custom_desc = $customDescription;
                $module->desc = $customDescription ? $description : $defaults['desc'];
            }
            $this->modules->updateLabels($module,
                $customName === null ? $name : $module->name,
                $customDescription === null ? $description : $module->desc,
            );
            $this->audit->recordManual(
                'updated',
                AppMod::class,
                $id,
                $before,
                $module->only(['name', 'desc', 'custom_name', 'custom_desc']),
                tableName: $module->getTable(),
                auditableLabel: $module->name,
            );
        });
    }
}
