<label class="starter-table-search">
    <span aria-hidden="true">
        @include('starter.templates.layouts.icon', ['name' => 'search', 'class' => 'icon-sm'])
    </span>
    <input type="search" class="form-control" aria-label="{{ $label }}" placeholder="{{ $placeholder }}" wire:model.live.debounce.350ms="search">
</label>
