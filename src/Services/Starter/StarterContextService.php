<?php

namespace Aldhi88\StarterKit\Services\Starter;

use Aldhi88\StarterKit\Contracts\Starter\AppInterface;
use Aldhi88\StarterKit\Contracts\Starter\AppModInterface;
use Aldhi88\StarterKit\Contracts\Starter\ClientInterface;
use Aldhi88\StarterKit\Contracts\Starter\ClientLoginInterface;
use Aldhi88\StarterKit\Contracts\Starter\ClientRoleInterface;
use Aldhi88\StarterKit\Models\Starter\App;
use Aldhi88\StarterKit\Models\Starter\AppMenu;
use Aldhi88\StarterKit\Models\Starter\AppMod;
use Aldhi88\StarterKit\Models\Starter\Client;
use Aldhi88\StarterKit\Models\Starter\ClientLogin;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;

class StarterContextService
{
    public function __construct(
        private readonly AppInterface $apps,
        private readonly AppModInterface $appMods,
        private readonly ClientRoleInterface $clientRoles,
        private readonly ClientInterface $clients,
        private readonly ClientLoginInterface $clientLogins,
        private readonly StarterConfigService $configs,
        private readonly ?MenuLayoutService $navigation = null,
    ) {}

    /**
     * @return array<string, mixed>
     */
    public function data(): array
    {
        $attribute = 'starter.context.data';

        if (request()->attributes->has($attribute)) {
            return request()->attributes->get($attribute);
        }

        $data = $this->build();
        request()->attributes->set($attribute, $data);

        return $data;
    }

    /**
     * @return array{clientName: ?string, clientLogoUrl: ?string, clientFaviconUrl: ?string}
     */
    public function brandData(): array
    {
        $attribute = 'starter.context.brand';

        if (request()->attributes->has($attribute)) {
            return request()->attributes->get($attribute);
        }

        $client = $this->clients->current();
        $data = [
            'clientName' => $client->name,
            'clientLogoUrl' => $this->clientLogoUrl($client),
            'clientFaviconUrl' => $this->clientFaviconUrl($client),
        ];

        request()->attributes->set($attribute, $data);

        return $data;
    }

    /**
     * @return array<string, mixed>
     */
    private function build(): array
    {
        $login = auth()->user();
        $login = $login instanceof ClientLogin ? $login : null;

        $login = $login ? $this->clientLogins->loadRole($login) : null;
        $brand = $this->brandData();
        $modIds = $this->authorizedModIds($login);

        $accessibleApps = $this->accessibleApps($login, $modIds);
        $currentApp = $this->resolveCurrentApp($accessibleApps);
        $currentAppKey = $currentApp instanceof App ? $currentApp->subdomain : 'landing';
        $sidebarMods = $this->sidebarMods($login, $currentApp, $modIds);
        $layout = $currentApp && $login && $sidebarMods->isNotEmpty()
            ? $this->navigation?->navigation($currentApp, $login->client_role_id, $sidebarMods)
            : null;
        $sidebarPayload = $this->sidebarPayload($sidebarMods, $layout);
        $groups = $this->navigationGroups($sidebarPayload, $layout);

        $lockScreenEnabled = $this->configs->boolean('security.lock_screen_enabled');
        $lockScreenTimeoutSeconds = max(
            60,
            min(86400, $this->configs->integer('security.lock_screen_timeout_minutes') * 60),
        );

        return [
            'login' => $login,
            'loginName' => $login?->name,
            'loginEmail' => $login?->email,
            'loginAvatarUrl' => $this->avatarUrl($login),
            'loginRoleName' => $login?->role?->name,
            'clientName' => $brand['clientName'],
            'clientLogoUrl' => $brand['clientLogoUrl'],
            'clientFaviconUrl' => $brand['clientFaviconUrl'],
            'currentApp' => $currentApp,
            'currentAppKey' => $currentAppKey,
            'currentAppName' => $currentApp?->name,
            'currentAppIcon' => $this->normalizeIcon($currentApp?->icon, 'apps'),
            'currentDashboardUrl' => $this->dashboardUrl($currentAppKey),
            'currentProfileUrl' => $this->profileUrl(),
            'appOptions' => $this->appOptions($accessibleApps, $currentApp),
            'sidebarMods' => $sidebarPayload,
            'navigationGroups' => $layout === null ? $sidebarPayload : $groups,
            'horizontalGroups' => $layout === null ? $sidebarPayload : $this->horizontalGroups($groups),
            'accessibleAppCount' => $accessibleApps->count(),
            'sidebarModCount' => $sidebarPayload->count(),
            'lockScreenEnabled' => $lockScreenEnabled,
            'lockScreenTimeoutSeconds' => $lockScreenTimeoutSeconds,
            'lockScreenUrl' => route('starter.lock-screen'),
            'sessionActivityUrl' => route('starter.session.activity', absolute: false),
            'sessionActivityScope' => $login
                ? hash_hmac('sha256', request()->session()->getId(), (string) config('app.key'))
                : null,
        ];
    }

    private function requestedAppKey(): ?string
    {
        $routeName = request()->route()?->getName();

        if ($routeName && str_contains($routeName, '.') && ! str_starts_with($routeName, 'default-livewire.')) {
            $routeAppKey = explode('.', $routeName)[0];

            if ($routeAppKey !== 'starter') {
                return $routeAppKey;
            }
        }

        $host = request()->getHost();
        $domain = config('app.domain');

        if ($domain && $host !== $domain && str_ends_with($host, '.'.$domain)) {
            return str($host)->before('.'.$domain)->toString();
        }

        return null;
    }

    /**
     * Keep the sidebar attached to an authorized app on global starter pages.
     *
     * @param  EloquentCollection<int, App>  $accessibleApps
     */
    private function resolveCurrentApp(EloquentCollection $accessibleApps): ?App
    {
        $requestedAppKey = $this->requestedAppKey();
        $requestedApp = $requestedAppKey
            ? $accessibleApps->firstWhere('subdomain', $requestedAppKey)
            : null;

        if ($requestedApp instanceof App) {
            $this->rememberCurrentApp($requestedApp);

            return $requestedApp;
        }

        $rememberedAppKey = request()->hasSession()
            ? request()->session()->get('starter.current_app_key')
            : null;
        $rememberedApp = filled($rememberedAppKey)
            ? $accessibleApps->firstWhere('subdomain', $rememberedAppKey)
            : null;

        if ($rememberedApp instanceof App) {
            return $rememberedApp;
        }

        $fallbackApp = $accessibleApps->first();

        if ($fallbackApp instanceof App) {
            $this->rememberCurrentApp($fallbackApp);
        }

        return $fallbackApp;
    }

    private function rememberCurrentApp(App $app): void
    {
        if (request()->hasSession()) {
            request()->session()->put('starter.current_app_key', $app->subdomain);
        }
    }

    /**
     * @return EloquentCollection<int, App>
     */
    private function accessibleApps(?ClientLogin $login, ?Collection $modIds): EloquentCollection
    {
        if (! $login) {
            return new EloquentCollection;
        }

        if ($login->role->hasFullAccess()) {
            return $this->apps->allOrderedByName();
        }

        if (! $modIds || $modIds->isEmpty()) {
            return new EloquentCollection;
        }

        return $this->apps->whereHasModIds($modIds->all());
    }

    /**
     * @return EloquentCollection<int, AppMod>
     */
    private function sidebarMods(?ClientLogin $login, ?App $currentApp, ?Collection $modIds): EloquentCollection
    {
        if (! $login || ! $currentApp) {
            return new EloquentCollection;
        }

        $with = [
            'menus' => function ($query): void {
                $query
                    ->whereNull('parent_id')
                    ->with(['route', 'childrenRecursive.route'])
                    ->orderBy('order');
            },
        ];

        if ($login->role->hasFullAccess()) {
            return $this->appMods->forApp($currentApp, $with);
        }

        return ! $modIds || $modIds->isEmpty()
            ? new EloquentCollection
            : $this->appMods->forApp($currentApp, $with, $modIds->all());
    }

    /**
     * Null means the authenticated role has full access.
     *
     * @return Collection<int, int>|null
     */
    private function authorizedModIds(?ClientLogin $login): ?Collection
    {
        if (! $login) {
            return null;
        }

        if ($login->role->hasFullAccess()) {
            return null;
        }

        return $this->clientRoles->modIds($login->role);
    }

    /**
     * @param  EloquentCollection<int, App>  $apps
     * @return Collection<int, array{name: string, subdomain: string, icon: string, url: string, active: bool}>
     */
    private function appOptions(EloquentCollection $apps, ?App $currentApp): Collection
    {
        return $apps
            ->map(fn (App $app): array => [
                'name' => $app->name,
                'subdomain' => $app->subdomain,
                'icon' => $this->normalizeIcon($app->icon, 'apps'),
                'url' => $this->appUrl($app),
                'active' => $currentApp?->is($app) ?? false,
            ])
            ->values();
    }

    /**
     * @param  EloquentCollection<int, AppMod>  $mods
     * @return Collection<int, array{name: string, menus: Collection<int, array<string, mixed>>, menuLabels: string}>
     */
    private function sidebarPayload(EloquentCollection $mods, ?array $layout = null): Collection
    {
        $menuRoute = request()->route()?->getAction('starter_menu_route');
        $menuContextUrl = rtrim(is_string($menuRoute) && Route::has($menuRoute) ? route($menuRoute) : url()->current(), '/');

        $items = collect($layout['items'] ?? [])->keyBy('id');
        $positions = [];
        foreach ($layout['order'] ?? [] as $keys) {
            foreach ($keys as $index => $key) {
                $positions[$layout['items'][$key]['id']] = $index;
            }
        }

        return $mods
            ->map(function (AppMod $mod) use ($menuContextUrl, $items, $positions): array {
                $menus = $mod->menus
                    ->map(fn (AppMenu $menu): ?array => $this->menuPayload($menu, $menuContextUrl, $items, $positions))
                    ->filter(fn (?array $menu): bool => $menu !== null)
                    ->values();

                return [
                    'name' => $mod->name,
                    'menus' => $menus,
                    'menuLabels' => $menus->pluck('label')->implode(', '),
                ];
            })
            ->filter(fn (array $mod): bool => $mod['menus']->isNotEmpty())
            ->values();
    }

    private function horizontalGroups(Collection $groups): Collection
    {
        if ($groups->isEmpty() || ($groups->count() === 1 && $groups->first()['label'] === 'Menu Utama')) {
            return $groups;
        }

        return $groups->map(fn (array $group) => ['menus' => [[
            'label' => $group['label'],
            'icon' => 'folder',
            'url' => '#',
            'active' => false,
            'hasChildren' => true,
            'children' => $group['menus'],
            'expanded' => $group['menus']->contains(fn ($menu) => $menu['active'] || $menu['expanded']),
        ]]]);
    }

    private function navigationGroups(Collection $payload, ?array $layout): Collection
    {
        $menus = $payload->flatMap(fn ($mod) => $mod['menus'])->keyBy('id');
        $groups = collect();
        foreach ($layout['groups'] ?? [] as $key => $label) {
            $entries = collect($layout['order'][$key] ?? [])
                ->map(fn ($item) => $menus->get($layout['items'][$item]['id']))->filter()->values();
            if ($entries->isNotEmpty()) {
                $groups->push(['label' => $label, 'menus' => $entries]);
            }
        }

        return $groups;
    }

    /** @return array<string, mixed>|null */
    private function menuPayload(AppMenu $menu, string $menuContextUrl, Collection $items, array $positions): ?array
    {
        $item = $items->get($menu->id);
        if (! ($item['visible'] ?? $menu->is_visible)) {
            return null;
        }

        $children = $menu->childrenRecursive;
        $childPayload = $children
            ->sortBy(fn (AppMenu $child) => $positions[$child->id] ?? 0)
            ->map(fn (AppMenu $child): ?array => $this->menuPayload($child, $menuContextUrl, $items, $positions))
            ->filter(fn (?array $child): bool => $child !== null)
            ->values();

        if ($menu->app_route_id === null && $childPayload->isEmpty()) {
            return null;
        }

        $url = $this->menuUrl($menu);
        $isActive = $url !== '#' && rtrim($url, '/') === $menuContextUrl;
        $isExpanded = $isActive || $childPayload->contains(fn (array $child): bool => $child['active'] || $child['expanded']);

        return [
            'id' => $menu->id,
            'label' => $item['label'] ?? $menu->label,
            'icon' => $this->normalizeIcon($item['icon'] ?? $menu->icon, 'circle'),
            'url' => $url,
            'children' => $childPayload,
            'hasChildren' => $childPayload->isNotEmpty(),
            'active' => $isActive,
            'expanded' => $isExpanded,
        ];
    }

    private function normalizeIcon(?string $icon, string $fallback): string
    {
        return match ($icon) {
            'ri-global-line' => 'world',
            'ri-apps-line', 'ri-apps-2-line' => 'apps',
            'ri-dashboard-line' => 'layout-dashboard',
            'ri-folder-line' => 'folder',
            'ri-user-settings-line', 'user-management' => 'users-group',
            null, '' => $fallback,
            default => str($icon)
                ->replaceStart('ri-', '')
                ->replaceEnd('-line', '')
                ->toString(),
        };
    }

    public function avatarUrl(?ClientLogin $login): string
    {
        $photo = trim((string) $login?->profile_photo);
        $ownedPrefix = $login ? "storage/starter/profile-photos/{$login->id}/" : null;

        if ($photo === 'assets/starter/images/avatar.png') {
            return asset($photo);
        }

        if ($photo === '' || ! $ownedPrefix || ! str_starts_with($photo, $ownedPrefix)) {
            return asset('assets/starter/images/avatar.png');
        }

        return asset(ltrim($photo, '/'));
    }

    private function clientFaviconUrl(Client $client): ?string
    {
        $favicon = trim((string) $client->favicon);

        return str_starts_with($favicon, "storage/starter/client-favicons/{$client->id}/")
            && ! str_contains($favicon, '..')
            ? asset($favicon) : null;
    }

    private function clientLogoUrl(?Client $client): ?string
    {
        $logo = trim((string) $client?->logo);
        $ownedPrefix = $client ? "storage/starter/client-photos/{$client->id}/" : null;

        if ($logo === '' || str_contains($logo, '..') || ! $ownedPrefix || ! str_starts_with($logo, $ownedPrefix)) {
            return null;
        }

        return asset(ltrim($logo, '/'));
    }

    private function dashboardUrl(string $appKey): string
    {
        $routeName = $appKey.'.anchor';

        return Route::has($routeName) ? route($routeName) : url('/');
    }

    private function profileUrl(): string
    {
        return $this->routeUrl('starter.profile.edit', url('/profile/edit'));
    }

    private function appUrl(App $app): string
    {
        $routeName = $app->subdomain.'.anchor';

        if (Route::has($routeName)) {
            return route($routeName);
        }

        $host = $app->subdomain.'.'.config('app.domain');

        return request()->getScheme().'://'.$host;
    }

    private function menuUrl(AppMenu $menu): string
    {
        $routeName = $menu->route?->name;

        return $routeName ? $this->routeUrl($routeName) : '#';
    }

    private function routeUrl(string $routeName, string $fallback = '#'): string
    {
        return Route::has($routeName) ? route($routeName) : $fallback;
    }
}
