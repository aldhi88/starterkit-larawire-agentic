@php
    $sections = [
        'roles' => [
            'label' => 'Roles',
            'description' => 'Atur hak akses module dan halaman awal.',
            'icon' => 'shield-lock',
        ],
        'users' => [
            'label' => 'Users',
            'description' => 'Kelola akun, status, role, dan password.',
            'icon' => 'users',
        ],
        'modules' => [
            'label' => 'Modul',
            'description' => 'Kelola daftar modul aplikasi dan grup akses untuk role.',
            'icon' => 'apps',
        ],
        'company' => [
            'label' => 'Profil Perusahaan',
            'description' => 'Perbarui identitas, kontak, logo aplikasi, dan favicon.',
            'icon' => 'building',
        ],
        'notifications' => [
            'label' => 'Notifikasi',
            'description' => 'Pilih suara notifikasi untuk akun Anda sendiri.',
            'icon' => 'bell',
        ],
        'security' => [
            'label' => 'Keamanan Sistem',
            'description' => 'Atur sesi, lock screen, dan batas percobaan login.',
            'icon' => 'shield-check',
        ],
    ];
    $activeSection = $sections[$section];
@endphp

<div class="dashcode-settings-page">
    <div class="page-header dashcode-settings-header mb-5 flex flex-col gap-3 md:flex-row md:items-center" aria-label="Header halaman" data-starter-region="page-header">
        <div>
            <h2 class="page-title">Pengaturan</h2>
            <div class="text-secondary">Kelola akses, akun user, dan identitas perusahaan dari satu tempat.</div>
        </div>
        <div class="dashcode-settings-audit-note hidden items-center gap-2 text-sm text-slate-500 md:flex">
            @include('starter.templates.layouts.icon', ['name' => 'info-circle', 'class' => 'icon-sm'])
            Perubahan konfigurasi sistem tercatat di audit log.
        </div>
    </div>

    <div class="dashcode-settings-stats" data-starter-region="summary">
        <div class="rounded-[6px] border border-info-500 bg-[#E5F9FF] px-4 py-[18px]">
            <div class="flex items-center gap-4">
                <span class="flex h-12 w-12 flex-none items-center justify-center rounded-full bg-info-700 text-white" aria-hidden="true">
                    @include('starter.templates.layouts.icon', ['name' => 'building'])
                </span>
                <div class="overflow-hidden">
                    <div class="mb-1 text-sm font-medium text-slate-600">Perusahaan</div>
                    <div class="text-truncate text-lg font-medium text-slate-900">{{ $client->name }}</div>
                </div>
            </div>
        </div>
        <div class="rounded-[6px] border border-success-500 bg-[#EDFFE5] px-4 py-[18px]">
            <div class="flex items-center gap-4">
                <span class="flex h-12 w-12 flex-none items-center justify-center rounded-full bg-success-700 text-white" aria-hidden="true">
                    @include('starter.templates.layouts.icon', ['name' => 'shield-lock'])
                </span>
                <div class="overflow-hidden">
                    <div class="mb-1 text-sm font-medium text-slate-600">Role</div>
                    <div class="text-lg font-medium text-slate-900">{{ \Aldhi88\StarterKit\Support\Starter\StarterNumber::decimal($roleCount) }} role terdaftar</div>
                </div>
            </div>
        </div>
        <div class="rounded-[6px] border border-warning-500 bg-[#FFEDE5] px-4 py-[18px]">
            <div class="flex items-center gap-4">
                <span class="flex h-12 w-12 flex-none items-center justify-center rounded-full bg-warning-700 text-white" aria-hidden="true">
                    @include('starter.templates.layouts.icon', ['name' => 'users'])
                </span>
                <div class="overflow-hidden">
                    <div class="mb-1 text-sm font-medium text-slate-600">User</div>
                    <div class="text-lg font-medium text-slate-900">{{ \Aldhi88\StarterKit\Support\Starter\StarterNumber::decimal($userCount) }} akun dikelola</div>
                </div>
            </div>
        </div>
        <div class="rounded-[6px] border border-primary-500 bg-[#EAE5FF] px-4 py-[18px]">
            <div class="flex items-center gap-4">
                <span class="flex h-12 w-12 flex-none items-center justify-center rounded-full bg-primary-700 text-white" aria-hidden="true">
                    @include('starter.templates.layouts.icon', ['name' => 'apps'])
                </span>
                <div class="overflow-hidden">
                    <div class="mb-1 text-sm font-medium text-slate-600">Total Aplikasi</div>
                    <div class="text-lg font-medium text-slate-900">{{ \Aldhi88\StarterKit\Support\Starter\StarterNumber::decimal($appCount) }} aplikasi tersedia</div>
                </div>
            </div>
        </div>
    </div>

    <div class="card dashcode-settings-panel">
        <div class="card-header" data-starter-region="section-navigation">
            <ul class="nav nav-tabs card-header-tabs flex-wrap mw-100">
                @foreach ($sections as $sectionKey => $sectionItem)
                    <li class="nav-item">
                        <a href="{{ route('starter.settings', ['section' => $sectionKey]) }}"
                           class="nav-link inline-flex items-center gap-2 whitespace-nowrap {{ $section === $sectionKey ? 'active font-bold' : 'text-secondary' }}"
                           @if ($section === $sectionKey) aria-current="page" @endif
                           data-starter-navigate>
                            @include('starter.templates.layouts.icon', ['name' => $sectionItem['icon'], 'class' => 'icon'])
                            {{ $sectionItem['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>
        @if ($section !== 'modules')
            <div class="card-body border-bottom p-6" data-starter-region="section-header">
                <div class="flex flex-col items-start justify-between gap-4 md:flex-row">
                    <div>
                        <h3 class="card-title mb-1">{{ $activeSection['label'] }}</h3>
                        <p class="text-secondary mb-0">{{ $activeSection['description'] }}</p>
                    </div>
                    @if ($section === 'roles')
                        <a href="{{ route('starter.settings.roles.create') }}" class="btn btn-primary inline-flex items-center justify-center gap-2" data-starter-navigate>
                            @include('starter.templates.layouts.icon', ['name' => 'file-plus'])
                            <span>Tambah Role</span>
                        </a>
                    @elseif ($section === 'users')
                        <a href="{{ route('starter.user-management.users.create') }}" class="btn btn-primary inline-flex items-center justify-center gap-2" data-starter-navigate>
                            @include('starter.templates.layouts.icon', ['name' => 'user-plus'])
                            <span>Tambah User</span>
                        </a>
                    @endif
                </div>
            </div>
        @endif

        <div data-starter-region="section-content" style="--starter-access-accent: var(--starter-primary);">
            @if ($section === 'roles')
                <livewire:starter.user-management.roles :embedded="true" key="settings-roles" />
            @elseif ($section === 'users')
                <livewire:starter.user-management.users :embedded="true" key="settings-users" />
            @elseif ($section === 'modules')
                @include('starter-shared::components.module-tabs', ['navClass' => 'dashcode-profile-nav', 'tabClass' => 'dashcode-profile-nav-item'])
            @elseif ($section === 'company')
                <livewire:starter.settings.client-profile :embedded="true" key="settings-company" />
            @elseif ($section === 'notifications')
                <livewire:starter.settings.notification-settings :embedded="true" key="settings-notifications" />
            @else
                <livewire:starter.settings.security-settings :embedded="true" key="settings-security" />
            @endif
        </div>
    </div>
</div>
