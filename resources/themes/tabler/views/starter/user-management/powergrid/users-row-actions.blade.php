@component('starter-shared::components.table-row-menu')
    @if (! ($canManage ?? false))
        <li><span class="dropdown-item disabled" aria-disabled="true">Akses pengelolaan terbatas</span></li>
    @else
    @if (! $row->trashed())
        <li>
            <a role="menuitem" class="dropdown-item" href="{{ route('starter.user-management.users.edit', ['userLoginId' => $row->id]) }}">Edit</a>
        </li>
        @if (! (bool) $row->role_is_system && $row->role_code !== 'superuser')
            <li>
                <button type="button" role="menuitem" class="dropdown-item" wire:click="$dispatch('starter-user-reset-request', { id: {{ $row->id }} })">Reset password via email</button>
            </li>
            <li>
                <button type="button" role="menuitem" class="dropdown-item" wire:click="$dispatch('starter-user-manual-reset-request', { id: {{ $row->id }} })">Reset password manual</button>
            </li>
            @if ($row->hasTwoFactorAuthenticationEnabled())
                <li>
                    <button type="button" role="menuitem" class="dropdown-item" wire:click="$dispatch('starter-user-authenticator-reset-request', { id: {{ $row->id }} })">Reset authenticator</button>
                </li>
            @endif
            <li><hr class="dropdown-divider"></li>
            <li>
                <button type="button" role="menuitem" class="dropdown-item" wire:click="$dispatchSelf('prepare-row-action', { action: 'archive', id: {{ $row->id }} })">Arsipkan</button>
            </li>
        @endif
    @else
        <li>
            <button type="button" role="menuitem" class="dropdown-item" wire:click="$dispatchSelf('prepare-row-action', { action: 'restore', id: {{ $row->id }} })">Pulihkan</button>
        </li>
        <li>
            <button type="button" role="menuitem" class="dropdown-item" wire:click="$dispatchSelf('prepare-row-action', { action: 'forceDelete', id: {{ $row->id }} })">Hapus permanen</button>
        </li>
    @endif
    @endif
@endcomponent
