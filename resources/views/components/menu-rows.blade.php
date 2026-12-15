<div class="navigation-rows {{ $root ? 'navigation-roots' : 'navigation-children' }}" data-menu-container="{{ $container }}">
    @forelse ($draft['order'][$container] ?? [] as $key)
        @php
            $entry = $draft['items'][$key];
            $children = $draft['order'][$key] ?? [];
            $hidden = $hiddenParent || ! $entry['visible'];
        @endphp
        <div data-nav-key="{{ $key }}" wire:key="nav-item-{{ $key }}" x-data="{ expanded: false }">
            <div class="navigation-row {{ $hidden ? 'is-muted' : '' }}">
                @include('starter-shared::components.menu-grip', ['target' => $container, 'title' => $entry['label'], 'position' => $loop->index])
                @if ($root)
                    <span class="navigation-icon">@include('starter.templates.layouts.icon', ['name' => $entry['icon'] ?: 'folder'])</span>
                @endif
                <div class="navigation-name">
                    @if ($children)
                        <button type="button" @click="expanded = !expanded" :aria-expanded="expanded">
                            <span>{{ $entry['label'] }}</span>
                            @include('starter.templates.layouts.icon', ['name' => 'chevron-down'])
                        </button>
                        <small>{{ count($children) }} submenu</small>
                    @else
                        <span>{{ $entry['label'] }}</span>
                    @endif
                    @if ($hiddenParent)<small>Induk disembunyikan</small>@endif
                </div>
                <span class="navigation-module" title="Modul {{ $entry['module'] }}"><span class="navigation-module-label">Modul </span>{{ $entry['module'] }}</span>
                <button type="button" class="navigation-tool" wire:click="toggle('{{ $key }}')" aria-pressed="{{ $entry['visible'] ? 'true' : 'false' }}"
                    aria-label="Tampilkan {{ $entry['label'] }}" title="{{ $entry['visible'] ? 'Sembunyikan menu' : 'Tampilkan menu' }}">
                    @include('starter.templates.layouts.icon', ['name' => $entry['visible'] ? 'eye' : 'eye-off'])
                </button>
                <button type="button" class="navigation-tool" wire:click="edit('{{ $key }}')" aria-label="Edit menu {{ $entry['label'] }}" title="Edit menu">
                    @include('starter.templates.layouts.icon', ['name' => $editIcon])
                </button>
            </div>
            @if ($children)
                <div x-show="expanded" x-cloak>
                    @include('starter-shared::components.menu-rows', ['container' => $key, 'root' => false, 'hiddenParent' => $hidden])
                </div>
            @endif
        </div>
    @empty
        <p class="navigation-drop">Seret menu ke sini atau pilih grup lewat Edit menu.</p>
    @endforelse
</div>
