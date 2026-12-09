@component('starter-shared::components.table-row-menu')
    <li>
        <button type="button" class="dashcode-table-dropdown-item" wire:click="$dispatch('starter-log-detail-request', { actionId: @js($row->action_id) })" role="menuitem">
            @include('starter.templates.layouts.icon', ['name' => 'eye', 'class' => 'dashcode-table-dropdown-icon'])
            <span>Lihat Detail</span>
        </button>
    </li>
@endcomponent
