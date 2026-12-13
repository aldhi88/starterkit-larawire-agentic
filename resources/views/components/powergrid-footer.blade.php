@php
    $grid = $__partial ?? $this;
    $setUp = $grid->setUp;
    $tableName = $grid->tableName;
    $records = $grid->records;
@endphp
<div class="starter-grid-pagination" wire:partial="pg-pagination-{{ $tableName }}" wire:key="pagination-{{ $tableName }}">
    @include('starter.powergrid.footer', ['position' => 'top'])
    @include('starter.powergrid.footer', ['position' => 'bottom'])
</div>
