<?php

namespace Aldhi88\StarterKit\Repositories\Starter;

use Aldhi88\StarterKit\Contracts\Starter\MenuLayoutInterface;
use Aldhi88\StarterKit\Models\Starter\App;
use Aldhi88\StarterKit\Models\Starter\ClientRole;
use Illuminate\Database\QueryException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class MenuLayoutRepository implements MenuLayoutInterface
{
    public function application(int $appId, bool $lock): App
    {
        return App::query()->when($lock, fn ($query) => $query->lockForUpdate())->findOrFail($appId);
    }

    public function roles(int $appId, ClientRole $actor): Collection
    {
        return ClientRole::query()
            ->where(function ($query) use ($appId): void {
                $query->where('is_system', true)->orWhere('code', 'superuser')
                    ->orWhereHas('mods', fn ($mods) => $mods->where('app_id', $appId));
            })
            ->orderBy('name')->get()
            ->filter(fn (ClientRole $role) => $role->canBeManagedBy($actor));
    }

    public function overrides(int $appId, int $roleId): array
    {
        try {
            $rows = DB::table('starter_menu_layouts')->where('app_id', $appId)
                ->whereIn('scope', ['all', 'role-'.$roleId])->pluck('overrides', 'scope');
        } catch (QueryException $error) {
            // Existing installations may serve navigation while the new migration is pending.
            if (! Schema::hasTable('starter_menu_layouts')) {
                return [];
            }
            throw $error;
        }

        return $rows->map(fn ($json) => json_decode($json, true, flags: JSON_THROW_ON_ERROR))->all();
    }

    public function store(int $appId, int $roleId, array $changes): void
    {
        $key = ['app_id' => $appId, 'scope' => $roleId ? 'role-'.$roleId : 'all'];
        $table = DB::table('starter_menu_layouts');
        if ($changes === []) {
            $table->where($key)->delete();

            return;
        }
        $table->upsert([$key + [
            'client_role_id' => $roleId ?: null,
            'overrides' => json_encode($changes, JSON_THROW_ON_ERROR),
            'created_at' => now(),
            'updated_at' => now(),
        ]], ['app_id', 'scope'], ['overrides', 'updated_at']);
    }
}
