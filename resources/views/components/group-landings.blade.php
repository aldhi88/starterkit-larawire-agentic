@forelse ($appModules as $appId => $items)
    @php
        $controlId = $field.'-'.$appId;
        $choices = $items->flatMap(fn ($module) => $module->menus->map(fn ($menu) => [
            'id' => (string) $menu->id,
            'name' => $module->name,
            'page' => $menu->label,
            'description' => $module->desc ?? '',
        ]))->values();
    @endphp
    <div class="access-landing" wire:key="{{ $controlId }}-{{ md5($choices->toJson()) }}">
        @if ($showModuleNames ?? true)
            <div class="fw-semibold">{{ $items->first()->app->name }}</div>
            <div class="small text-secondary">{{ $items->pluck('name')->implode(', ') }}</div>
        @endif
        <div class="access-field" x-data="StarterTemplate.landingPicker(@js($field.'.'.$appId), @js($choices))"
             @click.outside="open = false" @focusout="if (!$el.contains($event.relatedTarget)) open = false">
            <label class="form-label" id="{{ $controlId }}-label" for="{{ $controlId }}">{{ ($showModuleNames ?? true) ? 'Halaman awal · ' : '' }}{{ $items->first()->app->name }}</label>
            <button type="button" class="landing-trigger" id="{{ $controlId }}" x-ref="trigger"
                    aria-haspopup="listbox" :aria-expanded="open" aria-controls="{{ $controlId }}-list"
                    aria-labelledby="{{ $controlId }}-label {{ $controlId }}-value"
                    @click="open ? close() : expand()" @keydown.down.prevent="expand()" @keydown.up.prevent="expand(true)"
                    @disabled($choices->isEmpty())>
                <span class="landing-copy" id="{{ $controlId }}-value">
                    <strong x-text="selected?.name || @js($choices->isEmpty() ? 'Halaman awal belum tersedia' : 'Pilih halaman awal')"></strong>
                    <small x-show="selected" x-text="selected?.page"></small>
                </span>
                <span class="landing-chevron" aria-hidden="true">@include('starter.templates.layouts.icon', ['name' => 'chevron-down', 'class' => 'icon-sm'])</span>
            </button>
            <div class="landing-list" x-cloak x-show="open" x-ref="list" role="listbox"
                 id="{{ $controlId }}-list" aria-labelledby="{{ $controlId }}-label"
                 @keydown="navigate($event)" @keydown.escape.stop.prevent="close()">
                @foreach ($choices as $choice)
                    <button type="button" class="landing-option" role="option" tabindex="-1" data-value="{{ $choice['id'] }}"
                            :aria-selected="value === @js($choice['id'])" @click="choose($el.dataset.value)">
                        <span class="landing-copy">
                            <strong>{{ $choice['name'] }}</strong>
                            <small>{{ $choice['page'] }}@if (filled($choice['description'])) · {{ $choice['description'] }}@endif</small>
                        </span>
                        <span class="landing-tick" aria-hidden="true">@include('starter.templates.layouts.icon', ['name' => 'check', 'class' => 'icon-sm'])</span>
                    </button>
                @endforeach
                <button type="button" class="landing-option landing-clear" role="option" tabindex="-1" data-value=""
                        :aria-selected="!value" @click="choose('')">Kosongkan pilihan</button>
            </div>
        </div>
    </div>
@empty
    <p class="text-secondary mb-0">Role ini tidak mendapat akses modul dari grup yang dipilih.</p>
@endforelse
