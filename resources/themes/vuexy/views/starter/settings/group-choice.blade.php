<div class="custom-option custom-option-basic access-option-wrap">
    <label class="custom-option-content access-option">
        <input type="checkbox" value="{{ $choiceId }}" wire:model.live="{{ $choiceField }}" class="form-check-input">
        <span class="access-option-copy">
            <span>{{ $choiceLabel }}</span>
            @if (filled($choiceDetail)) <small class="text-secondary">{{ $choiceDetail }}</small> @endif
        </span>
    </label>
</div>
