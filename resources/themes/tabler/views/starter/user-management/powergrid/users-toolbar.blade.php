<style>
    .dt--top-section { display: none !important; }
</style>
<div class="card-body border-bottom-0 pt-3 pb-3">
    <div class="starter-table-toolbar">

        <a href="{{ route('starter.user-management.users.create') }}" class="btn btn-primary" data-starter-navigate>
            @include('starter.templates.layouts.icon', ['name' => 'user-plus', 'class' => 'icon-sm me-1'])
            Tambah User
        </a>
        <div class="col-auto" data-starter-region="bulk-actions">
            <div class="dropdown" x-data="{ open: false }" @click.outside="open = false">
                <button type="button" class="btn dropdown-toggle" @click="open = !open" :class="{ 'show': open }" :aria-expanded="open">
                    @include('starter.templates.layouts.icon', ['name' => 'table', 'class' => 'icon-sm me-1'])
                    Aksi
                </button>
                <ul class="dropdown-menu" :class="{ 'show': open }" x-show="open" style="position: absolute; z-index: 1000; inset: 0px auto auto 0px; transform: translate3d(0px, 40px, 0px);">
                    @if ($archiveStatus !== 'archived')
                        <li>
                            <button type="button" class="dropdown-item {{ empty($checkboxValues) ? 'disabled' : '' }}" wire:click="prepareBulkAction('archive')" @click="open = false">
                                Arsipkan Terpilih
                            </button>
                        </li>
                    @endif
                    @if ($archiveStatus !== 'active')
                        <li>
                            <button type="button" class="dropdown-item {{ empty($checkboxValues) ? 'disabled' : '' }}" wire:click="prepareBulkAction('restore')" @click="open = false">
                                Pulihkan Terpilih
                            </button>
                        </li>
                        <li>
                            <button type="button" class="dropdown-item {{ empty($checkboxValues) ? 'disabled' : '' }}" wire:click="prepareBulkAction('forceDelete')" @click="open = false">
                                Hapus Permanen
                            </button>
                        </li>
                    @endif
                </ul>
            </div>
        </div>

        <div class="starter-table-filters" data-starter-region="filters">
            <select class="form-select" wire:model.live="archiveStatus" aria-label="Status arsip user">
                <option value="active">Data aktif</option>
                <option value="archived">Arsip</option>
                <option value="all">Semua data</option>
            </select>

            @include('starter-shared::components.table-search', ['label' => 'Cari pengguna', 'placeholder' => 'Cari nama, username, atau email...'])
        </div>

    </div>
</div>

@include('starter.templates.components.danger-modal', [
    'id' => 'users-lifecycle-modal',
    'title' => $pendingAction === 'forceDelete' ? 'Hapus user permanen?' : ($pendingAction === 'restore' ? 'Pulihkan user?' : 'Arsipkan user?'),
    'message' => $pendingAction === 'forceDelete'
        ? 'Data yang dihapus permanen tidak dapat dipulihkan.'
        : count($pendingIds).' user akan diproses.',
    'confirmText' => $pendingAction === 'forceDelete' ? 'Hapus Permanen' : ($pendingAction === 'restore' ? 'Pulihkan' : 'Arsipkan'),
    'confirmAction' => 'executePendingAction',
    'cancelAction' => 'cancelPendingAction',
    'visible' => $pendingAction !== null,
    'dismissOnConfirm' => false,
])
@if ($pendingAction !== null)
    <div class="modal-backdrop fade show"></div>
@endif
