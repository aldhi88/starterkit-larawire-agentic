@php($dashcode = \Aldhi88\StarterKit\Support\Starter\StarterTheme::key() === 'dashcode')
<div class="module-row-tools">
@if ($canReorder)
    <button type="button" class="module-drag-handle" data-module-handle="{{ $row->id }}"
            aria-label="Geser {{ $row->name }}" title="Seret atau gunakan tombol panah atas dan bawah"
            x-init="$nextTick(() => StarterTemplate.enableModuleDrag($el, $wire))"
            @pointerdown.capture="StarterTemplate.enableModuleDrag($el, $wire)"
            @keydown.up.prevent="$wire.moveModule({{ $row->id }}, null, false)"
            @keydown.down.prevent="$wire.moveModule({{ $row->id }}, null, true)">
        <svg aria-hidden="true" width="14" height="20" viewBox="0 0 14 20" fill="currentColor">
            <path d="M5 4a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m7 0a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0M5 10a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m7 0a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0M5 16a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0m7 0a1.5 1.5 0 1 1-3 0 1.5 1.5 0 0 1 3 0"/>
        </svg>
    </button>
@endif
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
    @if ($canReorder)
        @foreach (['Naik satu posisi', 'Turun satu posisi'] as $direction => $label)
            <li><button type="button" role="menuitem" class="{{ $dashcode ? 'dashcode-table-dropdown-item' : 'dropdown-item' }}"
                wire:click="moveModule({{ $row->id }}, null, {{ $direction ? 'true' : 'false' }})">{{ $label }}</button></li>
        @endforeach
    @endif
@endcomponent
</div>
