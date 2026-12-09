@php($dashcode = \Aldhi88\StarterKit\Support\Starter\StarterTheme::key() === 'dashcode')
@component('starter-shared::components.table-row-menu')
    <li>
        <button type="button" role="menuitem" class="{{ $dashcode ? 'dashcode-table-dropdown-item' : 'dropdown-item' }}"
                wire:click="$dispatch('starter-module-edit', { id: {{ $row->id }} })">
            @if ($dashcode)
                @include('starter.templates.layouts.icon', ['name' => 'edit', 'class' => 'dashcode-table-dropdown-icon'])
            @endif
            <span>Edit</span>
        </button>
    </li>
@endcomponent
