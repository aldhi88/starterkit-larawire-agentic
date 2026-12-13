@component('starter-shared::components.table-row-menu')
    @if (! ($canManage ?? false))
        <li><span class="dropdown-item disabled" aria-disabled="true">Akses pengelolaan terbatas</span></li>
    @else
    @if (! $row->trashed())
        <li>
            <a class="dashcode-table-dropdown-item" href="{{ route('starter.user-management.users.edit', ['userLoginId' => $row->id]) }}" role="menuitem">
                @include('starter.templates.layouts.icon', ['name' => 'edit', 'class' => 'dashcode-table-dropdown-icon'])
                <span>Edit</span>
            </a>
        </li>
        @if (! (bool) $row->role_is_system && $row->role_code !== 'superuser')
            <li>
                <button type="button" class="dashcode-table-dropdown-item" wire:click="$dispatch('starter-user-reset-request', { id: {{ $row->id }} })" role="menuitem">
                    @include('starter.templates.layouts.icon', ['name' => 'lock', 'class' => 'dashcode-table-dropdown-icon'])
                    <span>Reset password via email</span>
                </button>
            </li>
            <li>
                <button type="button" class="dashcode-table-dropdown-item" wire:click="$dispatch('starter-user-manual-reset-request', { id: {{ $row->id }} })" role="menuitem">
                    @include('starter.templates.layouts.icon', ['name' => 'lock', 'class' => 'dashcode-table-dropdown-icon'])
                    <span>Reset password manual</span>
                </button>
            </li>
            @if ($row->hasTwoFactorAuthenticationEnabled())
                <li>
                    <button type="button" class="dashcode-table-dropdown-item" wire:click="$dispatch('starter-user-authenticator-reset-request', { id: {{ $row->id }} })" role="menuitem">
                        @include('starter.templates.layouts.icon', ['name' => 'shield-lock', 'class' => 'dashcode-table-dropdown-icon'])
                        <span>Reset authenticator</span>
                    </button>
                </li>
            @endif
            <li><hr class="dashcode-table-dropdown-divider"></li>
            <li>
                <button type="button" class="dashcode-table-dropdown-item" wire:click="$dispatchSelf('prepare-row-action', { action: 'archive', id: {{ $row->id }} })" role="menuitem">
                    @include('starter.templates.layouts.icon', ['name' => 'archive', 'class' => 'dashcode-table-dropdown-icon'])
                    <span>Arsipkan</span>
                </button>
            </li>
        @endif
    @else
        <li>
            <button type="button" class="dashcode-table-dropdown-item" wire:click="$dispatchSelf('prepare-row-action', { action: 'restore', id: {{ $row->id }} })" role="menuitem">
                @include('starter.templates.layouts.icon', ['name' => 'history', 'class' => 'dashcode-table-dropdown-icon'])
                <span>Pulihkan</span>
            </button>
        </li>
        <li>
            <button type="button" class="dashcode-table-dropdown-item dashcode-table-dropdown-danger" wire:click="$dispatchSelf('prepare-row-action', { action: 'forceDelete', id: {{ $row->id }} })" role="menuitem">
                @include('starter.templates.layouts.icon', ['name' => 'trash', 'class' => 'dashcode-table-dropdown-icon'])
                <span>Hapus permanen</span>
            </button>
        </li>
    @endif
    @endif
@endcomponent
