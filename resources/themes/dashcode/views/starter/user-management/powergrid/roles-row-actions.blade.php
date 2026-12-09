@component('starter-shared::components.table-row-menu')
    @if (! $row->trashed())
        <li>
            <button type="button" class="dashcode-table-dropdown-item" wire:click="$dispatch('starter-role-users-request', { id: {{ $row->id }} })" role="menuitem">
                @include('starter.templates.layouts.icon', ['name' => 'users', 'class' => 'dashcode-table-dropdown-icon'])
                <span>User</span>
            </button>
        </li>
        <li>
            <button type="button" class="dashcode-table-dropdown-item" wire:click="$dispatch('starter-role-access-request', { id: {{ $row->id }} })" role="menuitem">
                @include('starter.templates.layouts.icon', ['name' => 'shield-lock', 'class' => 'dashcode-table-dropdown-icon'])
                <span>Akses</span>
            </button>
        </li>
        @if ($canManage ?? false)
        <li>
            <a class="dashcode-table-dropdown-item" href="{{ route('starter.settings.roles.edit', ['roleId' => $row->id]) }}" role="menuitem">
                @include('starter.templates.layouts.icon', ['name' => 'edit', 'class' => 'dashcode-table-dropdown-icon'])
                <span>Edit</span>
            </a>
        </li>
        @endif
        @if (! $row->isSuperuser() && ($canManage ?? false))
            <li><hr class="dashcode-table-dropdown-divider"></li>
            <li>
                <button type="button" class="dashcode-table-dropdown-item" wire:click="$dispatchSelf('prepare-row-action', { action: 'archive', id: {{ $row->id }} })" role="menuitem">
                    @include('starter.templates.layouts.icon', ['name' => 'archive', 'class' => 'dashcode-table-dropdown-icon'])
                    <span>Arsipkan</span>
                </button>
            </li>
        @endif
    @elseif ($canManage ?? false)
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
@endcomponent
