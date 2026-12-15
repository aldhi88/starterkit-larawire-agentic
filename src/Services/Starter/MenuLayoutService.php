<?php

namespace Aldhi88\StarterKit\Services\Starter;

use Aldhi88\StarterKit\Contracts\Starter\AppModInterface;
use Aldhi88\StarterKit\Contracts\Starter\ClientRoleInterface;
use Aldhi88\StarterKit\Contracts\Starter\MenuLayoutInterface;
use Aldhi88\StarterKit\Models\Starter\App;
use Aldhi88\StarterKit\Models\Starter\AppMod;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class MenuLayoutService
{
    public function __construct(
        private readonly MenuLayoutInterface $layouts,
        private readonly AppModInterface $modules,
        private readonly ClientRoleInterface $roles,
        private readonly AuthenticatedLoginService $logins,
        private readonly AuditLogService $audit,
    ) {}

    public function editor(int $appId, int $roleId, bool $lock = false): array
    {
        $actor = $this->logins->settingsManager();
        $app = $this->layouts->application($appId, $lock);
        $role = $roleId ? $this->layouts->roles($appId, $actor->role)->firstWhere('id', $roleId) : null;
        abort_if($roleId && ! $role, 403);
        $limited = $role && ! $role->hasFullAccess();
        $ids = $limited ? $this->roles->modIds($role)->all() : [];
        abort_if($limited && ! $ids, 403);
        $mods = $this->modules->forApp($app, [
            'menus' => fn ($query) => $query->whereNull('parent_id')->with(['route', 'childrenRecursive.route'])->orderBy('order'),
        ], $ids);
        $layers = $this->layouts->overrides($appId, $roleId);
        $base = $this->defaults($app, $mods);
        if ($roleId) {
            $base = $this->apply($base, $layers['all'] ?? []);
        }
        $changes = $layers[$roleId ? 'role-'.$roleId : 'all'] ?? [];

        return [
            'base' => $base,
            'layout' => $this->apply($base, $changes),
            'changes' => $changes,
            'revision' => hash('sha256', json_encode([$appId, $roleId, $base, $changes], JSON_THROW_ON_ERROR)),
        ];
    }

    public function save(int $appId, int $roleId, string $revision, ?array $draft): void
    {
        $this->audit->withinAction('menu.layout', 'Mengatur navigasi aplikasi', function () use ($appId, $roleId, $revision, $draft): void {
            $current = $this->editor($appId, $roleId, true);
            if (! hash_equals($current['revision'], $revision)) {
                throw ValidationException::withMessages(['layout' => 'Susunan sudah berubah. Muat ulang untuk melihat versi terbaru.']);
            }
            $changes = $draft === null ? [] : $this->changes($current['base'], $draft);
            $this->layouts->store($appId, $roleId, $changes);
            $this->audit->recordManual('updated', App::class, $appId,
                ['navigation' => $current['changes']], ['navigation' => $changes],
                tableName: 'starter_apps', metadata: ['role_id' => $roleId ?: null]);
        }, attempts: 3);
    }

    /** Only work with the modules already authorized for the current login. */
    public function navigation(App $app, int $roleId, Collection $mods): array
    {
        $layers = $this->layouts->overrides($app->id, $roleId);
        $layout = $this->defaults($app, $mods);
        foreach (['all', 'role-'.$roleId] as $scope) {
            $layout = $this->apply($layout, $layers[$scope] ?? []);
        }

        return $layout;
    }

    private function defaults(App $app, Collection $mods): array
    {
        $config = config('apps.'.$app->subdomain, []);
        $groups = [];
        foreach ($config['menu_groups'] ?? [] as $key => $name) {
            $groups['config-'.$key] = $name;
        }
        $layout = ['groups' => $groups, 'items' => [], 'order' => []];
        foreach ($mods as $mod) {
            $this->addMenus($layout, $mod, $mod->menus, $config['mods'][$mod->code]['menus'] ?? []);
        }
        if (isset($layout['order']['main']) || ! $groups) {
            $layout['groups'] = ['main' => 'Menu Utama'] + $groups;
        }

        return $layout;
    }

    private function addMenus(array &$layout, AppMod $mod, Collection $menus, array $definitions, ?string $parent = null): void
    {
        $byLabel = collect($definitions)->keyBy('label');
        $counts = $menus->countBy(fn ($menu) => $menu->route->name ?? 'branch');
        foreach ($menus as $menu) {
            $definition = $byLabel->get($menu->label, []);
            $route = $menu->route?->name;
            // Legacy menus have no code. A unique route or standalone branch survives label changes.
            $source = $route ?? 'branch';
            if ($counts[$source] > 1) {
                $source .= '|'.$menu->label;
            }
            $identity = isset($definition['code']) ? 'code:'.$definition['code'] : $parent.'|'.$source;
            $key = 'm'.substr(hash('sha256', $mod->code.'|'.$identity), 0, 24);
            $group = 'config-'.($definition['group'] ?? '');
            $group = isset($layout['groups'][$group]) ? $group : 'main';
            $layout['items'][$key] = [
                'id' => $menu->id, 'module' => $mod->name, 'route' => $route,
                'parent' => $parent, 'group' => $parent ? null : $group,
                'label' => $menu->label, 'icon' => $menu->icon, 'visible' => (bool) $menu->is_visible,
            ];
            $layout['order'][$parent ?? $group][] = $key;
            $this->addMenus($layout, $mod, $menu->childrenRecursive, $definition['children'] ?? [], $key);
        }
    }

    private function apply(array $layout, array $changes): array
    {
        if (! $changes) {
            return $layout;
        }
        $groups = array_replace($layout['groups'], $changes['groups'] ?? []);
        $groups = array_diff_key($groups, array_flip($changes['removed'] ?? []));
        $layout['groups'] = $this->ordered($groups, $changes['sequence'] ?? []) ?: ['main' => 'Menu Utama'];
        $order = [];
        foreach ($layout['order'] as $keys) {
            foreach ($keys as $key) {
                $item = $layout['items'][$key];
                $patch = $changes['items'][$key] ?? [];
                $item = array_replace($item, array_intersect_key($patch, array_flip(['label', 'icon', 'visible'])));
                if (! $item['parent']) {
                    $group = $patch['group'] ?? $item['group'];
                    if (isset($layout['groups'][$group])) {
                        $item['group'] = $group;
                    } elseif (! isset($layout['groups'][$item['group']])) {
                        $item['group'] = array_key_first($layout['groups']);
                    }
                }
                $layout['items'][$key] = $item;
                $order[$item['parent'] ?? $item['group']][$key] = true;
            }
        }
        foreach ($order as $container => $members) {
            $order[$container] = array_keys($this->ordered($members, $changes['order'][$container] ?? []));
        }
        $layout['order'] = $order;

        return $layout;
    }

    private function ordered(array $values, array $keys): array
    {
        $existing = array_intersect_key(array_flip($keys), $values);

        return array_replace($existing, $values);
    }

    /** Store just the changes so future configuration and shared defaults can still flow through. */
    private function changes(array $base, array $draft): array
    {
        $changes = [
            'groups' => array_diff_assoc($draft['groups'], $base['groups']),
            'removed' => array_keys(array_diff_key($base['groups'], $draft['groups'])),
        ];
        if (array_keys($draft['groups']) !== array_keys($base['groups'])) {
            $changes['sequence'] = array_keys($draft['groups']);
        }
        foreach ($draft['items'] as $key => $item) {
            foreach (['label', 'icon', 'visible', 'group'] as $field) {
                if ($item[$field] !== $base['items'][$key][$field]) {
                    $changes['items'][$key][$field] = $item[$field];
                }
            }
        }
        foreach ($draft['order'] as $container => $keys) {
            if ($keys && $keys !== ($base['order'][$container] ?? [])) {
                $changes['order'][$container] = $keys;
            }
        }

        return array_filter($changes);
    }
}
