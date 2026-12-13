<dialog class="starter-settings-dialog" wire:key="manual-reset-{{ $manualResetId }}" wire:ignore.self
    x-data x-init="$el.showModal()" @cancel.prevent="$wire.cancelManualReset()" aria-labelledby="manual-reset-title">
    <form wire:submit="saveManualReset" novalidate>
        <h3 class="card-title" id="manual-reset-title">Reset password manual</h3>
        <p>Berikan password sementara kepada <strong>{{ $manualResetName }}</strong> secara langsung. User wajib menggantinya saat login.</p>
        @if (config('starter.auth.login_otp_enabled'))
            <p class="text-warning">OTP login tetap dikirim melalui email. Pastikan user bisa mengakses alamat tersebut.</p>
        @endif
        <div>
            <label class="form-label" for="manual-password">Password sementara</label>
            <input id="manual-password" class="form-control" type="password" wire:model="manualPassword"
                autocomplete="new-password" autofocus required aria-describedby="manual-password-help">
            <small id="manual-password-help" class="text-secondary">Minimal 6 karakter dengan huruf besar, huruf kecil, dan angka.</small>
            @error('manualPassword') <div class="text-danger small" role="alert">{{ $message }}</div> @enderror
        </div>
        <div>
            <label class="form-label" for="manual-confirm">Konfirmasi password</label>
            <input id="manual-confirm" class="form-control" type="password" wire:model="manualPasswordConfirmation"
                autocomplete="new-password" required>
            @error('manualPasswordConfirmation') <div class="text-danger small" role="alert">{{ $message }}</div> @enderror
        </div>
        <div class="starter-settings-actions">
            <button type="button" class="btn btn-link" wire:click="cancelManualReset" wire:loading.attr="disabled">Batal</button>
            <button type="submit" class="btn btn-primary" wire:loading.attr="disabled">Reset password</button>
        </div>
    </form>
</dialog>
