{{-- Keep DashCode's semi-dark variant local to the sidebar, including its mobile drawer. --}}
<div class="semiDark" data-starter-brand-surface="dark">
    <style>
        .semiDark .sidebar-wrapper {
            color-scheme: dark;
            scrollbar-color: var(--starter-slate-500) var(--starter-slate-800);
        }
        .semiDark .sidebar-wrapper .starter-submenu-link { color: var(--starter-slate-300); }
        .semiDark .sidebar-wrapper :is(.starter-icon-button, [data-current="true"], details[open] > summary) {
            background: var(--starter-slate-700);
            color: var(--starter-slate-50);
        }
        .semiDark .sidebar-wrapper .sidebar-menu :is(.navItem, .starter-submenu-link):is(:hover, :focus-visible),
        .semiDark .sidebar-wrapper .starter-icon-button:is(:hover, :focus-visible) {
            color: white;
            background: var(--starter-slate-600);
        }
        .semiDark .sidebar-wrapper .starter-submenu-link::before { background: transparent; border-color: currentColor; }
        .semiDark .sidebar-wrapper .starter-submenu-link[data-current="true"]::before { background: currentColor; box-shadow: none; }
    </style>
    @include('starter.templates.layouts.navigation.sidebar', ['horizontal' => false])
</div>
@include('starter.templates.layouts.navigation.header', ['horizontal' => false])
