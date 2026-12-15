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

Settings managers can edit module names and descriptions. Track each override independently in the metadata row. Sync refreshes fields without overrides from App configuration. The two switches independently pin a value or restore its current configuration default. Module codes, App ownership, routes, grants and landing choices remain code- or role-managed. In the module directory, selecting an application enables row reordering. Store the explicit order per application. Unordered applications retain their configured navigation order, and newly synchronized modules follow explicitly ordered modules.

## Module groups

Settings managers can maintain reusable groups under **Pengaturan → Modul → Grup modul**. The adjacent **Daftar modul** tab opens the editable module directory. Roles with no group keep their direct module selection. Assigning one or more groups saves that selection separately and makes the distinct union of the groups effective, including when the union is empty. The role editor keeps the source selector, choices, and selected-group module details together in the module-access panel: **Pilih modul langsung** for direct grants or **Gunakan grup modul** for group grants. Group mode requires at least one group. Saving in direct mode removes group assignments and uses the direct selection shown in the form. The existing role-module pivot continues to expose effective grants to routes, menus, CMS, and project queries. Use the role and group services for writes so the grants, group membership, and per-App landing pages stay consistent.

The upgrade adds four tables without converting existing roles. A group edit previews affected roles and module changes. When a landing ceases to be valid for an App that remains accessible, the manager must select a replacement before saving. Removing an App also removes its landing. A group used by any role, including an archived role, can only be deleted after its assignments are removed. Settings and activity-log capabilities remain role-level.

## Navigation groups

- In Settings → Modul, Daftar modul edits module labels and order, Grup modul manages role grants, and Daftar menu manages presentation. Menu groups are display headings, separate from access groups and parent menus.
- Define optional `menu_groups` on each App as ordered pairs of stable keys and headings. Assign a root menu with `group`. Omitted groups use Menu Utama. Children stay with their parent. Use permanent, module-unique lowercase menu `code` values for new entries, especially when multiple branches or links to the same route are present. Legacy menus can use their route or branch and parent path.
- Persist UI changes as differences in `starter_menu_layouts`. A role inherits the shared App layout, which inherits code defaults. Resolve only authorized modules, hide empty groups and hidden subtrees, and keep the original role landing and route checks. Reset only the selected scope. Never write UI overrides into App configuration or synchronized registry rows.
- On upgrade run `starter:sync` locally and `starter:deploy` in production. Review published navigation overrides with `starter:views-status`. Merge the active theme's vertical and horizontal loops into customized navigation views, preserving local markup.
