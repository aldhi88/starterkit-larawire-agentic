<div class="starter-table-toolbar module-table-toolbar">
    @if ($this->selectedAppId())
        @if ($this->sortField !== '')
            <button type="button" class="btn btn-sm btn-outline-primary" wire:click="useModuleOrder">Gunakan urutan modul</button>
        @else
            <span class="small text-secondary">Tahan dan seret baris untuk mengubah urutan.</span>
        @endif
    @endif
    @error('moduleOrder') <span role="alert" class="text-danger small">{{ $message }}</span> @enderror
    @include('starter-shared::components.table-search', ['label' => 'Cari modul', 'placeholder' => 'Cari modul, kode, atau deskripsi...'])
</div>
