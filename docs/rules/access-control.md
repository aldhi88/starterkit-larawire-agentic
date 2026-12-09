# Modules, Routes, Menus, and Roles

## Access model

- A role may own many modules. A module authorizes every route whose name belongs to that module; menus are navigation only; each App landing selects the role's initial page. Superuser bypasses module access.
- Every new menu definition explicitly sets boolean `visible`. `false` suppresses that menu and its complete descendant subtree from primary navigation only; it does not revoke module/route access or disable its independent `landing` candidacy. Missing `visible` remains backward-compatible as `true`, and a module with no visible root menus is omitted from the navigation payload.
- If a read-only operator needs a materially different page from an administrator, create a dedicated module, route, and view (for example `employee_view`); do not stack role conditionals onto a full CRUD page.
- Global static capabilities are `can_manage_settings` (Settings, Roles, Users, Company Profile, Security) and `can_view_logs` (Activity Log). They are configured in the role form and stored in `starter_client_roles`; Superuser has both.
- Every App, parent menu, or child menu that visually renders an icon must use an icon whose established active-theme meaning matches the label and destination. Verify the icon key in the active theme's icon registry/adapter and compare the closest existing semantic siblings. Do not ship scaffold placeholders, reuse an unrelated sibling's icon, or choose a vague generic icon when a more precise supported icon exists. In technical specification mode, record the exact approved icon key in the issue so the implementing LLM does not choose one later.

## Mandatory protection

- Every App route uses `auth:web`, `starter.active`, `starter.password-change`, and `starter.lock`; module pages also use `starter.authorize`.
- Every Livewire action validates and authorizes the manipulated data. Hidden menus/buttons are not security. Keep Settings and Activity Log capabilities independent: Settings never implies log visibility. A Settings manager may grant log access only when they already have it; reject forged grants in the service. Non-Superusers cannot manage roles or accounts with global capabilities beyond their own, including role assignment, password/authenticator reset, archive, restore, and permanent deletion. Preauthorize bulk targets before mutations, filter assignable roles, reflect the boundary in controls, audit denials, and persist both capability middleware checks across Livewire updates. Personal notification preferences require only the authenticated account and never grant administrative Settings access.
- Non-superusers cannot see, edit, move, or delete the Superuser role/user. Superuser password cannot be reset through User Management—even by Superuser—and can be changed only through My Profile. Enforce system-account restrictions in both UI and server/service code.

## Synchronization

`starter:sync` maps a module from the second route-name segment: `hr.employee.index` matches module `employee`; `hr.employee-data.index` does not. A developer-initiated database-writing sync must be preceded by `starter:sync <app> --dry-run` and inspection of its plan. Install/reset/App/deploy workflows may invoke their guarded internal sync directly because they already validate source, own rollback, and verify the resulting state; internal flags are never a public shortcut.

## Module labels

Settings managers can edit module names and descriptions. Track each override independently in the metadata row. Sync refreshes fields without overrides from App configuration. Code, App ownership, menu labels, routes, grants and landing choices remain code- or role-managed. Module metadata is synchronized, so the settings grid only offers editing.
