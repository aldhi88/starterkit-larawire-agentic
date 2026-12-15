<div class="access-workspace navigation-editor" x-data="StarterTemplate.menuOrder()" @pointerdown.capture="prepare($event.target)"
     @menu-layout-saved="history.replaceState(history.state, '', $event.detail.url); location.reload()">
    @php($editIcon = \Aldhi88\StarterKit\Support\Starter\StarterTheme::key() === 'dashcode' ? 'edit' : 'pencil')
    <header class="access-page-heading">
        <h3 class="card-title">Daftar menu</h3>
        <p class="text-secondary">Seret menu untuk mengatur urutan atau memindahkannya ke grup lain. Hak akses mengikuti modul.</p>
    </header>
    @if ($apps->isEmpty())
        <p class="access-empty">Belum ada aplikasi.</p>
    @else
        <div class="navigation-scope">
            <div class="access-field">
                <label for="menu-app" class="form-label">Aplikasi</label>
                <select id="menu-app" class="form-select form-control" wire:change="selectScope($event.target.value)" @disabled($dirty) wire:loading.attr="disabled">
                    @foreach ($apps as $app)
                        <option value="{{ $app->id }}" @selected($appId === $app->id)>{{ $app->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="access-field">
                <label for="menu-role" class="form-label">Berlaku untuk</label>
                <select id="menu-role" class="form-select form-control" wire:key="menu-role-{{ $appId }}" wire:change="selectScope({{ $appId }}, $event.target.value)" @disabled($dirty) wire:loading.attr="disabled">
                    <option value="0" @selected(! $roleId)>Semua role</option>
                    @foreach ($roles as $role)
                        <option value="{{ $role->id }}" @selected($roleId === $role->id)>{{ $role->name }}</option>
                    @endforeach
                </select>
            </div>
            <button type="button" class="btn btn-primary" wire:click="edit('new')">
                @include('starter.templates.layouts.icon', ['name' => 'folder', 'class' => 'icon-sm'])
                Tambah grup menu
            </button>
        </div>
        <div class="navigation-note text-secondary">
            <span>{{ $roleId ? ($custom ? 'Susunan khusus role ini' : 'Mengikuti susunan semua role') : ($custom ? 'Susunan khusus aplikasi' : 'Mengikuti konfigurasi aplikasi') }}</span>
            @if ($custom)
                <button type="button" class="navigation-reset" @click="$refs.resetMenu.showModal()">
                    @include('starter.templates.layouts.icon', ['name' => 'refresh'])
                    Reset ke bawaan
                </button>
            @endif
        </div>
        @error('layout') <p role="alert" class="text-danger">{{ $message }}</p> @enderror
        <div class="navigation-sections" data-menu-container="groups" wire:key="menu-scope-{{ $appId }}-{{ $roleId }}">
            @foreach ($draft['groups'] as $id => $name)
                @php($count = count($draft['order'][$id] ?? []))
                <section class="navigation-section" wire:key="nav-group-{{ $id }}" data-nav-key="{{ $id }}">
                    <div class="navigation-caption">
                        @include('starter-shared::components.menu-grip', ['key' => $id, 'title' => $name, 'target' => 'groups', 'position' => $loop->index])
                        <h4>{{ $name }}</h4>
                        <span class="navigation-count">{{ $count }} menu</span>
                        <button type="button" class="navigation-tool" aria-label="Ubah grup {{ $name }}" title="Ubah nama grup" wire:click="edit('{{ $id }}')">
                            @include('starter.templates.layouts.icon', ['name' => $editIcon])
                        </button>
                        @if (count($draft['groups']) > 1)
                            <button type="button" class="navigation-tool" aria-label="Hapus grup {{ $name }}" title="Hapus grup"
                                @click="removeKey = '{{ $id }}'; $refs.removeMenu.showModal()">
                                @include('starter.templates.layouts.icon', ['name' => 'trash'])
                            </button>
                        @endif
                    </div>
                    @include('starter-shared::components.menu-rows', ['container' => $id, 'root' => true, 'hiddenParent' => false])
                </section>
            @endforeach
        </div>
        @if ($dirty)
            <div class="navigation-save" role="region" aria-label="Perubahan menu">
                <span role="status">Perubahan belum disimpan</span>
                <button type="button" class="btn btn-link" wire:click="selectScope({{ $appId }}, {{ $roleId }})" wire:loading.attr="disabled">Batalkan</button>
                <button type="button" class="btn btn-primary" wire:click="save" wire:loading.attr="disabled">Simpan menu</button>
            </div>
        @endif
        <dialog class="starter-settings-dialog" x-ref="removeMenu" aria-labelledby="menu-remove-title" wire:ignore.self>
            <form method="dialog">
                <h3 class="card-title" id="menu-remove-title">Hapus grup <span x-text="$wire.draft.groups[removeKey]"></span>?</h3>
                <p>Menu di dalamnya akan dipindahkan ke grup <strong x-text="Object.entries($wire.draft.groups).find(([key]) => key !== removeKey)?.[1]"></strong>.</p>
                <div class="starter-settings-actions">
                    <button class="btn btn-link" type="button" @click="$refs.removeMenu.close()">Batal</button>
                    <button class="btn btn-danger" type="button" @click="$refs.removeMenu.close(); $wire.removeGroup(removeKey)">Hapus grup</button>
                </div>
            </form>
        </dialog>
        <dialog class="starter-settings-dialog" x-ref="resetMenu" aria-labelledby="menu-reset-title" wire:ignore.self>
            <form method="dialog">
                <h3 class="card-title" id="menu-reset-title">Reset susunan menu?</h3>
                <p>Hapus perubahan navigasi {{ $apps->firstWhere('id', $appId)?->name }} untuk {{ $roleId ? 'role '.$roles->firstWhere('id', $roleId)?->name : 'semua role' }} dan ikuti {{ $roleId ? 'susunan aplikasi' : 'konfigurasi kode' }}. Draf saat ini juga akan dibuang.</p>
                <div class="starter-settings-actions">
                    <button class="btn btn-link" type="button" @click="$refs.resetMenu.close()">Batal</button>
                    <button class="btn btn-danger" type="button" @click="$refs.resetMenu.close(); $wire.resetLayout()">Reset menu</button>
                </div>
            </form>
        </dialog>
        @if ($editing)
            @php($item = $draft['items'][$editing] ?? null)
            <dialog class="starter-settings-dialog" x-data x-init="$el.showModal()" wire:key="nav-edit-{{ $editing }}" wire:ignore.self
                @cancel.prevent="$wire.closeEditor()" aria-labelledby="menu-edit-title">
                <form wire:submit="applyEdit">
                    <h3 class="card-title" id="menu-edit-title">{{ $item ? 'Edit menu' : ($editing === 'new' ? 'Tambah grup menu' : 'Edit grup menu') }}</h3>
                    @if ($item)
                        <div class="navigation-default">Modul {{ $item['module'] }} · {{ $item['route'] ?: 'Menu induk' }}</div>
                    @endif
                    <div class="access-field">
                        <label class="form-label" for="nav-label">{{ $item ? 'Nama menu' : 'Nama grup menu' }}</label>
                        <input id="nav-label" class="form-control" wire:model="label" required maxlength="255" autofocus>
                        @error('label') <small class="text-danger" role="alert">{{ $message }}</small> @enderror
                    </div>
                    @if ($item && ! $item['parent'])
                        <div class="access-field">
                            <label class="form-label" for="nav-group">Grup menu</label>
                            <select id="nav-group" class="form-control form-select" wire:model="group">
                                @foreach ($draft['groups'] as $id => $name)
                                    <option value="{{ $id }}">{{ $name }}</option>
                                @endforeach
                            </select>
                            @error('group') <small class="text-danger" role="alert">{{ $message }}</small> @enderror
                        </div>
                        <div class="access-field">
                            <label class="form-label" for="nav-icon">Ikon</label>
                            <select id="nav-icon" class="form-control form-select" wire:model="icon">
                                @if (! isset($icons[$item['icon']]))
                                    <option value="{{ $item['icon'] }}">Ikon bawaan</option>
                                @endif
                                @foreach ($icons as $value => $caption)
                                    <option value="{{ $value }}">{{ $caption }}</option>
                                @endforeach
                            </select>
                            @error('icon') <small class="text-danger" role="alert">{{ $message }}</small> @enderror
                        </div>
                    @endif
                    <div class="starter-settings-actions">
                        <button type="button" wire:click="closeEditor" class="btn btn-link">Batal</button>
                        <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">{{ $editing === 'new' ? 'Tambah grup' : 'Terapkan' }}</button>
                    </div>
                </form>
            </dialog>
        @endif
    @endif
</div>
