<div class="role-access-source access-role-picker" x-data="{ query: '', names: @js($groups->pluck('name')->map(fn ($name) => mb_strtolower($name))->values()) }">
    <fieldset class="role-source-field">
        <legend class="role-source-legend">Cara memilih modul</legend>
        <div class="role-source-options">
            @foreach (['direct' => 'Pilih modul langsung', 'groups' => 'Gunakan grup modul'] as $value => $label)
                <label class="role-source-option">
                    <input type="radio" name="role-access-mode" value="{{ $value }}" wire:model.live="accessMode">
                    <span class="role-source-icon" aria-hidden="true">
                        @include('starter.templates.layouts.icon', ['name' => $value === 'direct' ? 'apps' : 'folders', 'class' => 'icon-sm'])
                    </span>
                    <span>{{ $label }}</span>
                    <span class="role-source-check" aria-hidden="true">@include('starter.templates.layouts.icon', ['name' => 'check', 'class' => 'icon-sm'])</span>
                </label>
            @endforeach
        </div>
    </fieldset>
    @if ($accessMode === 'groups')
        <div class="access-role-body" wire:key="role-group-choices">
            <div class="access-section-title"><strong>Pilih grup modul</strong><span class="access-count" aria-live="polite">{{ count($groupIds) }} dipilih</span></div>
            @if ($groups->isNotEmpty())
                <label class="access-search">
                    @include('starter.templates.layouts.icon', ['name' => 'search', 'class' => 'icon-sm'])
                    <input type="search" class="form-control" aria-label="Cari grup modul" placeholder="Cari grup modul…" x-model="query" @keydown.enter.prevent>
                </label>
                <div class="access-options access-role-options">
                    @foreach ($groups as $group)
                        <div wire:key="choose-group-{{ $group->id }}" x-show="@js(mb_strtolower($group->name)).includes(query.trim().toLowerCase())">
                            @include('starter.settings.group-choice', ['choiceField' => 'groupIds', 'choiceId' => $group->id, 'choiceLabel' => $group->name, 'choiceDetail' => $group->modules_count.' modul'])
                        </div>
                    @endforeach
                    <p x-cloak x-show="query && !names.some(name => name.includes(query.trim().toLowerCase()))" class="access-no-matches text-secondary">Tidak ada grup yang cocok.</p>
                </div>
            @else
                <p class="text-secondary">Belum ada grup modul.</p>
                <a href="{{ route('starter.settings', ['section' => 'modules']) }}#module-groups">Buat grup di Pengaturan Modul</a>
            @endif
            @if ($selectedGroups->isNotEmpty())
                <section class="role-group-details" aria-label="Modul dari grup terpilih">
                    <h4 class="card-title">Modul dari grup terpilih</h4>
                    <div class="role-group-detail-list">
                        @foreach ($selectedGroups as $selectedGroup)
                            <div wire:key="role-group-detail-{{ $selectedGroup->id }}">
                                <strong>{{ $selectedGroup->name }}</strong>
                                @if ($selectedGroup->modules->isNotEmpty())
                                    <ul class="access-module-chips" aria-label="Modul dalam {{ $selectedGroup->name }}">
                                        @foreach ($selectedGroup->modules as $module)
                                            <li>{{ $module->name }}</li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="small text-secondary">Grup ini belum berisi modul.</p>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </section>
            @endif
            @error('groupIds') <div role="alert" class="text-danger small">{{ $message }}</div> @enderror
            @error('groupIds.*') <div role="alert" class="text-danger small">{{ $message }}</div> @enderror
        </div>
    @endif
    @if ($selectedRole && ($accessMode === 'direct' || $groupIds))
        @php
            $previous = $selectedRole->mods->modelKeys();
            $added = $modules->flatten(1)->whereIn('id', array_diff($effectiveIds, $previous))->pluck('name');
            $removed = $modules->flatten(1)->whereIn('id', array_diff($previous, $effectiveIds))->pluck('name');
        @endphp
        @if ($added->isNotEmpty() || $removed->isNotEmpty())
            <div class="mt-3 small" role="status">
                @if ($added->isNotEmpty()) <div><strong>Akses bertambah</strong> · {{ $added->implode(', ') }}</div> @endif
                @if ($removed->isNotEmpty()) <div><strong>Akses dilepas</strong> · {{ $removed->implode(', ') }}</div> @endif
            </div>
        @endif
    @endif
</div>
