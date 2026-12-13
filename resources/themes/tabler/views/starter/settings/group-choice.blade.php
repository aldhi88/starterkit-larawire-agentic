<label class="access-option-wrap form-selectgroup-item">
    <input type="checkbox" value="{{ $choiceId }}" wire:model.live="{{ $choiceField }}" class="form-selectgroup-input">
    <span class="access-option form-selectgroup-label">
        <span class="form-selectgroup-check" aria-hidden="true"></span>
        <span class="access-option-copy">
            <span>{{ $choiceLabel }}</span>
            @if (filled($choiceDetail)) <small class="text-secondary">{{ $choiceDetail }}</small> @endif
        </span>
    </span>
</label>
