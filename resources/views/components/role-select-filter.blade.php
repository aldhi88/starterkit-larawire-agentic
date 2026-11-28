@php
    $adapter = new (\Aldhi88\StarterKit\Support\Starter\StarterTheme::powerGridTheme());
@endphp
<div x-id="['role-filter-panel']" x-data="{
    field: @js($field), open: false, query: '', options: [], page: 0,
    more: false, loading: false, failed: false, revision: 0, timer: null,
    get selected() { return this.$wire.$get('filters.select.' + this.field) || ''; },
    reset() {
        clearTimeout(this.timer);
        this.revision++;
        this.page = 0;
        this.options = [];
        this.more = this.failed = false;
        this.loading = true;
    },
    async load() {
        const revision = this.revision;
        this.loading = true;
        this.failed = false;
        try {
            const result = await this.$wire.roleFilterOptions(this.query, this.page + 1);
            if (revision !== this.revision) return;
            this.options.push(...result.options);
            this.more = result.hasMore;
            this.page++;
        } catch {
            if (revision === this.revision) this.failed = true;
        } finally {
            if (revision === this.revision) this.loading = false;
        }
    },
    search(value) {
        this.query = value;
        this.reset();
        this.timer = setTimeout(() => this.load(), 300);
    },
    show() {
        this.query = '';
        this.reset();
        this.position();
        this.load();
    },
    position() {
        if (!this.open) return;
        const box = this.$refs.trigger.getBoundingClientRect();
        const width = Math.min(Math.max(220, box.width), innerWidth - 16);
        const panel = this.$refs.panel.style;
        panel.width = width + 'px';
        panel.left = Math.max(8, Math.min(box.left, innerWidth - width - 8)) + 'px';
        const above = innerHeight - box.bottom < Math.min(300, box.top);
        panel.top = above ? 'auto' : box.bottom + 'px';
        panel.bottom = above ? innerHeight - box.top + 'px' : 'auto';
    },
    choose(name) {
        this.$refs.panel.hidePopover();
        this.$refs.trigger.focus();
        this.$wire.chooseRoleFilter(name);
    },
    destroy() { clearTimeout(this.timer); }
}" @resize.window="position()" @scroll.window.capture="position()">
    <button type="button" class="{{ $adapter->filterSelect()['select'] }} starter-role-filter-trigger"
        x-ref="trigger" :aria-label="'Filter role, ' + (selected || 'Semua role')" :aria-expanded="open"
        :popovertarget="$id('role-filter-panel')" x-text="selected || 'Semua role'">Semua role</button>
    <div popover="auto" :id="$id('role-filter-panel')" x-ref="panel" class="starter-role-filter-panel"
        @beforetoggle="open = $event.newState === 'open'; if (open) show(); else { clearTimeout(timer); revision++; }">
        <input autofocus type="search" class="{{ $adapter->filterInputText()['input'] }}" x-ref="search"
            :value="query" @input="search($event.target.value)" aria-label="Cari role" placeholder="Cari role…">
        <div class="starter-role-filter-options">
            <button type="button" @click="choose('')">Semua role</button>
            <template x-for="name in options" :key="name">
                <button type="button" :aria-pressed="selected === name" @click="choose(name)" x-text="name"></button>
            </template>
            <span role="status" x-show="loading">Memuat role…</span>
            <span x-show="!loading && !failed && !options.length">Tidak ada role.</span>
            <button type="button" x-show="!loading && (more || failed)" @click="load()"
                x-text="failed ? 'Coba lagi' : 'Tampilkan lagi'"></button>
        </div>
    </div>
</div>
