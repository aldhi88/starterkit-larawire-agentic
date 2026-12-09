@component('starter-shared::components.table-row-menu')
    @if (! $row->trashed())
        <li>
            <button type="button" role="menuitem" class="dropdown-item" wire:click="$dispatch('starter-role-users-request', { id: {{ $row->id }} })">User</button>
        </li>
        <li>
            <button type="button" role="menuitem" class="dropdown-item" wire:click="$dispatch('starter-role-access-request', { id: {{ $row->id }} })">Akses</button>
        </li>
        @if ($canManage ?? false)
        <li>
            <a role="menuitem" class="dropdown-item" href="{{ route('starter.settings.roles.edit', ['roleId' => $row->id]) }}">Edit</a>
        </li>
        @endif
        @if (! $row->isSuperuser() && ($canManage ?? false))
            <li><hr class="dropdown-divider"></li>
            <li>
                <button type="button" role="menuitem" class="dropdown-item" wire:click="$dispatchSelf('prepare-row-action', { action: 'archive', id: {{ $row->id }} })">Arsipkan</button>
            </li>
        @endif
    @elseif ($canManage ?? false)
        <li>
            <button type="button" role="menuitem" class="dropdown-item" wire:click="$dispatchSelf('prepare-row-action', { action: 'restore', id: {{ $row->id }} })">Pulihkan</button>
        </li>
        <li>
            <button type="button" role="menuitem" class="dropdown-item" wire:click="$dispatchSelf('prepare-row-action', { action: 'forceDelete', id: {{ $row->id }} })">Hapus permanen</button>
        </li>
    @endif
@endcomponent
