<?php

namespace Aldhi88\StarterKit\Services\Starter;

use Aldhi88\StarterKit\Contracts\Starter\AppModSettingsInterface;
use Aldhi88\StarterKit\Models\Starter\AppMod;
use Illuminate\Database\Eloquent\Builder;

class ModuleSettingsService
{
    public function __construct(
        private readonly AppModSettingsInterface $modules,
        private readonly AuthenticatedLoginService $logins,
        private readonly AuditLogService $audit,
    ) {}

    /** @return Builder<AppMod> */
    public function tableQuery(): Builder
    {
        $this->logins->settingsManager();

        return $this->modules->settingsQuery();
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
