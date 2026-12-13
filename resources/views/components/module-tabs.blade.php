<div class="access-module-layout"
     x-data="{
        tab: location.hash === '#module-groups' ? 'groups' : 'list',
        select(value) {
            this.tab = value;
            const hash = value === 'groups' ? '#module-groups' : '#module-list';
            if (location.hash !== hash) history.pushState(history.state, '', hash);
        },
        move(value) {
            this.select(value);
            this.$refs[value].focus();
        }
     }"
     @hashchange.window="tab = location.hash === '#module-groups' ? 'groups' : 'list'">
    <aside class="access-module-rail">
        <div class="{{ $navClass }}" role="tablist" aria-label="Pengelolaan modul"
             @keydown.home.prevent="move('list')" @keydown.end.prevent="move('groups')"
             @keydown.arrow-down.prevent="move(tab === 'list' ? 'groups' : 'list')"
             @keydown.arrow-up.prevent="move(tab === 'list' ? 'groups' : 'list')"
             @keydown.arrow-right.prevent="move(tab === 'list' ? 'groups' : 'list')"
             @keydown.arrow-left.prevent="move(tab === 'list' ? 'groups' : 'list')">
            @foreach (['list' => ['Daftar modul', 'apps', 'module-list'], 'groups' => ['Grup modul', 'folders', 'module-groups']] as $value => [$label, $icon, $fragment])
                <a class="{{ $tabClass }} access-module-tab" x-ref="{{ $value }}" role="tab" id="tab-{{ $fragment }}"
                   href="#{{ $fragment }}" aria-controls="{{ $fragment }}" :class="{ active: tab === '{{ $value }}' }"
                   :aria-selected="tab === '{{ $value }}'" :tabindex="tab === '{{ $value }}' ? 0 : -1"
                   @click.prevent="select('{{ $value }}')" @keydown.space.prevent="select('{{ $value }}')">
                    @include('starter.templates.layouts.icon', ['name' => $icon, 'class' => 'icon-sm'])
                    {{ $label }}
                </a>
            @endforeach
        </div>
    </aside>
    <div class="access-module-panes">
        <section id="module-list" role="tabpanel" aria-labelledby="tab-module-list" x-show="tab === 'list'" x-cloak class="access-module-list">
            <div class="access-page-heading">
                <h3 class="card-title">Daftar modul</h3>
                <p class="text-secondary">Pilih aplikasi di tabel untuk mengatur urutan modulnya.</p>
            </div>
            @include('starter-shared::components.module-settings')
        </section>
        <section id="module-groups" role="tabpanel" aria-labelledby="tab-module-groups" x-show="tab === 'groups'" x-cloak>
            <livewire:starter.settings.module-groups key="settings-module-groups" />
        </section>
    </div>
</div>
