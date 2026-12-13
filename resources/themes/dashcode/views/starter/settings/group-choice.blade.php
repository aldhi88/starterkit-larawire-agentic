<label class="access-option dashcode-role-choice-row">
    <input type="checkbox" value="{{ $choiceId }}" wire:model.live="{{ $choiceField }}" class="dashcode-role-choice-input">
    <span class="dashcode-role-choice-indicator dashcode-role-choice-checkbox" aria-hidden="true"></span>
    <span class="access-option-copy">
        <span>{{ $choiceLabel }}</span>
        @if (filled($choiceDetail)) <small class="text-secondary">{{ $choiceDetail }}</small> @endif
    </span>
</label>
