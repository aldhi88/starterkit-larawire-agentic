<div class="access-module-layout"
     x-data="{
        tab: location.hash === '#module-groups' ? 'groups' : (location.hash === '#menu-list' ? 'menus' : 'list'),
        select(value) {
            this.tab = value;
            const hash = '#' + this.$refs[value].getAttribute('aria-controls');
            if (location.hash !== hash) history.pushState(history.state, '', hash);
        },
        step(direction) {
            const tabs = ['list', 'groups', 'menus'];
            this.move(tabs[(tabs.indexOf(this.tab) + direction + tabs.length) % tabs.length]);
        },
        move(value) {
            this.select(value);
            this.$refs[value].focus();
        }
     }"
     @hashchange.window="tab = location.hash === '#module-groups' ? 'groups' : (location.hash === '#menu-list' ? 'menus' : 'list')">
    <aside class="access-module-rail">
        <div class="{{ $navClass }}" role="tablist" aria-label="Pengelolaan modul"
             @keydown.home.prevent="move('list')" @keydown.end.prevent="move('menus')"
             @keydown.arrow-down.prevent="step(1)"
             @keydown.arrow-up.prevent="step(-1)"
             @keydown.arrow-right.prevent="step(1)"
             @keydown.arrow-left.prevent="step(-1)">
            @foreach (['list' => ['Daftar modul', 'apps', 'module-list'], 'groups' => ['Grup modul', 'folders', 'module-groups'], 'menus' => ['Daftar menu', 'menu-2', 'menu-list']] as $value => [$label, $icon, $fragment])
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
                <p class="text-secondary">Pilih aplikasi untuk mengurutkan modul. Buka Aksi → Edit untuk mengatur nama dan deskripsi.</p>
            </div>
            @include('starter-shared::components.module-settings')
        </section>
        <section id="module-groups" role="tabpanel" aria-labelledby="tab-module-groups" x-show="tab === 'groups'" x-cloak>
            <livewire:starter.settings.module-groups key="settings-module-groups" />
        </section>
        <section id="menu-list" role="tabpanel" aria-labelledby="tab-menu-list" x-show="tab === 'menus'" x-cloak>
            <livewire:starter.settings.menu-manager key="settings-menu-manager" />
        </section>
    </div>
</div>
