@php($dashcode = \Aldhi88\StarterKit\Support\Starter\StarterTheme::key() === 'dashcode')
<section class="card-body" data-starter-region="google-profile-security" aria-labelledby="google-security-title">
    <div class="{{ $dashcode ? 'flex items-center gap-3' : 'd-flex align-items-center gap-3' }}">
        <img src="{{ asset('assets/starter/images/google-g.png') }}" alt="" width="28" height="28">
        <div>
            <h3 id="google-security-title" class="{{ $dashcode ? 'dashcode-profile-form-title' : 'card-title mb-0' }}">Akun Google terhubung</h3>
            <p class="{{ $dashcode ? 'dashcode-profile-form-copy' : 'text-secondary small mb-0 mt-1' }}">Password Google dikelola langsung di Akun Google Anda.</p>
        </div>
    </div>
    <a href="https://myaccount.google.com/security" target="_blank" rel="noopener noreferrer"
       class="btn btn-primary mt-4" aria-label="Kelola keamanan Google (buka tab baru)">Kelola keamanan Google</a>
    @if (filled($login->password))
        <p class="{{ $dashcode ? 'text-sm text-secondary mt-4' : 'small text-secondary mt-3 mb-0' }}">
            Untuk mengubah password aplikasi, keluar lalu masuk kembali dengan username dan password aplikasi.
        </p>
    @endif
</section>
@if (config('starter.auth.login_two_factor_enabled', true))
    @if (filled($login->password))
        <details class="{{ $dashcode ? 'border-t border-slate-200' : 'border-top' }}"
                 @if ($twoFactorSetupActive || $twoFactorRecoveryCodes !== [] || $errors->any()) open @endif>
            <summary class="card-body">
                Verifikasi dua langkah aplikasi · {{ $login->hasTwoFactorAuthenticationEnabled() ? 'Aktif' : 'Belum aktif' }}
            </summary>
            <p class="{{ $dashcode ? 'px-6 pb-3 text-sm' : 'px-3 pb-3 small mb-0' }}">Gunakan password aplikasi untuk mengubah pengaturan ini. Jangan masukkan password Google.</p>
            @include('starter-shared::components.two-factor-profile')
        </details>
    @else
        <div class="card-body {{ $dashcode ? 'border-t border-slate-200' : 'border-top' }}">
            Verifikasi dua langkah aplikasi · {{ $login->hasTwoFactorAuthenticationEnabled() ? 'Aktif' : 'Belum aktif' }}
        </div>
    @endif
@endif
