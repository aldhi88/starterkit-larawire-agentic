@component('starter-shared::components.table-row-menu')
    <li>
        <button type="button" role="menuitem" class="dropdown-item" wire:click="$dispatch('starter-log-detail-request', { actionId: @js($row->action_id) })">Lihat Detail</button>
    </li>
@endcomponent
