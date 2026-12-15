<?php

namespace Aldhi88\StarterKit\Livewire\Starter\Settings;

use Aldhi88\StarterKit\Contracts\Starter\AppInterface;
use Aldhi88\StarterKit\Contracts\Starter\MenuLayoutInterface;
use Aldhi88\StarterKit\Services\Starter\AuthenticatedLoginService;
use Aldhi88\StarterKit\Services\Starter\MenuLayoutService;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;

class MenuManager extends Component
{
    private const ICONS = [
        'layout-dashboard' => 'Dashboard', 'apps' => 'Aplikasi', 'folder' => 'Folder',
        'file-text' => 'Dokumen', 'clipboard-text' => 'Daftar', 'table' => 'Tabel',
        'users' => 'Pengguna', 'building' => 'Perusahaan', 'settings' => 'Pengaturan',
        'shield-check' => 'Keamanan', 'world' => 'Web', 'photo' => 'Media',
        'bell' => 'Notifikasi', 'history' => 'Riwayat', 'messages' => 'Pesan',
    ];

    #[Locked]
    public int $appId = 0;

    #[Locked]
    public int $roleId = 0;

    #[Locked]
    public string $revision = '';

    #[Locked]
    public array $draft = [];

    #[Locked]
    public bool $custom = false;

    #[Locked]
    public bool $dirty = false;

    #[Locked]
    public ?string $editing = null;

    public string $label = '';

    public string $icon = '';

    public string $group = '';

    private MenuLayoutService $service;

    public function boot(MenuLayoutService $service, AuthenticatedLoginService $logins): void
    {
        $logins->settingsManager();
        $this->service = $service;
    }

    public function mount(AppInterface $apps, MenuLayoutInterface $layouts, AuthenticatedLoginService $logins): void
    {
        $available = $apps->allOrderedByName();
        $app = $available->firstWhere('id', request()->integer('menuApp'))
            ?? $available->firstWhere('subdomain', session('starter.current_app_key')) ?? $available->first();
        if ($app) {
            $roleId = request()->integer('menuRole');
            if ($roleId && ! $layouts->roles($app->id, $logins->settingsManager()->role)->contains('id', $roleId)) {
                $roleId = 0;
            }
            $this->selectScope($app->id, $roleId);
        }
    }

    public function selectScope(int $appId, int $roleId = 0): void
    {
        $state = $this->service->editor($appId, $roleId);
        $this->appId = $appId;
        $this->roleId = $roleId;
        $this->revision = $state['revision'];
        $this->draft = $state['layout'];
        $this->custom = (bool) $state['changes'];
        $this->dirty = false;
        $this->closeEditor();
    }

    #[On('starter-module-labels-updated')]
    public function refreshModules(): void
    {
        if (! $this->dirty && $this->appId) {
            $this->selectScope($this->appId, $this->roleId);
        }
    }

    public function edit(string $key): void
    {
        $this->closeEditor();
        $item = $this->draft['items'][$key] ?? null;
        abort_unless($key === 'new' || $item || isset($this->draft['groups'][$key]), 422);
        $this->editing = $key;
        $this->label = $item['label'] ?? $this->draft['groups'][$key] ?? '';
        $this->group = $item['group'] ?? '';
        $this->icon = $item['icon'] ?? '';
    }

    public function closeEditor(): void
    {
        $this->reset('editing', 'label', 'group', 'icon');
        $this->resetValidation();
    }

    public function applyEdit(): void
    {
        $key = $this->editing;
        abort_unless($key !== null, 422);
        $item = $this->draft['items'][$key] ?? null;
        $this->label = trim($this->label);
        $this->validate(['label' => ['required', 'string', 'max:255']], [], ['label' => 'nama']);
        if ($item) {
            if (! $item['parent']) {
                $this->validate([
                    'group' => ['required', Rule::in(array_keys($this->draft['groups']))],
                    'icon' => [Rule::in([...array_keys(self::ICONS), $item['icon'] ?? ''])],
                ]);
                if ($this->group !== $item['group']) {
                    $this->move($key, $this->group, count($this->draft['order'][$this->group] ?? []));
                }
                $this->draft['items'][$key]['icon'] = $this->icon ?: null;
            }
            $this->draft['items'][$key]['label'] = $this->label;
        } else {
            foreach ($this->draft['groups'] as $id => $name) {
                if ($id !== $key && Str::lower($name) === Str::lower($this->label)) {
                    throw ValidationException::withMessages(['label' => 'Nama grup ini sudah digunakan.']);
                }
            }
            $id = $key === 'new' ? 'g'.Str::lower((string) Str::ulid()) : $key;
            $this->draft['groups'][$id] = $this->label;
        }
        $this->dirty = true;
        $this->closeEditor();
    }

    public function removeGroup(string $key): void
    {
        $groups = $this->draft['groups'];
        abort_unless(isset($groups[$key]) && count($groups) > 1, 422);
        unset($groups[$key]);
        $target = array_key_first($groups);
        foreach ($this->draft['order'][$key] ?? [] as $item) {
            $this->draft['items'][$item]['group'] = $target;
            $this->draft['order'][$target][] = $item;
        }
        unset($this->draft['order'][$key]);
        $this->draft['groups'] = $groups;
        $this->dirty = true;
    }

    public function toggle(string $key): void
    {
        abort_unless(isset($this->draft['items'][$key]), 422);
        $this->draft['items'][$key]['visible'] = ! $this->draft['items'][$key]['visible'];
        $this->dirty = true;
    }

    public function move(string $key, string $target, int $position): void
    {
        $groups = $this->draft['groups'];
        if ($target === 'groups') {
            abort_unless(isset($groups[$key]), 422);
            $keys = array_keys($groups);
        } else {
            $item = $this->draft['items'][$key] ?? null;
            abort_unless($item && ($item['parent'] ? $item['parent'] === $target : isset($groups[$target])), 422);
            $from = $item['parent'] ?? $item['group'];
            if ($from !== $target) {
                $this->draft['order'][$from] = array_values(array_diff($this->draft['order'][$from], [$key]));
            }
            $keys = $this->draft['order'][$target] ?? [];
            if (! $item['parent']) {
                $this->draft['items'][$key]['group'] = $target;
            }
        }
        $keys = array_values(array_diff($keys, [$key]));
        array_splice($keys, max(0, $position), 0, [$key]);
        if ($target === 'groups') {
            $this->draft['groups'] = array_replace(array_flip($keys), $groups);
        } else {
            $this->draft['order'][$target] = $keys;
        }
        $this->dirty = true;
    }

    public function save(): void
    {
        $this->service->save($this->appId, $this->roleId, $this->revision, $this->draft);
        $this->refreshNavigation('Susunan menu disimpan.');
    }

    public function resetLayout(): void
    {
        $this->service->save($this->appId, $this->roleId, $this->revision, null);
        $this->refreshNavigation('Susunan menu dikembalikan ke bawaan.');
    }

    private function refreshNavigation(string $message): void
    {
        session()->flash('starter-toast', ['type' => 'success', 'message' => $message]);
        $url = route('starter.settings', [
            'section' => 'modules', 'menuApp' => $this->appId, 'menuRole' => $this->roleId ?: null,
        ]);
        $this->dispatch('menu-layout-saved', url: $url.'#menu-list');
    }

    public function render(AppInterface $apps, MenuLayoutInterface $layouts, AuthenticatedLoginService $logins)
    {
        return view('starter-shared::components.menu-manager', [
            'apps' => $apps->allOrderedByName(),
            'roles' => $layouts->roles($this->appId, $logins->settingsManager()->role),
            'icons' => self::ICONS,
        ]);
    }
}
