<div x-data="{ activeTab: @js($activeTab) }">
    <div class="page-header d-print-none mt-0 mb-3" aria-label="Header halaman" data-starter-region="page-header">
        <div class="row g-2 align-items-center">
            <div class="col">
                <h2 class="page-title">Edit Profil Saya</h2>
                <div class="text-secondary">Perbarui identitas akun, foto profil, dan keamanan kredensial Anda.</div>
            </div>
        </div>
    </div>

    @if ($login->must_change_password)
        <div class="alert alert-warning mb-3" role="alert" data-starter-region="status-alert">
            <div class="d-flex gap-3">
                <span class="alert-icon flex-shrink-0">
                    @include('starter.templates.layouts.icon', ['name' => 'alert-triangle', 'class' => 'm-0'])
                </span>
                <div>
                    <h3 class="alert-title">Password sementara harus diganti</h3>
                    <div>
                        Masukkan password sementara yang Anda terima melalui email atau dari administrator pada kolom <strong>Password Saat Ini</strong>,
                        kemudian buat <strong>Password Baru</strong>. Anda dapat melanjutkan ke halaman lain setelah password berhasil diubah.
                    </div>
                </div>
            </div>
        </div>
    @endif

    <section class="card mb-3" aria-label="Ringkasan akun" data-starter-region="account-summary">
        <div class="card-body">
            <div class="row align-items-start g-3">
                <div class="col-auto">
                    <span class="avatar avatar-lg" style="background-image: url({{ $loginAvatarUrl }})"></span>
                </div>
                <div class="col min-w-0">
                    <div class="h3 mb-1 text-truncate">{{ $login->name }}</div>
                    <div class="text-secondary text-truncate" title="{{ $login->email }}">{{ $login->email }}</div>
                    <div class="mt-2"><span class="badge bg-label-primary">{{ $login->role?->name ?? 'Tanpa Role' }}</span></div>
                </div>
                <div class="col-12 col-xl-7 ms-xl-auto align-self-center">
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar avatar-sm bg-label-info">
                                    @include('starter.templates.layouts.icon', ['name' => 'shield-check', 'class' => 'm-0'])
                                </span>
                                <div>
                                    <div class="text-secondary small">Email terverifikasi</div>
                                    <div class="fw-medium text-nowrap">{{ $login->email_verified_at?->format('d M Y H:i') ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar avatar-sm bg-label-primary">
                                    @include('starter.templates.layouts.icon', ['name' => 'user-circle', 'class' => 'm-0'])
                                </span>
                                <div class="min-w-0">
                                    <div class="text-secondary small">Username</div>
                                    <div class="fw-medium text-truncate" title="{{ $login->username }}">{{ $login->username }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="d-flex align-items-center gap-2">
                                <span class="avatar avatar-sm bg-label-success">
                                    @include('starter.templates.layouts.icon', ['name' => 'history', 'class' => 'm-0'])
                                </span>
                                <div>
                                    <div class="text-secondary small">Login terakhir</div>
                                    <div class="fw-medium text-nowrap">{{ $login->last_login_at?->format('d M Y H:i') ?? '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <div class="row g-3 align-items-stretch starter-profile-layout">
        <div class="col-12 col-lg-3 starter-profile-nav-column">
            <aside class="card" aria-label="Pengaturan akun" data-starter-region="section-navigation">
                <div class="card-body p-3">
                    <h3 class="card-title mb-1">Pengaturan Akun</h3>
                    <div class="text-secondary small mb-3">Kelola identitas dan keamanan akun Anda.</div>
                    <div class="list-group list-group-transparent" id="profile-settings-tabs" role="tablist">
                        <a
                            href="#account-details"
                            class="list-group-item list-group-item-action d-flex align-items-center {{ $login->must_change_password ? 'disabled' : '' }}"
                            @unless ($login->must_change_password) x-on:click.prevent="activeTab = 'account-details'" @endunless
                            x-bind:class="{ active: activeTab === 'account-details' }"
                            role="tab"
                            aria-controls="account-details"
                            x-bind:aria-selected="activeTab === 'account-details'"
                            aria-disabled="{{ $login->must_change_password ? 'true' : 'false' }}"
                            @if ($login->must_change_password) tabindex="-1" @endif
                        >
                            @include('starter.templates.layouts.icon', ['name' => 'user-circle', 'class' => 'me-2'])
                            Detail Akun
                        </a>
                        <a
                            href="#security"
                            class="list-group-item list-group-item-action d-flex align-items-center"
                            x-on:click.prevent="activeTab = 'security'"
                            x-bind:class="{ active: activeTab === 'security' }"
                            role="tab"
                            aria-controls="security"
                            x-bind:aria-selected="activeTab === 'security'"
                        >
                            @include('starter.templates.layouts.icon', ['name' => 'lock', 'class' => 'me-2'])
                            Keamanan
                            @if ($login->must_change_password)
                                <span class="badge bg-label-warning ms-auto">Wajib</span>
                            @endif
                        </a>
                    </div>
                </div>
            </aside>
        </div>

        <div class="col-12 col-lg-9" data-starter-region="section-content">
            <div class="tab-content starter-profile-tab-content">
                <form
                    id="account-details"
                    class="card tab-pane fade"
                    x-bind:class="{ 'show active': activeTab === 'account-details' }"
                    x-show="activeTab === 'account-details'"
                    x-cloak
                    role="tabpanel"
                    wire:submit="saveAccount"
                >
                    <div class="card-header">
                        <div>
                            <h3 class="card-title">Detail Akun</h3>
                            <div class="text-secondary small mt-1">Perbarui foto, username, nama tampilan, dan email yang digunakan untuk login.</div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="mb-4">
                            <div class="row align-items-center g-3">
                                <div class="col-auto">
                                    <span class="avatar avatar-xl" style="background-image: url({{ $profilePhotoPreviewUrl }})"></span>
                                </div>
                                <div class="col">
                                    <div class="btn-list">
                                        <label class="btn btn-outline-primary mb-0" for="profile-photo-upload">Ganti Foto Profil</label>
                                        <input type="file" id="profile-photo-upload" class="d-none @error('profilePhotoUpload') is-invalid @enderror" wire:model="profilePhotoUpload" accept="image/*">
                                        <button type="button" class="btn btn-label-secondary" data-bs-toggle="modal" data-bs-target="#delete-profile-photo-modal">Hapus Foto Profil</button>
                                    </div>
                                    <div class="text-secondary small mt-2">Gunakan gambar persegi agar foto tampil proporsional.</div>
                                    @error('profilePhotoUpload') <div class="text-danger small mt-2">{{ $message }}</div> @enderror
                                    <div class="text-secondary small mt-2" wire:loading wire:target="profilePhotoUpload">Mengunggah...</div>
                                </div>
                            </div>
                        </div>

                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label" for="profile-username">Username</label>
                                <input type="text" id="profile-username" wire:key="profile-username-{{ $canChangeOwnUsername ? 'editable' : 'locked' }}" class="form-control @error('accountForm.username') is-invalid @enderror" wire:model.defer="accountForm.username" autocomplete="username" autocapitalize="none" spellcheck="false" @readonly(! $canChangeOwnUsername)>
                                @error('accountForm.username') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                <div class="form-text">
                                    @if ($canChangeOwnUsername)
                                        Username hanya dapat Anda ganti satu kali. Pilih dengan teliti.
                                    @elseif ($login->role->isSuperuser())
                                        Username Superuser tidak dapat diubah dari profil.
                                    @else
                                        Kesempatan mengganti username sendiri sudah digunakan. Hubungi Superuser untuk perubahan berikutnya.
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="profile-display-name">Nama Tampilan</label>
                                <input type="text" id="profile-display-name" class="form-control @error('accountForm.name') is-invalid @enderror" wire:model.defer="accountForm.name" autocomplete="name">
                                @error('accountForm.name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="profile-email">Email Login</label>
                                <input type="email" id="profile-email" class="form-control @error('accountForm.email') is-invalid @enderror" wire:model.defer="accountForm.email" autocomplete="email">
                                @error('accountForm.email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                        </div>
                    </div>
                    <div class="card-footer bg-transparent text-end">
                        <button type="submit" class="btn btn-primary">
                            @include('starter.templates.layouts.icon', ['name' => 'check', 'class' => 'me-1'])
                            Simpan Akun
                        </button>
                    </div>
                </form>

                @if ($usesGoogleSecurity)
                <div
                    id="security"
                    class="card tab-pane fade"
                    x-bind:class="{ 'show active': activeTab === 'security' }"
                    x-show="activeTab === 'security'"
                    x-cloak
                    role="tabpanel"
                    wire:key="google-security"
                >
                    @include('starter-shared::components.google-profile-security')
                </div>
                @else
                <form
                    id="security"
                    class="card tab-pane fade"
                    x-bind:class="{ 'show active': activeTab === 'security' }"
                    x-show="activeTab === 'security'"
                    x-cloak
                    role="tabpanel"
                    wire:submit="changePassword"
                    data-starter-password-form
                >
                    <div class="card-header">
                        <div>
                            <h3 class="card-title">Keamanan Akun</h3>
                            <div class="text-secondary small mt-1">Gunakan password unik yang tidak dipakai pada aplikasi lain.</div>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="profile-current-password">Password Saat Ini</label>
                                <div class="input-group input-group-flat starter-password-field" x-data="{ visible: false }">
                                    <input :type="visible ? 'text' : 'password'" type="password" id="profile-current-password" class="form-control @error('passwordForm.current_password') is-invalid @enderror" wire:model.defer="passwordForm.current_password" autocomplete="current-password" @error('passwordForm.current_password') aria-invalid="true" aria-describedby="profile-current-password-error" @enderror>
                                    <span class="input-group-text starter-password-toggle">
                                        <button type="button" class="btn btn-link btn-sm p-0 text-secondary" x-on:click="visible = ! visible" x-bind:aria-pressed="visible" x-bind:aria-label="visible ? 'Sembunyikan Password Saat Ini' : 'Tampilkan Password Saat Ini'">
                                            <span x-show="! visible">@include('starter.templates.layouts.icon', ['name' => 'eye', 'class' => 'icon-sm m-0'])</span>
                                            <span x-show="visible" x-cloak>@include('starter.templates.layouts.icon', ['name' => 'eye-off', 'class' => 'icon-sm m-0'])</span>
                                        </button>
                                    </span>
                                </div>
                                @if ($errors->has('passwordForm.current_password'))
                                    <div id="profile-current-password-error" class="invalid-feedback d-block starter-password-error">
                                        @foreach ($errors->get('passwordForm.current_password') as $message)<div>{{ $message }}</div>@endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="col-12" data-starter-password-guidance>
                                <div class="alert alert-info mb-0 starter-password-guidance" role="note">
                                    <div class="d-flex gap-2">
                                        <span class="alert-icon rounded flex-shrink-0">@include('starter.templates.layouts.icon', ['name' => 'info-circle', 'class' => 'm-0'])</span>
                                        <div>
                                            <div class="fw-semibold starter-guidance-title">Syarat password baru</div>
                                            <div class="small starter-guidance-copy">Minimal 6 karakter serta memiliki huruf besar, huruf kecil, dan angka.</div>
                                            <button type="button" class="btn btn-outline-primary btn-sm mt-2" wire:click="generatePassword" wire:loading.attr="disabled" wire:target="generatePassword">Generate Password Otomatis</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="profile-new-password">Password Baru</label>
                                <div class="input-group input-group-flat starter-password-field" x-data="{ visible: false }">
                                    <input :type="visible ? 'text' : 'password'" type="password" id="profile-new-password" class="form-control @error('passwordForm.password') is-invalid @enderror" wire:model.defer="passwordForm.password" autocomplete="new-password" @error('passwordForm.password') aria-invalid="true" aria-describedby="profile-new-password-error" @enderror>
                                    <span class="input-group-text starter-password-toggle">
                                        <button type="button" class="btn btn-link btn-sm p-0 text-secondary" x-on:click="visible = ! visible" x-bind:aria-pressed="visible" x-bind:aria-label="visible ? 'Sembunyikan Password Baru' : 'Tampilkan Password Baru'">
                                            <span x-show="! visible">@include('starter.templates.layouts.icon', ['name' => 'eye', 'class' => 'icon-sm m-0'])</span>
                                            <span x-show="visible" x-cloak>@include('starter.templates.layouts.icon', ['name' => 'eye-off', 'class' => 'icon-sm m-0'])</span>
                                        </button>
                                    </span>
                                </div>
                                @if ($errors->has('passwordForm.password'))
                                    <div id="profile-new-password-error" class="invalid-feedback d-block starter-password-error">
                                        @foreach ($errors->get('passwordForm.password') as $message)<div>{{ $message }}</div>@endforeach
                                    </div>
                                @endif
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="profile-password-confirmation">Konfirmasi Password Baru</label>
                                <div class="input-group input-group-flat starter-password-field" x-data="{ visible: false }">
                                    <input :type="visible ? 'text' : 'password'" type="password" id="profile-password-confirmation" class="form-control @error('passwordForm.password_confirmation') is-invalid @enderror" wire:model.defer="passwordForm.password_confirmation" autocomplete="new-password" @error('passwordForm.password_confirmation') aria-invalid="true" aria-describedby="profile-password-confirmation-error" @enderror>
                                    <span class="input-group-text starter-password-toggle">
                                        <button type="button" class="btn btn-link btn-sm p-0 text-secondary" x-on:click="visible = ! visible" x-bind:aria-pressed="visible" x-bind:aria-label="visible ? 'Sembunyikan Konfirmasi Password' : 'Tampilkan Konfirmasi Password'">
                                            <span x-show="! visible">@include('starter.templates.layouts.icon', ['name' => 'eye', 'class' => 'icon-sm m-0'])</span>
                                            <span x-show="visible" x-cloak>@include('starter.templates.layouts.icon', ['name' => 'eye-off', 'class' => 'icon-sm m-0'])</span>
                                        </button>
                                    </span>
                                </div>
                                @if ($errors->has('passwordForm.password_confirmation'))
                                    <div id="profile-password-confirmation-error" class="invalid-feedback d-block starter-password-error">
                                        @foreach ($errors->get('passwordForm.password_confirmation') as $message)<div>{{ $message }}</div>@endforeach
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @include('starter-shared::components.two-factor-profile')
                    <div class="card-footer bg-transparent text-end">
                        <button type="submit" class="btn btn-primary">
                            @include('starter.templates.layouts.icon', ['name' => 'lock', 'class' => 'me-1'])
                            Ubah Password
                        </button>
                    </div>
                </form>
                @endif
            </div>
        </div>
    </div>

    @include('starter.templates.components.danger-modal', [
        'id' => 'delete-profile-photo-modal',
        'title' => 'Hapus foto profil?',
        'message' => 'Foto profil saat ini akan diganti dengan foto default.',
        'confirmText' => 'Hapus Foto Profil',
        'confirmAction' => 'resetProfilePhoto',
        'dismissOnConfirm' => true,
    ])
</div>
