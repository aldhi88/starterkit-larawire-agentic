<div class="access-workspace">
    @if ($editing)
        <form wire:submit="save" wire:key="group-editor-{{ $editingId ?? 'new' }}">
            <header class="access-page-heading" data-starter-region="section-header">
                <h3 class="card-title">{{ $editingId ? 'Edit Grup Modul' : 'Tambah Grup Modul' }}</h3>
            </header>
            <div class="access-editor-grid">
                <section class="access-identity">
                    <div class="access-field">
                        <label class="form-label" for="group-name">Nama grup</label>
                        <input class="form-control" id="group-name" wire:model="name" required maxlength="255" placeholder="Misalnya, Manager Operasional" @error('name') aria-invalid="true" aria-describedby="group-name-error" @enderror>
                        @error('name') <small id="group-name-error" class="text-danger" role="alert">{{ $message }}</small> @enderror
                    </div>
                    <div class="access-field">
                        <label class="form-label" for="group-description">Deskripsi <small class="text-secondary">(opsional)</small></label>
                        <textarea class="form-control" id="group-description" rows="3" maxlength="2000" wire:model="description" placeholder="Untuk siapa grup ini digunakan?"></textarea>
                    </div>
                </section>
                @php
                    $searchIndex = $modules->mapWithKeys(fn ($module) => [$module->id => mb_strtolower($module->app->name.' '.$module->name.' '.$module->code)]);
                @endphp
                <section class="access-selector" aria-labelledby="group-module-heading"
                    x-data="{
                        query: '', onlySelected: false, terms: @js($searchIndex),
                        matches(id) {
                            return this.terms[id].includes(this.query.trim().toLowerCase())
                                && (!this.onlySelected || $wire.moduleIds.some(value => String(value) === String(id)));
                        }
                    }">
                    <div class="access-section-title">
                        <h4 class="card-title" id="group-module-heading">Modul dalam grup</h4>
                        <span class="access-count" aria-live="polite">{{ count($moduleIds) }} dipilih</span>
                    </div>
                    <div class="access-filters">
                        <label class="access-search">
                            @include('starter.templates.layouts.icon', ['name' => 'search', 'class' => 'icon-sm'])
                            <input id="group-module-search" class="form-control" type="search" x-model="query" aria-label="Cari modul atau aplikasi" placeholder="Cari modul…" @keydown.enter.prevent>
                        </label>
                        <button type="button" class="access-filter" :aria-pressed="onlySelected" @click="onlySelected = !onlySelected">Terpilih saja</button>
                    </div>
                    <div class="access-choices-scroll">
                        @foreach ($modules->groupBy('app.name') as $app => $items)
                            <fieldset class="access-app" x-show="@js($items->pluck('id')->values()).some(id => matches(id))">
                                <legend>{{ $app }}</legend>
                                <div class="access-options">
                                    @foreach ($items as $module)
                                        <div wire:key="group-choice-{{ $module->id }}" x-show="matches({{ $module->id }})">
                                            @include('starter.settings.group-choice', ['choiceField' => 'moduleIds', 'choiceId' => $module->id, 'choiceLabel' => $module->name, 'choiceDetail' => null])
                                        </div>
                                    @endforeach
                                </div>
                            </fieldset>
                        @endforeach
                        <p x-cloak x-show="!Object.keys(terms).some(id => matches(id))" class="access-no-matches text-secondary" role="status"
                            x-text="onlySelected && !$wire.moduleIds.length ? 'Belum ada modul yang dipilih.' : 'Tidak ada modul yang cocok.'"></p>
                    </div>
                </section>
            </div>
            @if ($impact->isNotEmpty())
                <section class="access-impact">
                    <h4 class="card-title">Dampak pada {{ $impact->count() }} role</h4>
                    @foreach ($impact as $change)
                        <div wire:key="impact-{{ $change['role']->id }}" class="access-impact-item">
                            <strong>{{ $change['role']->name }}</strong>
                            @if ($change['added']->isNotEmpty()) <div>Akses bertambah · {{ $change['added']->implode(', ') }}</div> @endif
                            @if ($change['removed']->isNotEmpty()) <div>Akses dilepas · {{ $change['removed']->implode(', ') }}</div> @endif
                            @foreach ($change['menus'] as $appId => $items)
                                @unless ($items->flatMap->menus->contains('id', $change['landings'][$appId] ?? 0))
                                    @include('starter-shared::components.group-landings', ['appModules' => collect([$appId => $items]), 'field' => 'replacements.'.$change['role']->id])
                                @endunless
                            @endforeach
                        </div>
                    @endforeach
                </section>
            @endif
            @if ($errors->any() && ! $errors->has('name')) <p class="access-error text-danger" role="alert">{{ $errors->first() }}</p> @endif
            <footer class="access-form-actions">
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled" wire:target="save">Simpan grup</button>
                <button type="button" class="starter-back-link" wire:click="closeEditor">Kembali <span aria-hidden="true">→</span></button>
            </footer>
        </form>
    @else
        <header class="access-page-heading" data-starter-region="section-header">
            <h3 class="card-title">Grup modul</h3>
            <p class="text-secondary">Kelompokkan modul untuk memberikan beberapa hak akses sekaligus saat mengatur role.</p>
        </header>
        <div class="access-toolbar">
            <label class="access-search">
                @include('starter.templates.layouts.icon', ['name' => 'search', 'class' => 'icon-sm'])
                <input class="form-control" type="search" wire:model.live.debounce.250ms="search" aria-label="Cari grup modul" placeholder="Cari grup modul…">
            </label>
            <button type="button" class="btn btn-primary" wire:click="edit">
                @include('starter.templates.layouts.icon', ['name' => 'file-plus', 'class' => 'icon-sm'])
                Tambah grup
            </button>
        </div>
        @error('group') <p class="access-error text-danger" role="alert">{{ $message }}</p> @enderror
        <div class="access-catalog">
            @forelse ($groups as $group)
                <article class="card access-card" wire:key="module-group-{{ $group->id }}">
                    <div class="access-card-banner">
                        <span class="access-symbol" aria-hidden="true">@include('starter.templates.layouts.icon', ['name' => 'folders', 'class' => 'icon'])</span>
                        <h4 class="card-title">{{ $group->name }}</h4>
                    </div>
                    <div class="access-card-body">
                        @if (filled($group->description)) <p class="text-secondary">{{ $group->description }}</p> @endif
                        @if ($group->modules->isNotEmpty())
                            <span class="access-total">{{ $group->modules_count }} modul</span>
                            <ul class="access-module-chips" aria-label="Modul dalam {{ $group->name }}">
                                @foreach ($group->modules as $module)
                                    <li>{{ $module->name }}</li>
                                @endforeach
                                @if ($group->modules_count > $group->modules->count())
                                    <li>+{{ $group->modules_count - $group->modules->count() }} lainnya</li>
                                @endif
                            </ul>
                        @else
                            <small class="text-secondary">Belum ada modul dalam grup.</small>
                        @endif
                    </div>
                    <div class="access-card-actions">
                        <span class="access-role-count text-secondary">
                            @include('starter.templates.layouts.icon', ['name' => 'users', 'class' => 'icon-sm'])
                            {{ $group->roles_count }} role
                        </span>
                        @if ($group->roles->every(fn ($role) => $role->canBeManagedBy($actor->role)))
                            <button type="button" class="btn btn-outline-primary btn-sm" wire:click="edit({{ $group->id }})">Edit grup</button>
                            @if (! $group->roles_count)
                                <button type="button" class="btn btn-link text-danger btn-sm" aria-label="Hapus grup {{ $group->name }}" title="Hapus grup" wire:click="delete({{ $group->id }})" wire:confirm="Hapus grup {{ $group->name }}?">
                                    @include('starter.templates.layouts.icon', ['name' => 'trash', 'class' => 'icon-sm'])
                                </button>
                            @endif
                        @endif
                    </div>
                </article>
            @empty
                <div class="access-empty" role="status">
                    <span class="access-symbol" aria-hidden="true">@include('starter.templates.layouts.icon', ['name' => $search ? 'search' : 'folders', 'class' => 'icon'])</span>
                    <strong>{{ $search ? 'Grup tidak ditemukan' : 'Belum ada grup modul' }}</strong>
                    <p class="text-secondary">{{ $search ? 'Coba nama grup lain.' : 'Buat grup pertama untuk mulai mengelompokkan modul.' }}</p>
                </div>
            @endforelse
        </div>
        @if ($groups->hasPages()) <div class="access-pagination">{{ $groups->links() }}</div> @endif
    @endif
</div>
