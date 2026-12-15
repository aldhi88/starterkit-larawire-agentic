@assets
    <script src="{{ asset('assets/starter/vendor/sortable/Sortable.min.js') }}?v=1.15.7" defer></script>
@endassets
<div class="starter-module-table" x-data="StarterTemplate.moduleRowOrder()" @pointerdown.capture="prepare($event.target)">
    <livewire:starter.settings.modules-table key="settings-modules" />
</div>
@if ($moduleId !== null)
    <dialog class="starter-settings-dialog" wire:key="module-edit-{{ $moduleId }}" wire:ignore.self
        x-data x-init="$el.showModal()" @cancel.prevent="$wire.cancelModuleEdit()" aria-labelledby="module-edit-title">
        <form wire:submit="saveModule" novalidate>
            <div>
                <h3 class="card-title" id="module-edit-title">Edit modul</h3>
                <div class="small text-secondary">{{ $moduleContext }}</div>
            </div>
            @foreach (['name' => ['Nama modul', 'customName', 'moduleName'], 'desc' => ['Deskripsi', 'customDescription', 'moduleDescription']] as $key => [$caption, $flag, $field])
                <div class="access-field" wire:key="module-field-{{ $key }}">
                    <label class="navigation-switch">
                        <input type="checkbox" role="switch" wire:model="{{ $flag }}">
                        <span>Gunakan {{ $key === 'name' ? 'nama' : 'deskripsi' }} kustom</span>
                    </label>
                    <div class="navigation-default text-secondary">Bawaan · {{ $moduleDefaults[$key] ?: 'Tanpa deskripsi' }}</div>
                    <div x-show="$wire.{{ $flag }}" x-cloak>
                        <label class="form-label" for="module-{{ $key === 'name' ? 'name' : 'description' }}">{{ $caption }}</label>
                        @if ($key === 'name')
                            <input class="form-control" id="module-name" wire:model="moduleName" maxlength="255">
                        @else
                            <textarea class="form-control" id="module-description" wire:model="moduleDescription" rows="3" maxlength="2000"></textarea>
                        @endif
                        @error($field) <div class="text-danger small" role="alert">{{ $message }}</div> @enderror
                    </div>
                </div>
            @endforeach
            <div class="starter-settings-actions">
                <button type="button" class="btn btn-link" wire:click="cancelModuleEdit" wire:loading.attr="disabled">Batal</button>
                <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">Simpan perubahan</button>
            </div>
        </form>
    </dialog>
@endif
