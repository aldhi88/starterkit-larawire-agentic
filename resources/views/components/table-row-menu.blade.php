@php
    $themeKey = \Aldhi88\StarterKit\Support\Starter\StarterTheme::key();
    $dashcode = $themeKey === 'dashcode';
    $menuClass = match ($themeKey) {
        'dashcode' => 'dashcode-table-dropdown dashcode-row-dropdown',
        'vuexy' => 'dropdown-menu starter-floating-row-menu',
        default => 'dropdown-menu',
    };
@endphp
<div @class(['starter-row-action', 'dashcode-row-action' => $dashcode])
     x-data="{
        open: false, top: 0, left: 0,
        positionMenu() {
            if (!this.open || !this.$refs.trigger) return;
            const rect = this.$refs.trigger.getBoundingClientRect();
            const menu = this.$refs.menu;
            this.left = Math.max(8, Math.min(rect.left, innerWidth - menu.offsetWidth - 8));
            this.top = rect.bottom + menu.offsetHeight + 12 <= innerHeight
                ? rect.bottom + 4
                : Math.max(8, rect.top - menu.offsetHeight - 4);
        },
        focusItem(step) {
            const items = [...this.$refs.menu.querySelectorAll('[role=menuitem]:not(:disabled)')];
            if (!items.length) return;
            const index = items.indexOf(document.activeElement);
            const next = index < 0 ? (step > 0 ? 0 : items.length - 1) : (index + step + items.length) % items.length;
            items[next].focus({ preventScroll: true });
        },
        toggle(keyboard = false) {
            this.open = !this.open;
            if (!this.open) return;
            this.$nextTick(() => {
                if (!this.open) return;
                this.positionMenu();
                if (keyboard) this.focusItem(1);
            });
        }
     }"
     @keydown.escape.window="if (open) { open = false; $refs.trigger.focus() }"
     @scroll.window.capture="if (open) positionMenu()"
     @scrollend.window.capture="if (open) {
         const rect = $refs.trigger.getBoundingClientRect();
         if (rect.bottom <= 0 || rect.top >= innerHeight || rect.right <= 0 || rect.left >= innerWidth) open = false;
     }" @resize.window="open = false">
    <button type="button" x-ref="trigger" class="{{ $dashcode ? 'dashcode-table-action' : 'btn btn-action border-0' }}"
            @click="toggle($event.detail === 0)" @keydown.down.prevent="open ? focusItem(1) : toggle(true)" aria-label="Aksi" aria-haspopup="menu" :aria-expanded="open.toString()">
        @include('starter.templates.layouts.icon', ['name' => 'dots-vertical', 'class' => $dashcode ? '' : 'icon'])
    </button>
    <template x-teleport="body">
        <ul x-ref="menu" class="{{ $menuClass }} starter-row-menu" role="menu"
            :class="{ 'show': open }" x-show="open" x-cloak :style="{ top: top + 'px', left: left + 'px' }"
            @keydown.tab="open = false; $refs.trigger.focus()"
            @keydown.down.prevent="focusItem(1)" @keydown.up.prevent="focusItem(-1)"
            @click.outside="if (!$refs.trigger.contains($event.target)) open = false" @click="open = false">
            {{ $slot }}
        </ul>
    </template>
</div>
