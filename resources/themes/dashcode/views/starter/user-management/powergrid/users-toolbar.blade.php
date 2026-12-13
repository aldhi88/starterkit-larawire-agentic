<div class="p-4 starter-table-toolbar">
    <a href="{{ route('starter.user-management.users.create') }}" class="btn btn-primary inline-flex items-center justify-center gap-2" data-starter-navigate>
        @include('starter.templates.layouts.icon', ['name' => 'user-plus'])
        <span>Tambah User</span>
    </a>
    <div class="flex items-center gap-3" data-starter-region="bulk-actions">
        <div class="starter-bulk-dropdown" x-data="{ open: false }" @click.outside="open = false">
            <button type="button" class="btn btn-sm btn-outline-dark inline-flex items-center gap-2" @click="open = !open" :class="{ 'show': open }" :aria-expanded="open">
                @include('starter.templates.layouts.icon', ['name' => 'table'])
                <span>Aksi</span>
                @include('starter.templates.layouts.icon', ['name' => 'chevron-down', 'class' => 'starter-button-chevron'])
            </button>
            <ul class="dashcode-bulk-dropdown" :class="{ 'show': open }" x-show="open" x-cloak>
                @if ($archiveStatus !== 'archived')
                    <li>
                        <button type="button" class="dashcode-table-dropdown-item {{ empty($checkboxValues) ? 'disabled' : '' }}" wire:click="prepareBulkAction('archive')" @click="open = false">
                            Arsipkan Terpilih
                        </button>
                    </li>
                @endif
                @if ($archiveStatus !== 'active')
                    <li>
                        <button type="button" class="dashcode-table-dropdown-item {{ empty($checkboxValues) ? 'disabled' : '' }}" wire:click="prepareBulkAction('restore')" @click="open = false">
                            Pulihkan Terpilih
                        </button>
                    </li>
                    <li>
                        <button type="button" class="dashcode-table-dropdown-item dashcode-table-dropdown-danger {{ empty($checkboxValues) ? 'disabled' : '' }}" wire:click="prepareBulkAction('forceDelete')" @click="open = false">
                            Hapus Permanen
                        </button>
                    </li>
                @endif
            </ul>
        </div>
    </div>

    <div class="starter-table-filters" data-starter-region="filters">
        <select class="form-control w-full" wire:model.live="archiveStatus" aria-label="Status arsip user">
            <option value="active">Data aktif</option>
            <option value="archived">Arsip</option>
            <option value="all">Semua data</option>
        </select>

        @include('starter-shared::components.table-search', ['label' => 'Cari pengguna', 'placeholder' => 'Cari nama, username, atau email...'])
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
