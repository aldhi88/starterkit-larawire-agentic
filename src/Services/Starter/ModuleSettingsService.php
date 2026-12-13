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

    public function save(int $id, string $name, ?string $description): void
    {
        $this->logins->settingsManager();
        $this->audit->withinAction('module.update', 'Mengubah informasi modul', function () use ($id, $name, $description): void {
            $module = $this->modules->findForSettings($id, lock: true);
            $before = $module->only(['name', 'desc']);
            $this->modules->updateLabels($module, $name, $description);
            $this->audit->recordManual(
                'updated',
                AppMod::class,
                $id,
                $before,
                $module->only(['name', 'desc']),
                tableName: $module->getTable(),
                auditableLabel: $module->name,
            );
        });
    }
}
