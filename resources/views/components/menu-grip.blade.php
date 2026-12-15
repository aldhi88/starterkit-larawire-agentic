<button type="button" class="navigation-tool navigation-grip" data-menu-grip="{{ $target }}"
    aria-label="Geser {{ $title }}" title="Seret atau gunakan panah atas dan bawah"
    @keydown.up.prevent="$wire.move('{{ $key }}', '{{ $target }}', {{ $position - 1 }})"
    @keydown.down.prevent="$wire.move('{{ $key }}', '{{ $target }}', {{ $position + 1 }})">
    <svg viewBox="0 0 16 20" fill="currentColor" aria-hidden="true">
        @foreach ([4, 10, 16] as $y)
            <circle cx="5" cy="{{ $y }}" r="1.5"/><circle cx="11" cy="{{ $y }}" r="1.5"/>
        @endforeach
    </svg>
</button>
