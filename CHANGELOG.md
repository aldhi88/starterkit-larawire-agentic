# Changelog

All notable changes to this project will be documented in this file. The format
follows Keep a Changelog and releases follow Semantic Versioning.

## [Unreleased]

## [2.1.6] - 2026-12-24

### Fixed

- DashCode now uses its semi-dark sidebar for vertical navigation on desktop and mobile, and Tabler uses its native dark surface instead of the previous fixed color. Vuexy retains its native semi-dark menu. The header, workspace and horizontal menus retain their existing colors.
- Improved bundled logo contrast on dark vertical sidebars without recoloring uploaded company logos.

### Upgrade

- Run `composer update aldhi88/starterkit-larawire-agentic`, `php artisan starter:sync` and `php artisan starter:views-status`. Merge any DashCode or Tabler override of `templates/layouts/navigation/vertical.blade.php` to pick up the sidebar changes.
- No new migration or environment settings. Deploy the tested lockfile with `php artisan starter:deploy`. To roll back, restore the v2.1.5 lockfile, matching assets and vertical view.

## [2.1.5] - 2026-12-24

### Fixed

- Activity logs, last login and CMS filters use Indonesian calendars, local date formatting and the active dashboard font. Time filters use a 24-hour clock. CMS day filters omit time controls. Incomplete ranges revert to the last applied selection.
- CMS filters and bulk selections respect the displayed WIB day on hosts using a different timezone.
- The account menu always offers manual screen locking. Disabling the idle timer no longer releases a locked session.
- CMS uses PowerGrid's built-in selection reset to avoid a method conflict.

### Security

- Require PowerGrid ^7.5.1 and rebuild its frontend assets. Update the development lock to Turbine 0.17.4 and CommonMark 2.11.2.

### Upgrade

- Run `composer update aldhi88/starterkit-larawire-agentic power-components/livewire-powergrid league/commonmark -w`, then `php artisan starter:sync` and `php artisan starter:views-status`. Merge changes to `templates/layouts/account-menu.blade.php` and `settings/security-settings.blade.php` in published views. Reload dashboard tabs to pick up the new assets.
- No new migration or environment settings. Deploy the tested lockfile with `php artisan starter:deploy`. To roll back, restore the v2.1.4 lockfile, views and matching assets.

## [2.1.4] - 2026-12-20

### Changed

- AI guidance now prioritizes input error prevention, including year selection, local Flatpickr calendars, and masks that preserve valid identifier formats and leading zeros.
- Users, roles, modules, activity logs and CMS tables start at 20 rows per page. Full pages share a fixed frame for 20 standard rows. Short results collapse naturally. Larger pages and long values scroll inside the frame.

### Upgrade

- Run `composer update aldhi88/starterkit-larawire-agentic` and `php artisan starter:sync` locally. Review any custom table sizing and explicit page sizes. Deploy the tested lockfile with `php artisan starter:deploy`. No new migration or environment changes are required.
- To roll back, restore the v2.1.3 lockfile and matching assets.

## [2.1.3] - 2026-12-20

### Fixed

- Profile security in DashCode, Tabler and Vuexy now directs Google sessions and linked accounts without a local password to Google Account security. Local sign-in retains the password form. Mandatory password changes, OTP and authenticator checks are preserved.

### Changed

- Host AI guidance defaults to loading local assets individually through Blade. Bundlers require an explicit request. Updated the repository's locked Guzzle and PSR-7 dependencies.

### Upgrade

- Run `composer update aldhi88/starterkit-larawire-agentic`, `php artisan starter:sync` and `php artisan starter:views-status` locally. Merge the new security panel into any published `profile/edit-my-profile.blade.php`. Sign in again with Google to refresh existing sessions.
- Deploy the tested lockfile and views with `php artisan starter:deploy`. No database or environment changes are required. To roll back, restore the v2.1.2 lockfile and matching views.

## [2.1.2] - 2026-12-16

### Changed

- Replaced the built-in notification effects with Kaca Ganda (default), Sinyal and Bambu. Each is a one-second, 48 kHz mono WAV. The existing keys `chime`, `bell` and `gentle` retain their respective slots. Private uploads are unchanged.

### Upgrade

- Run `composer update aldhi88/starterkit-larawire-agentic` and `php artisan starter:sync` locally to publish the renamed WAV files. Deploy the tested lockfile with `php artisan starter:deploy`. No migration or environment change is required.
- To roll back, restore the v2.1.1 lockfile and its matching assets.

## [2.1.1] - 2026-12-16

### Changed

- Replaced the three generated notification tones with local sub-second WAV effects. Ting tong, Pop embun and Petik lembut reuse the existing preference keys. Personal uploads remain private.
- Updated the package development lockfile to Symfony 7.4.27 for seven components flagged by Composer audit. Host applications use their own lockfiles.

### Fixed

- Module tabs now leave the full panel width for module descriptions, group cards and menu rows. Compact code filters, taller scrolling areas and sticky module headings make long lists easier to scan.
- Kept hidden module checkboxes inside the scrolling picker so the DashCode role form no longer extends beyond its footer on mobile.

### Upgrade

- Run `composer update aldhi88/starterkit-larawire-agentic` and `php artisan starter:sync` locally. Ship the player and WAV assets together. Check the host with `composer audit --locked` and update affected dependencies separately as needed. No database migration or environment change is required.
- Deploy the tested lockfile with `php artisan starter:deploy`. For rollback, restore the v2.1.0 lockfile and republish its matching runtime assets.

## [2.1.0] - 2026-12-15

### Added

- Settings managers can organize navigation for an application or for an individual role in **Pengaturan → Modul → Daftar menu**. Group headings, ordering, display labels, icons and visibility can be customized independently of route access.
- Drag groups, menus and sibling submenus, review the draft, and save or discard changes. Resetting a role restores the shared layout. Resetting the shared layout restores code defaults.
- Module name and description overrides can be switched on or off independently.

### Fixed

- Restored 14 px table text with 20 px line height in DashCode. Aligned selection controls, numeric ranges, filter heights, and mobile return links across all three themes.

### Upgrade

- Update the package and run `php artisan starter:sync` locally. The additive migration creates `starter_menu_layouts` for presentation overrides. Existing menu configuration works without new environment settings. For new definitions, optional `menu_groups`, root `group` and stable menu `code` keys are described in the README.
- Run `php artisan starter:views-status` and merge changed navigation loops into customized Blade views. Deploy the tested lockfile with `php artisan starter:deploy`. To roll back, restore the v2.0.1 lockfile and matching views and rebuild the assets with that version. The additional table can remain in place.

## [2.0.1] - 2026-12-13

### Fixed

- Drag a module by its row or six-dot grip after selecting an application. Row actions and keyboard reordering remain available.

- Reopening the module directory from Settings shows all applications. Reloading a filtered URL preserves the selected filters.
- PowerGrid displays Indonesian filter labels and consistent table spacing across DashCode, Tabler and Vuexy.
- Page titles reserve their action area for a single `Kembali` link, which returns to the previous browser entry or a contextual destination on a direct visit. Role, user and CMS forms provide a single sticky save button. Create and media actions sit with the lists they affect.

### Upgrade

- For an existing 2.0.x installation, run `composer update aldhi88/starterkit-larawire-agentic`, then `php artisan starter:sync`. This patch requires no database migration or environment change.
- Run `php artisan starter:views-status` and merge updated defaults into any published custom views. To roll back, restore the host's tested v2.0.0 lockfile and matching view overrides, then reinstall dependencies and sync assets.

## [2.0.0] - 2026-12-13

### Added

- Settings managers can create reusable module groups and assign them when
  creating or editing roles. Existing direct module assignments continue to work.
- The module directory filters by application and supports drag-and-drop
  ordering with keyboard and row-menu alternatives. The four group tables and
  nullable module order column are additive. Existing applications retain their
  configured navigation order until a manager saves a custom order.
- Authorized settings managers can set a temporary password and reset an
  eligible account without email delivery. The user must change it at next login.

### Changed

- Migrated tables in DashCode, Tabler and Vuexy to PowerGrid 7 and packaged the Tailwind table assets. The three dashboard shells and their navigation layouts remain available.
- DashCode, Tabler, and Vuexy share the module directory and group tabs, role
  access selector, two-line landing page choices, and updated form spacing.
- Role and user tables support selecting multiple roles in the filter.

### Upgrade

- Run `composer require "aldhi88/starterkit-larawire-agentic:^2.0" --with-all-dependencies` and `php artisan starter:sync` locally, then check `php artisan starter:views-status` for customized settings and role views. Deploy the tested host lockfile with `php artisan starter:deploy`.
- The two additive migrations create four module-group tables and add nullable `display_order` to `starter_app_mods`. Existing role assignments and module ordering continue to work. Keep the existing theme, layout, and environment settings.
- Applications with custom PowerGrid 6 tables, theme adapters, published filters or overridden dashboard layouts must review the v2 upgrade steps in the README.
- PowerGrid 7 starts a new session for saved table filters and sorting. Users can select those preferences again after upgrading.
- To roll back, restore the application's tested v1.16.0 release and lockfile together. Preserve the added tables and column so group definitions and custom ordering remain available.

## [1.16.0] - 2026-12-09

### Added

- Settings managers can search modules and edit their names and descriptions.
  Sync preserves each customized field independently. The migration adds
  `custom_name` and `custom_desc` flags to `starter_app_mods`.

### Fixed

- Use a shared theme-aware row menu for modules, users, roles and activity logs,
  including keyboard navigation and positioning outside the table scroll area.
- Align search icons, responsive filters, settings tabs, summary cards and form
  spacing across DashCode, Tabler and Vuexy.

### Upgrade

- Run Composer update and `php artisan starter:sync` locally. Review published
  overrides with `php artisan starter:views-status`. No new environment settings.

## [1.15.2] - 2026-11-30

### Fixed

- Wrap long descriptions, including unbroken words, in the Settings role table
  across DashCode, Tabler, and Vuexy.

## [1.15.1] - 2026-11-28

### Fixed

- Expose the selected role in the filter button’s accessible name and associate
  the button with its native popover on the Users and Roles tables in every theme.

## [1.15.0] - 2026-11-28

### Changed

- Choose an exact role from a searchable dropdown in the Settings role and
  user tables across all three themes. Opening the dropdown loads up to 20
  names. Search and “Tampilkan lagi” fetch further results from the server.
- The two tables start with fresh filter and sort preferences on upgrade so
  an old text filter cannot silently narrow the new selection.

## [1.14.1] - 2026-11-28

### Fixed

- Search the Role columns in Settings role and user tables by typing, with
  server-side filtering instead of loading every role into a select menu.
- Refresh locked Symfony and related dependencies to resolve security advisories
  found during release verification.

## [1.14.0] - 2026-11-18

### Added

- Offer optional Google login in Tabler, Dashcode, and Vuexy. The first sign-in
  links a verified Google identity after local authentication with the same
  email. Existing OTP and authenticator requirements apply.
- Store the Google subject hash in a nullable, unique column on
  `starter_client_logins`. Google login defaults to off.

### Upgrade

- Update the Composer package and run `php artisan starter:sync` locally.
  Commit the generated migration and lockfile, then use `php artisan starter:deploy`
  in production. Hosts with a published login view can merge the Google button
  from the active theme.
- To enable Google login, configure `GOOGLE_CLIENT_ID`, `GOOGLE_CLIENT_SECRET`
  and `STARTER_LOGIN_GOOGLE_ENABLED=true`, and register the main domain's
  `/auth/google/callback` in Google Cloud.

## [1.13.2] - 2026-11-17

### Fixed

- Make long activity details scroll within the dialog on all three themes. Show
  the action, actor, time, and plain-language steps before optional field
  comparisons and technical references. Historical audit data remains intact.

## [1.13.1] - 2026-11-17

### Fixed

- Wrap long activity summaries, including unbroken identifiers, in Tabler,
  Dashcode, and Vuexy. Click a log row, activate its summary with the keyboard,
  or choose “Lihat Detail” from its action menu to inspect the same activity.

## [1.13.0] - 2026-11-16

### Added

- Add configurable activity-log labels and aggregation of repeated successful reads.
  The default aggregation window is zero. An additive core migration adds the
  access fingerprint, count, and last-access timestamp.
- Author single-item and collection Cards, map menus to published content and
  categories, copy permalinks, and moderate or reply to visitor comments.
- Use consistent primary, return, and confirmation actions across Tabler, Dashcode,
  and Vuexy. The CMS stays optional in both new and existing applications.

### Upgrade

- Run `composer update aldhi88/starterkit-larawire-agentic` and
  `php artisan starter:sync` locally. Existing CMS hosts receive additive
  migrations for Card presets and comment replies. Commit generated migrations
  and the host lockfile, then run `php artisan starter:deploy` in production.
- Existing hosts can enable CMS with `php artisan starter:cms`; use `--dry-run`
  to preview. Activation checks table-name conflicts, preserves existing registry
  entries, and runs only package-owned CMS migrations.
- Existing CMS read repositories remain compatible. Custom readers can implement
  `CmsContentLookupInterface` to support Card lookup by ID and menu targets.
  No new environment variables are required.

## [1.12.0] - 2026-10-27

### Added

- Add an optional, package-maintained CMS with dashboard, posts, pages, reusable
  Cards, hierarchical categories, private media and galleries, menus, and
  moderated comments across DashCode, Tabler, and Vuexy.
- Add the additive `starter:cms` activation workflow for existing local hosts,
  including dry-run collision checks, host-owned App registry/routes/migrations,
  rollback-safe publication, and production deployment support.
- Add a documented public reader contract, safe rich-content rendering, private
  media delivery, local Quill and SortableJS runtimes, and CMS browser/feature
  coverage.

### Changed

- Extend the install wizard with an explicit CMS opt-in while preserving the
  requested first dashboard App and the existing root landing page.
- Include CMS-owned source, tables, uploads, and registry state in guarded
  synchronization, deployment, snapshots, and destructive local reset scope.

### Security

- Sanitize rich HTML with `symfony/html-sanitizer`, restrict media to validated
  image/PDF uploads and non-sequential delivery identifiers, and enforce the
  existing module authorization, actor ownership, and audit contracts on CMS
  reads and mutations.

### Upgrade notes

- This release adds the `symfony/html-sanitizer` runtime dependency but no new
  environment variables. Existing hosts remain unchanged until CMS is activated
  locally with `php artisan starter:cms`; production then receives the reviewed
  host source and runs `php artisan starter:deploy`.

## [1.11.3] - 2026-10-26

### Fixed

- Give DashCode and Vuexy the same compact notification sound workflow already
  available in Tabler: choose a built-in tone, preview it beside the selector,
  or choose a private audio upload and save through one action. Each view keeps
  its own theme controls and responsive layout.
- Center Vuexy role and confirmation dialogs and use its native backdrop for
  image cropping. Match the image-crop backdrop to DashCode's own modal style.

### Upgrade notes

- No new migrations, environment values, or dependencies. Update the package,
  run `php artisan starter:sync` locally to publish the revised assets,
  then use `php artisan starter:deploy` in production. CMS work remains outside
  this release.

## [1.11.2] - 2026-10-26

### Changed

- Make all three built-in notification tones clearer and more prominent. Saved
  sound choices keep their existing keys; the default uses a distinct three-note
  pattern. The Tabler notification setting now keeps preview and upload beside
  the sound selector and saves through one action.
- Center Tabler account, role, activity, and image-crop dialogs with consistent
  modal spacing and backdrop. Requests made inside a dialog show its local busy
  state without covering the page.
- Keep the Tabler runtime script loaded once during Livewire navigation.

### Security

- Record denied module-route access in the security audit log.

### Upgrade notes

- No new migrations, environment values, or dependencies. Update the package
  and run `php artisan starter:sync`. Production continues with
  `php artisan starter:deploy`.

## [1.11.1] - 2026-10-24

### Changed

- Replace the duplicate account-menu notification shortcut with one Pengaturan
  entry across DashCode, Tabler, and Vuexy. Settings managers continue to the
  full Settings area, while ordinary users reach only their personal notification
  preferences.
- Document the single-entry account-menu contract without changing routes,
  authorization, middleware, schema, migrations, dependencies, or environment
  configuration.

### Fixed

- Preserve independent Settings and Activity Log capabilities when rendering
  each theme's account menu, including users who may view logs but cannot manage
  Settings.

## [1.11.0] - 2026-10-24

### Added

- Add one private per-user MP3 or WAV notification sound upload up to 5 MB,
  stored under a generated owned path and served only through an authenticated
  same-user, no-store route.
- Add an idempotent nullable `starter_client_logins.notification_sound_path`
  migration and independent upload, preview, replace, and selection flows for
  DashCode, Tabler, and Vuexy.

### Changed

- Make the built-in two-note default chime clearer and louder while keeping its
  duration near 2.2 seconds and retaining browser-initiated playback rules.
- Improve notification upload proportions, Indonesian validation labels, native
  account-menu classes, and real bell icons across all supported themes.

### Fixed

- Close the missing DashCode role-action Blade conditional that caused the
  Settings Roles view to fail compilation.
- Clean up replaced or rollback-failed private audio files and keep saved sound
  selection isolated to the authenticated account.

## [1.10.0] - 2026-10-24

### Added

- Add personal notification audio preferences, three local sound choices,
  preview/save/reset controls, and a two-note default chime lasting 2.4 seconds.
- Add an idempotent nullable `starter_client_logins.notification_sound` migration.
- Add shared Oklab brand-tone generation and feedback tokens, with per-theme
  native status seeds and a mandatory contract for future theme adapters.

### Fixed

- Separate Settings and Activity Log authority at routes, Livewire updates and
  user/role mutations; prevent actors from granting or taking over log access
  beyond their own authority, including forged and mixed bulk requests.
- Balance alert, soft badge and toast surfaces/ink in branded light/dark modes;
  support primary/secondary alerts and readable button hover/outline states
  across white, black, pale and saturated brand colors. Preserve native semantic
  button colors and exact primary/secondary solid fills.
- Use native error illustrations on Vuexy/DashCode and brand-aware standalone
  error/maintenance styles across all themes; correct Tabler recovery icon and
  DashCode unbranded secondary/danger alert styling.

### Security

- Require Laravel 13.30 or later in the 13.x series, excluding the known
  TokenGuard, relationship-inclusion and debug-page advisories on older releases.
- Require Livewire 4.4.8 or later in the 4.x series to include the fix for
  authorization advisory GHSA-mhf7-xp6r-6qrc.

### Upgrade notes

- No new environment settings. Continue using the same three `STARTER_BRAND_*`
  values. Update the package, run `starter:sync` locally, review preserved view
  overrides, and commit generated runtime assets before production deployment.
- Refresh DashCode's runtime archive and Vuexy's owner-managed private archive
  to the matching manifests. Production uses `starter:deploy`; it never downloads
  theme sources. Notification preferences require the additive migration.

## [1.9.0] - 2026-10-16

### Added

- Add a dependency-free, shared Canvas crop flow for application logos and
  favicons across DashCode, Tabler, and Vuexy, with theme-native modals,
  keyboard/pointer positioning, zoom, and contain/cover controls.
- Export only approved transparent PNG crops at 800×200 for logos and 256×256
  for favicons while retaining authoritative server-side upload validation.

### Changed

- Remove decorative backgrounds, borders, and shadows from navigation logos so
  uploaded transparency and asset-authored contrast render unchanged.
- Guard profile submission during image decoding, cropping, and upload; preserve
  saved or pending assets on cancel and allow failed uploads to be retried.

## [1.8.0] - 2026-10-16

### Added

- Add independently managed horizontal application-logo and square favicon
  uploads to Company Profile settings across DashCode, Tabler, and Vuexy.
- Add an idempotent nullable `starter_clients.favicon` migration, shared
  favicon rendering, live browser branding updates, and default application
  logo/icon assets.

### Changed

- Render navigation, authentication, landing, and error branding as an image
  without adjacent brand text while preserving existing installation logos.
- Validate and store logo and favicon uploads in separate owned directories,
  keep their reset flows independent, and clean newly stored files when
  persistence fails.

## [1.7.19] - 2026-10-16

### Security

- Hide complete Activity Log actions performed by or targeting Superuser
  accounts and system roles from every non-Superuser read path, including
  grids, metrics, filter options, grouped entries, and detail lookup.
- Preserve Superuser audit history and full Superuser access while protecting
  archived or deleted actor snapshots and invalidating filter-option caches
  from the prior visibility policy.

## [1.7.18] - 2026-10-16

### Fixed

- Order grouped Activity Log rows by their latest activity timestamp descending
  before pagination instead of inheriting PowerGrid's implicit ascending ID
  sort.
- Migrate persisted implicit ID sorting to `created_at DESC` while preserving
  filters and explicit user-selected column sorting across reloads.

### Security

- Update the locked development dependency `symfony/yaml` from 7.4.15 to
  7.4.21 to resolve `CVE-2026-109413` before publication.

## [1.7.17] - 2026-10-12

### Fixed

- Keep the configured brand palette active on standalone error and maintenance
  pages without depending on an application stylesheet route that maintenance
  mode may block.
- Use one semantic page heading across authentication layouts, removing the
  duplicate confirmation-password heading and refining lock-screen identity
  hierarchy and spacing in every supported theme.
- Extend authentication-loader regression coverage to lock-screen unlock,
  retries after invalid credentials, late request cleanup, and browser Back
  restoration.

## [1.7.16] - 2026-10-11

### Changed

- Keep ordinary verification output in commands and direct browser inspection
  instead of automatically generating screenshot, trace, report, dump, or
  helper-script evidence artifacts.
- Move the temporary one-shot theme verification ledger into the workspace
  `.agent-tmp` scratch area and require its explicit path, or standard input,
  when running the fail-closed evidence validator.
- Make screenshots optional for theme verification while retaining mandatory
  direct browser observations, computed metrics, interaction checks, and all
  existing failure gates.

## [1.7.15] - 2026-10-11

### Changed

- Map branded primary and secondary button variants, including interactive and
  disabled states, while preserving every other semantic theme color.
- Refresh the Vuexy runtime archive and immutable checksums for the updated
  integration stylesheet.

### Fixed

- Keep the authentication loader visible through a successful Livewire login
  redirect, clear it after failed requests, and reset stale state on browser
  back-forward cache restoration across all supported themes.

## [1.7.14] - 2026-10-10

### Changed

- Let explicit developer intent choose direct implementation or the technical
  specification workflow for derived-host work, without weakening security,
  architecture, authorization, or verification requirements.
- Standardize every canonical PowerGrid row-action trigger and contract around
  the first `Aksi` column, one accessible vertical three-dot menu per row, and
  labelled dropdown items even when only one action is available.

## [1.7.13] - 2026-10-10

### Added

- Add an optional validated three-color brand palette that adapts the active
  Tabler, DashCode, or Vuexy theme through a cache-safe dynamic stylesheet,
  while preserving native semantic status colors and accessible contrast.

### Changed

- Reuse the segmented numeric-code control for the five-digit login human
  challenge, with configurable length, autofocus, autocomplete, and accessible
  description wiring.
- Refresh the exact theme runtime archives, checksums, manifests, and immutable
  public archive references for the brand-aware theme integration.

### Fixed

- Keep wrapped Tabler horizontal-navigation identity and menu rows centered
  without disturbing account actions or responsive drawer behavior.

## [1.7.12] - 2026-09-27

### Fixed

- Keep high-count horizontal navigation inside the available shell width across
  Tabler, DashCode, and Vuexy, including wrapped desktop rows and native mobile
  drawers without content overlap or horizontal page overflow.
- Refresh the exact theme runtime archives, checksums, manifests, and immutable
  public archive references used by local installation and synchronization.

## [1.7.11] - 2026-09-27

### Added

- Add one reusable full-bleed, system-themed backdrop for login and lock-screen
  layouts across Tabler, DashCode, and Vuexy without product-specific imagery.

### Changed

- Frame custom company logos only on explicitly dark dashboard navigation
  surfaces so the same uploaded logo remains legible on light and dark themes.

## [1.7.10] - 2026-09-26

### Fixed

- Fill the complete human-challenge visual row with a subtle security texture,
  while keeping five slightly spaced digits centered and compact at desktop
  and mobile widths across every supported theme.
- Load the shared Starter stylesheet with cache-busting on the Tabler and Vuexy
  authentication surfaces so shared login refinements apply immediately.

## [1.7.9] - 2026-09-26

### Fixed

- Add an accessible show-or-hide password control to the login form in Tabler,
  DashCode, and Vuexy.
- Let the human-challenge image area fill the available login-form width while
  preserving its compact image dimensions and refresh action.

## [1.7.8] - 2026-09-25

### Fixed

- Return explicit JSON authentication and lock responses for Livewire updates,
  preserve only safe originating-page return URLs, and exclude internal
  Livewire/session endpoints from post-login navigation.
- Keep passive polling from extending server activity, and serialize browser
  heartbeat, automatic lock, logout, and Livewire failure navigation so stale
  requests cannot open an HTML error iframe or redirect to an update endpoint.
- Preview newly selected company logos through a browser object URL instead of
  a host-dependent Livewire temporary URL, consistently across all themes.
- Render the login human-challenge image at half its previous visual size in
  Tabler, DashCode, and Vuexy.

## [1.7.7] - 2026-09-24

### Added

- Allow a non-Superuser to change its own username once from the profile
  account form, with matching guidance across Tabler, DashCode, and Vuexy.
- Add an additive nullable marker that atomically records consumption of the
  one-time self-service username change.

### Changed

- Keep administrator-managed username changes unlimited without resetting or
  consuming the target account's self-service opportunity, and prohibit
  Superuser self-service username changes.

## [1.7.6] - 2026-09-24

### Added

- Add a shared Google Authenticator provider badge to authenticator enrollment
  and login verification across all supported themes.

### Changed

- Refine two-factor setup, verification actions, recovery-code overflow, and
  responsive form composition for Tabler, DashCode, and Vuexy.

## [1.7.5] - 2026-09-24

### Added

- Add a password-confirmed administrator recovery action that resets an
  enrolled non-Superuser authenticator through a theme-consistent confirmation
  modal in Tabler, DashCode, and Vuexy.

### Changed

- Revoke existing sessions when an administrator clears a user authenticator,
  remove its recovery codes, and record actor-bound audit and security events.

## [1.7.4] - 2026-09-24

### Added

- Allow an authorized administrator to set and confirm a policy-compliant
  temporary password while creating a user, including consistent controls and
  guidance across Tabler, DashCode, and Vuexy.

### Changed

- Skip credential email delivery when the administrator explicitly supplies
  the temporary password, while preserving mandatory first-login password
  replacement and clearing the sensitive Livewire state after use.

## [1.7.3] - 2026-09-24

### Added

- Add a default-enabled, server-rendered five-digit human challenge to the
  credential step, with session hashing, expiry, rotation, throttling, and
  security audit events.
- Add opt-in per-user TOTP authentication with QR enrollment, password and code
  confirmation, one-time recovery codes, encrypted storage, login enforcement,
  global environment control, and theme-parity profile/login interfaces.

### Changed

- Chain password, optional email OTP, and enrolled authenticator verification
  before creating the authenticated session, preserving only safe credential
  state when the human challenge rotates after a failed attempt.

## [1.7.2] - 2026-09-19

### Changed

- Dispatch login OTP email through Laravel's configured queue connection using
  encrypted after-commit jobs, preserving inline delivery with `sync` while
  supporting durable asynchronous workers.

## [1.7.1] - 2026-09-19

### Added

- Add optional email OTP verification after password validation, with a
  six-digit code, five-minute expiry, resend throttling, attempt limits,
  security audit events, and consistent login UI across all supported themes.
- Add host-overridable HTML and text OTP mail templates with company branding
  and an active-theme logo fallback.

### Changed

- Require the authenticated session to retain OTP proof for the current login
  while OTP protection is enabled, and disable remember-me for that flow.

## [1.7.0] - 2026-09-17

### Added

- Add code-first `visible` menu metadata so App menus and complete subtrees can
  be hidden from primary navigation without changing module authorization,
  route access, or landing-page selection.

### Changed

- Reconcile `APP_DOMAIN`, `SESSION_DOMAIN`, `SESSION_COOKIE`, and
  `SESSION_SECURE_COOKIE` from `APP_URL` on every production deployment,
  restarting in a fresh process before preflight when values change.
- Finish production deployment with `queue:restart` so long-running workers
  load the current code and configuration.

## [1.6.0] - 2026-09-16

### Added

- Add a profile-security password generator that fills matching 12-character
  mixed-case alphanumeric credentials across all supported themes.
- Queue temporary-password mail through encrypted after-commit jobs, supporting
  both inline `sync` execution and durable asynchronous queue backends.

### Changed

- Align production and account password validation at a six-character minimum
  with uppercase, lowercase, and numeric requirements.
- Require an explicit configured non-null production queue connection and
  report successful queue processing without claiming asynchronous delivery.
- Standardize page-header composition so title and description remain grouped
  while content starts with a distinct theme-native gap.

### Fixed

- Show every password validation reason without overlapping the visibility
  toggle or invalid-state decoration in Tabler, DashCode, and Vuexy.

## [1.5.0] - 2026-09-16

### Added

- Send generated temporary passwords for new users and administrator resets by
  synchronous email, with application-branded HTML and text messages.
- Validate a delivery-capable production mailer and reject `log`, `array`, or
  composite transports that contain either non-delivery transport.

### Changed

- Keep temporary credentials out of Livewire state and rendered theme views,
  and roll back account creation or password reset when email delivery fails.
- Disable modal controls and show targeted progress while password-reset email
  delivery is in progress across Tabler, DashCode, and Vuexy.

### Fixed

- Keep the session-activity heartbeat same-origin and allow it during mandatory
  password changes, preventing profile-security reload loops across root and
  App subdomains.

## [1.4.2] - 2026-09-16

### Fixed

- Redirect users with a temporary password directly to the profile security
  tab after login, avoiding an unnecessary App dashboard transition that could
  cause a reload loop on some session and domain configurations.

## [1.4.1] - 2026-09-16

### Changed

- Stop requiring the synchronous queue driver during security and production
  deployment validation; keep `sync` as the installer default while allowing a
  database queue on hosting with reliable cron-driven processing.

## [1.4.0] - 2026-09-08

### Added

- Add theme-specific, project-owned starter view overrides with checksum-based
  status reporting, conflict detection, dry-run replacement, path validation,
  and automatic pre-replacement backups.
- Add `starter:views-publish`, `starter:views-status`, and
  `starter:views-replace` while keeping Composer updates non-destructive.

### Changed

- Use the configured company logo consistently across application, landing,
  favicon, and authentication surfaces for all supported themes.

### Fixed

- Restore native-scale company logos above the authentication form in Tabler,
  DashCode, and Vuexy, including centered desktop and mobile placement.
- Remove only the recognized fresh-Laravel feature-test scaffold before
  domain-aware starter verification so current Laravel 13 hosts install cleanly.

## [1.3.0] - 2026-09-07

### Added

- Synchronize browser activity across tabs for the same authenticated session,
  reconcile idle expiry with the server, and audit automatic, manual, and
  direct screen-lock events.
- Require an explicit Composition Decision for page-defining surfaces and bind
  theme color choices to complete native token, contrast, and interaction-state
  pairs.

### Changed

- Refresh session activity at a timeout-aware interval and cache-bust the
  shared starter runtime consistently across all supported themes.

## [1.2.3] - 2026-09-07

### Added

- Require indexed `created_by` and `updated_by` actor ownership on every
  application-owned table and actor-bound audit coverage for every meaningful
  authenticated server-side action.
- Treat developer-designated local per-theme demo projects as standing
  synchronization and host-verification targets for affected canonical changes.

### Fixed

- Enlarge horizontal DashCode and Vuexy company wordmarks, remove duplicated
  Vuexy brand text, restore Vuexy's native fixed-menu content spacing, and add
  consistent profile-page descriptions.
- Normalize card, alert, standalone settings, and confirmation typography plus
  section-to-control spacing across all three themes.
- Remove decorative page pretitles from every theme and restore a proportional,
  vendor-anchored typography hierarchy for page, modal, card, subsection,
  label, and supporting text—including activity-detail dialogs.
- Keep DashCode role-form header actions aligned to the page end and establish
  a tested header overlay layer in DashCode, Tabler, and Vuexy so account and
  App dropdowns remain above sticky content cards.
- Adopt DashCode's native three-dot row-action menu with semantic icons and
  explicit hover, focus, and disabled states across starter PowerGrid tables.

## [1.2.2] - 2026-09-06

### Added

- Add canonical live vendor-demo references to each theme atlas while keeping
  versioned local evidence as the implementation source of truth.
- Add a bounded native-composition exercise and a shared PowerGrid toolbar
  structure to the UI/UX contract.

### Fixed

- Keep Role form columns within their grid bounds and center summary-avatar
  icons consistently across Tabler, DashCode, and Vuexy.

## [1.2.1] - 2026-09-06

### Changed

- Normalize icon-to-label spacing in horizontal navigation across Tabler,
  DashCode, and Vuexy.
- Keep the active App identity visible in every horizontal layout on desktop
  and mobile without introducing horizontal overflow.
- Increase the Tabler horizontal brand logo from 32px to 36px while preserving
  the vertical-sidebar proportion.

## [1.2.0] - 2026-09-05

### Added

- Add the licensed-private Vuexy 3.0.0 theme with independent vertical and
  horizontal starter views, PowerGrid adapter, indexed source atlas, and a
  checksum-verified local runtime archive workflow.
- Require every theme addition to update the canonical package, documentation
  site, and template-repository documentation and distribution notices.

### Changed

- Tighten the cross-theme contract so layout and component composition remain
  identical while each theme deliberately selects its native cosmetic variants.
- Refine Vuexy spacing, profile proportions, icon alignment, responsive tabs,
  semantic color hierarchy, and PowerGrid pagination density.
- Make the profile section-navigation surface match the active content height
  on desktop across Tabler, DashCode, and Vuexy while retaining natural height
  in stacked responsive layouts.
- Replace DashCode's four-card account summary with the shared single white row
  while retaining native DashCode typography, medallions, and responsive styling.
- Place password requirements on a dedicated full-width row before the paired
  new-password controls in every theme.
- Restore Vuexy settings-section spacing and a visible, proportionate company
  logo preview surface.
- Rebalance Vuexy activity-summary cards with compact metric typography,
  consistently sized icon medallions, and a tighter vertical rhythm.
- Make new-theme templating fail closed for lower-cost LLMs through an ordered
  state machine, fingerprinted run ledger, full browser-state matrix, objective
  geometry tolerances, evidence invalidation, and a machine-readable schema.

## [1.1.1] - 2026-08-25

### Changed

- Make technical English a hard pre-review gate for every persisted internal
  plan and issue specification, regardless of the developer's chat language.
- Require a whole-file language compliance review with narrow exceptions only
  for implementation-relevant literal UI copy, business names, identifiers,
  and marked verbatim requirements.

## [1.1.0] - 2026-08-25

### Changed

- Add a contextual UI decision framework that selects collection representations
  from page purpose, user task, data semantics, volume, density, interaction,
  hierarchy, and responsive trade-offs instead of defaulting to tables or cards.
- Require candidate comparison, deliberate page and action hierarchy, progressive
  disclosure, and an internal review against CRUD-style and decorative UI
  anti-patterns before selecting active-theme components.

## [1.0.3] - 2026-08-25

### Changed

- Require a complete, numbered chat confirmation of every requested outcome
  before converting the approved request into a traceable technical issue file.
- Add breathing room between the Tabler vertical-navigation heading and its
  first menu item.

## [1.0.2] - 2026-08-25

### Changed

- Link Composer, Packagist, and both README languages directly to the official
  landing page and documentation website.
- Require token-efficient English issue specifications that fully constrain
  lower-cost LLM implementation, semantic menu icons, and full-width PowerGrid
  column filters with content-aware column sizing.

## [1.0.1] - 2026-08-23

### Changed

- Prefix derived-host issue specification filenames with their creation timestamp
  and preserve that prefix when archiving completed work, so directory listings
  remain chronological.

## [1.0.0] - 2026-08-15

### Added

- Composer-native fresh Laravel installer with guarded install, reset, sync,
  App creation, and production deploy workflows.
- Agentic AI development contract and routed architecture/security/UI/testing
  rules for derived Laravel projects.
- Modular optional-theme registry with a minimal redistributable Tabler theme.

### Security

- Fresh-source compatibility gate, secret-safe file rollback, protected
  internal command contexts, and production preflight validation.
