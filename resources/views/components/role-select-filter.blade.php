@php
    $statusFilter = $field === 'starter_client_logins.status';
    $label = $statusFilter ? 'Status' : 'Role';
    $choices = $statusFilter ? ['active' => 'Aktif', 'inactive' => 'Nonaktif', 'locked' => 'Terkunci'] : [];
@endphp
<div x-id="['role-filter-panel']" x-data="{
    field: @js($field), open: false, query: '', options: [], page: 0,
    more: false, loading: false, failed: false, revision: 0, timer: null,
    label: @js($label), choices: @js($choices), draft: [],
    get selected() { return this.$wire.filters[@js(\PowerComponents\Turbine\Support\FilterBag::bagKey($column, $field))]?.value || []; },
    get caption() {
        if (!this.selected.length) return 'Semua ' + this.label.toLowerCase();
        if (this.selected.length === 1) return this.label === 'Status' ? this.choices[this.selected[0]] : this.selected[0];
        return this.selected.length + ' ' + this.label.toLowerCase() + ' dipilih';
    },
    reset() {
        clearTimeout(this.timer);
        this.revision++;
        this.page = 0;
        this.options = [];
        this.more = this.failed = false;
        this.loading = true;
    },
    async load() {
        if (this.label === 'Status') {
            this.options = Object.keys(this.choices);
            this.loading = false;
            return;
        }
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
        this.draft = [...this.selected];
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
    apply() {
        this.$refs.panel.hidePopover();
        this.$refs.trigger.focus();
        this.$wire.multiSelectChanged(this.field, this.label, [...this.draft]);
    },
    destroy() { clearTimeout(this.timer); }
}" @resize.window="position()" @scroll.window.capture="position()">
    <button type="button" class="{{ theme('filter.select.select') }} starter-role-filter-trigger"
        x-ref="trigger" :aria-label="'Filter ' + label + ', ' + caption" :aria-expanded="open"
        :popovertarget="$id('role-filter-panel')" x-text="caption">Semua {{ strtolower($label) }}</button>
    <div popover="auto" :id="$id('role-filter-panel')" x-ref="panel" class="starter-role-filter-panel"
        @beforetoggle="open = $event.newState === 'open'; if (open) show(); else { clearTimeout(timer); revision++; }">
        @unless ($statusFilter)
            <input autofocus type="search" class="{{ theme('filter.input_text.input') }}" x-ref="search"
                :value="query" @input="search($event.target.value)" aria-label="Cari role" placeholder="Cari role…">
        @endunless
        <div class="starter-role-filter-options">
            <template x-for="name in options" :key="name">
                <label>
                    <input type="checkbox" :value="name" x-model="draft">
                    <span x-text="label === 'Status' ? choices[name] : name"></span>
                </label>
            </template>
            <span role="status" x-show="loading">Memuat…</span>
            <span x-show="!loading && !failed && !options.length">Tidak ada role.</span>
            <button type="button" x-show="!loading && (more || failed)" @click="load()"
                x-text="failed ? 'Coba lagi' : 'Tampilkan lagi'"></button>
        </div>
        <div class="starter-settings-actions">
            <button type="button" class="btn btn-link btn-sm" @click="draft = []; apply()">Reset</button>
            <button type="button" class="btn btn-primary btn-sm" @click="apply()"
                x-text="draft.length ? 'Terapkan (' + draft.length + ')' : 'Terapkan'"></button>
        </div>
    </div>
</div>
