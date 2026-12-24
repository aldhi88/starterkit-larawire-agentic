# Starterkit Larawire Agentic

[Bahasa Indonesia](README.md) · **English**

[Official website](https://starterkit-larawire.altekno.id/en) ·
[Documentation](https://starterkit-larawire.altekno.id/en/docs) ·
[Packagist](https://packagist.org/packages/aldhi88/starterkit-larawire-agentic)

Starterkit Larawire is built with and appreciates the work of
[Laravel](https://laravel.com/), [Livewire](https://livewire.laravel.com/),
[Livewire PowerGrid](https://livewire-powergrid.com/),
[Tabler](https://tabler.io/),
[Laravel Lang](https://laravel-lang.com/),
[Scramble](https://scramble.dedoc.co/), and [Pest](https://pestphp.com/).

> Minimum Laravel version: **13.30**. Each release's Composer constraint defines
> the versions already tested; support for a new Laravel major is added only
> after compatibility testing passes.

## A. About

### What is Starterkit Larawire Agentic?

Think of Starterkit Larawire as a larger version of Laravel's authentication
starter kits. It starts a new private company application with authentication
and the common foundations normally rebuilt in every internal project:

- login with username or email, with optional email OTP verification;
- Superuser, users, roles, and module authorization;
- company profile and security settings;
- activity logs;
- App and subdomain separation;
- code-first route, module, and menu synchronization;
- Livewire PowerGrid tables;
- optional API gateway and OpenAPI documentation;
- vertical and horizontal layouts; and
- an AGENTS AI development contract.

It is designed for one company/client installation, not a multi-tenant SaaS.

### How Apps and subdomains work

Suppose you are building an internal ERP with Sales, HR, Warehouse, and
Employee areas. They can be separated into Apps:

| App | Example address | Responsibility |
|---|---|---|
| Sales | `sales.company.test` | Leads, quotations, and sales orders |
| HR | `hr.company.test` | Recruitment and HR processes |
| Warehouse | `warehouse.company.test` | Stock and goods movement |
| Employee | `employee.company.test` | Employee self-service |

All Apps belong to the same Laravel project, database, company profile, and
login session. The subdomain separates the work area; it does not create a
separate Laravel installation.

In production, point the main domain and every App subdomain to the same
Laravel `public/` directory. A wildcard DNS entry such as `*.company.com` may
be used when supported by the hosting provider.

### Files developers normally edit

Each App owns its configuration and feature source:

```text
config/apps/<app>.php                    App, module, and menu definitions
routes/apps/<app>.php                   Web routes for the App subdomain
routes/apps/<app>.api.php               Optional App API routes
app/Livewire/Apps/<App>/                Livewire components
resources/views/apps/<app>/             App views
database/migrations/apps/<app>/         App database migrations
tests/Feature/Apps/<App>/               App tests
```

Create the initial structure with:

```bash
php artisan starter:app
```

Routes define accessible pages. `config/apps/<app>.php` connects those routes
to modules and menus. Menus are navigation only; module ownership is the actual
authorization boundary. Every new menu explicitly defines the boolean `visible`
attribute; set it to `false` to hide the item from navigation without changing
route access or landing candidacy. Legacy configuration without this attribute
remains compatible and is treated as `visible => true`.

```php
[
    'label' => 'Internal Process',
    'route' => 'hr.internal-process.index',
    'visible' => false,
]
```

Hiding a parent also hides its complete navigation subtree.

### Application logo and favicon

In **Settings → Company Profile**, Settings managers can independently replace
the horizontal **Application Logo** and square **Favicon**. Navigation in both
layouts, login, and landing show the logo without adjacent brand text. Favicons
use the shared crop flow: select a PNG/JPG/WebP source up to 10 MB, position/zoom,
choose contain or cover, and accept before uploading. Transparent PNG output is
800×200 px (4:1) for logos and 256×256 px (1:1) for favicons. Cancel preserves the
previous asset. Logos have no added background or frame; asset authors provide
appropriate contrast. Updates preserve an existing installation's logo.

### Personal notification audio

In **Settings → Notifications**, choose **Kaca Ganda** (default), **Sinyal**,
or **Bambu**. Each effect lasts one second and plays from a local asset.
Users can also upload a private MP3 or WAV of up to 5 MB.
A new upload replaces their previous file. Preview the selection before saving.
The account menu has one **Pengaturan** (Settings) entry, with no
separate Notifications shortcut. For ordinary users, it opens personal
notification settings without granting administrative Settings or Activity Log
access. Loading a page or saving preferences never plays sound.
Host features choose notification triggers and can call
`await window.StarterTemplate.playNotificationSound()` to play the current
account selection; `false` means browser audio is unavailable or blocked.
See [browser autoplay guidance](https://developer.mozilla.org/en-US/docs/Web/API/Web_Audio_API/Best_practices#autoplay_policy).

### Dynamic role access

**Settings** and **Activity Log** are independent capabilities. A manager without
log access cannot grant it, assign a higher-privilege role, or manage accounts
with log authority beyond their own. Enforce the boundary for direct requests,
password/authenticator resets, and bulk actions as well as visible controls.

Administrators assign modules to a role from the Settings page. A role may open
one or many Apps, and each allowed App has a selected landing page. Superuser
always has full access and is protected as a hidden system account.

After route, module, or menu definitions change, synchronize code metadata:

```bash
php artisan starter:sync
```

### Navigation by application and role

Under **Pengaturan → Modul**, use **Daftar modul** to customize module names and descriptions independently. Turning a switch off restores the configured default. **Grup modul** manages access grants. **Daftar menu** organizes navigation.

Choose an App and **Semua role** or a specific role. Add headings, drag menus across groups, and select **Simpan menu**. The eye controls visibility and the pencil edits the label, icon or group. Children stay under their parent. **Reset ke bawaan** restores the shared layout for a role or code defaults for the shared layout.

Existing configurations work as before. To define groups in code, add `'menu_groups' => ['services' => 'Services']` at App level in `config/apps/<app>.php` and `'group' => 'services'` to a root menu. Give new menus permanent module-unique `code` values. On upgrade, run `php artisan starter:sync` locally to create `starter_menu_layouts`. Check `php artisan starter:views-status` and merge navigation changes into any customized Blade overrides. Use `php artisan starter:deploy` in production.

### Login human challenge

Fresh installations enable a five-unique-digit challenge on the login form.
The digits are rendered as a server-side image, stored as a session hash,
expire, and rotate after a wrong answer. Configure it through the environment:

```dotenv
STARTER_LOGIN_HUMAN_CHALLENGE_ENABLED=true
```

### Optional login OTP

Enable email OTP verification after password validation through the environment:

```dotenv
STARTER_LOGIN_OTP_ENABLED=true
```

The OTP contains six digits, expires after five minutes, and allows up to five
attempts. Resending becomes available after 60 seconds and is limited to three
sends within the five-minute window. The flow uses the active Laravel mailer and
queue; its job payload is encrypted and dispatched after transaction commit.
The `sync` queue sends inline, while a durable backend requires an active worker.
The flow also records security audit events and disables remember-me so a
session cannot be restored without OTP proof. The default `false` value
preserves the existing login flow.

### Authenticator two-factor

Enable or disable TOTP two-factor authentication globally through the
environment:

```dotenv
STARTER_LOGIN_TWO_FACTOR_ENABLED=true
```

When enabled, users can enroll from the profile Security tab. Setup provides a
Google Authenticator-compatible QR code, confirmation before activation, and
one-time recovery codes. The authenticator code is then required on every login
after the password and optional email OTP pass. Setting the value to `false`
hides enrollment and skips the authenticator stage without deleting enrolled
secrets, so protection resumes when the feature is enabled again.

### Sign in with Google

Create a **Web application** OAuth client in Google Auth Platform. Configure its audience and register the exact main-domain callback, for example `https://campus.example/auth/google/callback`. Set the credentials in the project environment and switch the flag to `true` to enable the button. Existing hosts run `php artisan starter:sync` to install the identity column and merge the button into any published login override.

On first use, choose the Google account and sign in with the local password for the same email. Configured OTP and authenticator checks still apply. Subsequent sign-ins use the linked Google subject. Switching the flag off disables both endpoints and the button.

After Google sign-in, **Edit Profil Saya → Keamanan** links to Google Account security. To change an application password, sign in with that password. Mandatory temporary password changes still take precedence. For published Blade overrides, review `profile/edit-my-profile.blade.php` with `php artisan starter:views-status` and merge the view changes.

```dotenv
STARTER_LOGIN_GOOGLE_ENABLED=false
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
```

### Themes and layouts

Starterkit includes themes with `vertical` and `horizontal` layouts:

| Theme | Source license | Notes |
|---|---|---|
| Tabler | MIT | Use under the Tabler license |
| DashCode | Commercial | License managed by the owner for internal team projects |
| Vuexy 3.0.0 | Commercial, local/private | Licensed personal/internal use; package and browser matrix verified |

The `vertical` layout uses a dark sidebar by default, including the mobile drawer. The workspace and `horizontal` layout retain their theme styles. If your DashCode or Tabler project has a local copy of `templates/layouts/navigation/vertical.blade.php`, run `php artisan starter:views-status` and merge the sidebar changes from the package.

The selection is stored in the environment:

```dotenv
STARTER_THEME=tabler
STARTER_LAYOUT=vertical
```

Developers can set application brand colors across landing, login, and app
pages without editing theme CSS. Set **all three** as quoted six-digit hex
values in the Laravel application's `.env`:

```dotenv
STARTER_BRAND_PRIMARY="#B4232D"
STARTER_BRAND_SECONDARY="#702A35"
STARTER_BRAND_ACCENT="#E7A43B"
```

`PRIMARY` controls primary actions and navigation, `SECONDARY` supports the
brand surfaces, and `ACCENT` highlights focus and decorative details. The kit
derives hover, readable text, and soft background shades. Semantic success,
warning, and danger colors retain their theme meaning. Leave all three empty
to use the theme defaults. Run `php artisan config:cache` after changing the
environment on installations with cached configuration.
Incomplete or invalid values leave pages on the theme defaults; `starter:sync`
and deployment validation reject that configuration.

Each theme maps the palette in its own `resources/themes/<theme>/brand-palette.css`.
The overlay uses the active theme's native variables and components without
changing vendor CSS or `runtime/css/<theme>.css`. Add a file at the same path
when integrating another theme.
Primary buttons use the primary brand color and secondary buttons use the
secondary brand color, including their interaction states. Danger, warning,
default, light, dark, and other semantic variants retain the theme's native
colors.

A shared Oklab engine generates perceptually balanced soft surfaces, borders,
readable ink, hover states, and light/dark feedback tokens from the same three
brand seeds. Solid primary/secondary buttons preserve the exact configured HEX.
Primary/secondary alerts and soft badges follow brand roles; native status hues
retain their success/info/warning/danger meaning at a matching tonal intensity.
Semantic buttons and neutral controls keep native colors. New theme adapters
provide four native status HEX seeds in `brand-palette.css` and map their native
components to `resources/css/brand-feedback.css`; no new environment inputs or
duplicated color math are needed. See the theme integration contract.


The `starter:install` wizard asks for Tabler, DashCode, or Vuexy and a layout.
Open-source themes use a pinned GitHub archive; the installer verifies its size
and checksum and publishes the minimal runtime to `public/assets/<theme>/`.
Vuexy uses the owner-provided local runtime verified against `VUEXY_SHA256SUMS`;
extract its private archive into `theme-intake/vuexy/` before installation. It
has no public download URL. Vendor sources and demo pages are not distributed.
Commercial runtimes are intended for internal projects covered by the
repository owner's vendor license.
Every theme preserves the same page layout, content hierarchy, component types
and count, ordering, grouping, placement, and density. Only cosmetic styling
and vendor-required wrappers may differ. Each theme's custom integration assets
must be named `css/<theme-key>.css` and `js/<theme-key>.js`.
Archives are maintained separately in
[`starterkit-larawire-agentic-template`](https://github.com/aldhi88/starterkit-larawire-agentic-template).

Commit generated `public/assets/<theme>/` with the Laravel application.
Production reuses these files and never downloads a theme archive.

To add a theme, place its vendor HTML/assets distribution in `theme-intake/<theme-key>/`, then instruct the AI agent:

```text
Integrate theme <theme-key> from theme-intake/<theme-key> until it is ready for installer selection.
```

The agent must complete license review, full HTML indexing, asset filtering, every starter page/component, both layouts, PowerGrid, and verification. Vendor demo source/assets stay only in local intake or the owner archive; the core package keeps the indexes, recipes, implementation, and reference map.

### AGENTS AI mode

Installation adds a managed block to the Laravel project's `AGENTS.md`. It
points AI coding agents to the architecture, security, testing, UI, theme, and
feature-development rules inside this Composer package. Application features
remain in the Laravel project; `vendor/aldhi88/starterkit-larawire-agentic` is read-only.

By default, agents load local CSS and JavaScript files individually through
Blade. Page-specific libraries load only where needed. Agents use Vite,
Laravel Mix, or another bundler only when the user or client explicitly
requests it. The package ships ready-to-use PowerGrid assets.

Agents select controls that prevent input errors. Years use a selector,
dates use the bundled Flatpickr, and identifier masks accommodate valid
formats. See [input controls](docs/rules/ui-ux.md#input-controls).

Built-in PowerGrid tables start at 20 rows per page. Project tables can
use `Aldhi88\StarterKit\Support\Starter\StarterTable::footer()` for the
`footer` entry in `setUp()` to share the same page sizes.

Use `->params(StarterTable::dateRange(withTime: false))` for PowerGrid day ranges.
Use `true` for minute precision. Calendars use Indonesian labels and 24-hour time.
Load local Flatpickr before `powergrid.js` as in the bundled layouts.
The manual screen lock stays available in the account menu when idle locking is off.

For upgrades to 2.1.5, include table dependencies with
`composer update aldhi88/starterkit-larawire-agentic power-components/livewire-powergrid league/commonmark -w`.
Run `php artisan starter:sync` and `php artisan starter:views-status`.
Merge the account menu and security settings changes into any published Blade overrides.

## B. Installation

### Upgrade from 1.x to 2.x

DashCode, Tabler and Vuexy retain their sidebar and top navigation layouts. Version 2 uses PowerGrid 7 and ships Tailwind styles for tables. Existing Bootstrap dashboard shells remain supported.

1. In a local copy of the application, run `composer require "aldhi88/starterkit-larawire-agentic:^2.0" --with-all-dependencies`. If the application directly requires PowerGrid 6, change that constraint to `^7.5.1` in the same update.
2. Review custom Livewire tables, PowerGrid themes and published Blade overrides. Migrate custom filters, field output, component hooks and published PowerGrid 6 templates using the [PowerGrid 7 upgrade guide](https://livewire-powergrid.com/release-notes-and-upgrade/upgrade-guide.html). For overridden dashboard layouts, check `php artisan starter:views-status` and compare their table stylesheet and script includes with the package layout.
3. Run `php artisan starter:sync` locally to publish assets and apply the module group and ordering migrations. Test search, filters, row actions and pagination before committing the lockfile. In production, install from the tested lockfile and run `php artisan starter:deploy`.

PowerGrid 7 uses new session keys. After upgrading, users select their table filters and sort order again once.

### First local installation

Prepare:

1. a fresh Laravel project;
2. the correct database connection in `.env`; and
3. the local main domain in `APP_URL`.

From the Laravel project root:

```bash
composer require aldhi88/starterkit-larawire-agentic
```

No manual demo-template copy is needed. After theme selection, the installer
downloads and verifies an open-source runtime, or validates the licensed local
Vuexy runtime, before changing the project's source or database.

Example `.env` values:

```dotenv
APP_URL=http://company.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=company_erp
DB_USERNAME=root
DB_PASSWORD=
```

Run the installer:

```bash
php artisan starter:install
```

The wizard asks for the theme (Tabler, DashCode, or locally licensed Vuexy), the vertical/horizontal
layout, then these five identities:

| Question | Spaces allowed? | Example input |
|---|---:|---|
| Company/client name | Yes | `Maju Bersama Ltd` |
| First App name | Yes | `Human Resources` |
| App domain/subdomain | No | `hr` |
| Superuser email | No | `admin@company.test` |
| Superuser password | No | entered through a hidden prompt |

The wizard also offers a CMS. Press Enter to keep the root landing page and the
first dashboard only. Select Yes to add a second App at `cms.<APP_DOMAIN>`.

For the App domain, enter only the subdomain part without dots or the main
domain. For example, `hr` becomes `hr.company.test` when `APP_URL` uses
`company.test`.

The installer clearly shows the destructive changes, confirms `APP_URL`, runs
the identity wizard, confirms the database connection, then checks the Laravel
source. If the confirmed database does not exist, the installer creates it
automatically when the database account has `CREATE DATABASE` permission. A
missing SQLite database file is also created automatically. If source code is no
longer fresh, installation stops before changing files or data. If fresh source
already ran migrations, one additional confirmation is required.

The Superuser username is always `superuser`. Its password is read only through
a hidden prompt, immediately stored as a hash, and never written to `.env`,
command arguments, logs, or temporary files.

Local passwords may be simple for practical development, but they are still
required and confirmed. When `starter:deploy` creates the first Superuser in an
empty production database, the password must contain at least 6 characters,
uppercase and lowercase letters, and a number.

The installer automatically runs internal security validation and the complete
application test suite before resetting the target database. No extra validation
command is required. Failed verification stops installation, restores
the changed project files, and leaves the target database untouched. A failure
after database reset restores either the empty database state or Laravel's
default fresh migration structure.

The installation runs `migrate:fresh`; every table and row in the selected
database is deleted.

### Reset and reinstall locally

Use this only when the entire old application should be discarded and rebuilt:

```bash
php artisan starter:reset
```

This command shows a hard warning and then runs the same installation wizard.
When confirmed, it deletes the entire database, App-boundary source, App assets,
starterkit logo/profile uploads, roles, users, settings, menus, and activity
logs. Do not use it for routine updates or in production.

### Using a new empty database after installation

Do not run the fresh installer again. Update `.env`, then rebuild required
starter data with:

```bash
php artisan starter:sync
```

When the new database is empty, sync runs migrations and securely prompts for
the new Superuser email and password.

### Synchronize local metadata

Run this after changing App configuration, routes, modules, menus, migrations,
or the selected theme/layout:

```bash
php artisan starter:sync
```

Sync also verifies the theme recipe and publishes package, PowerGrid, and
Livewire runtime assets. There is no separate asset-publish command. Commit the
generated `public/assets/<theme>/`. For open-source themes, sync can redownload
the verified GitHub archive when the local asset cache is unavailable; Vuexy
requires the licensed local runtime instead.

### Update the package locally

```bash
composer update aldhi88/starterkit-larawire-agentic
php artisan starter:sync
```

Review and commit both `composer.json` and `composer.lock` in the Laravel
application repository.

To enable CMS later, run `php artisan starter:cms --dry-run` to preview the
files, then `php artisan starter:cms` locally to activate it. Composer updates
preserve the host’s existing CMS choice. Include the generated host files in
your normal production deployment.

### Customize starter-owned views

Never edit files under `vendor/`. Publish project-owned copies for the active
theme before customizing starter views:

```bash
php artisan starter:views-publish
```

Overrides are stored per theme under
`resources/views/vendor/starterkit-larawire/<theme>/starter/` and must be
committed with the application. `composer update` never overwrites them. After
updating the package, inspect their state and preview any replacement:

```bash
php artisan starter:views-status
php artisan starter:views-replace --dry-run
```

Status distinguishes current, customized, update-available, and conflicting
views. Restore one override to the active package default with:

```bash
php artisan starter:views-replace auth/login.blade.php
```

The replacement command shows its plan, asks for confirmation, and creates a
backup under `storage/app/starter/backups/views/` before writing or deleting
files. Use `--force` only for explicitly authorized local automation. Mutating
publish and replace operations are rejected in production. Custom views must
preserve the active theme's Livewire, authorization, validation, accessibility,
and responsive contracts.

### First production deployment

```bash
git clone <laravel-repository> <project-folder>
cd <project-folder>
cp .env.example .env
# configure production APP_URL, database, delivery mailer, and secrets; preserve local STARTER_THEME and STARTER_LAYOUT
composer install --no-dev --optimize-autoloader
php artisan starter:deploy
```

Point the main domain and App subdomains to `<project-folder>/public`.
`STARTER_THEME` and `STARTER_LAYOUT` must match the local selection. Both values
remain in local and production `.env` files, avoiding an additional configuration
file. Production never downloads the GitHub archive or prepares
`theme-intake/`: it uses the selected theme runtime generated by `starter:sync` and
committed locally into `public/assets/<theme>/`.

### Routine production update

```bash
git pull --ff-only
composer install --no-dev --optimize-autoloader
php artisan starter:deploy
```

Production uses the package version locked by the Laravel project's
`composer.lock`. `starter:deploy` is production-only. It validates the complete
environment—including explicit theme/layout values, a delivery-capable mailer
(not `log` or `array`), an explicit non-null queue connection, and committed
theme runtime assets—before mutation, then applies migrations, App registry
synchronization, production caches, and `queue:restart` as its final step. On
every run it reconciles `APP_DOMAIN`, `SESSION_DOMAIN`, `SESSION_COOKIE`, and
`SESSION_SECURE_COOKIE` in `.env` from `APP_URL`; when values change, the command
restarts with fresh configuration before preflight. For the first empty
production database, it securely prompts for Superuser credentials. If
preflight fails, deployment stops before mutation. `starter:sync` and
`starter:reset` are rejected in production.

### Starterkit commands

Before installation, `starter:install` is available. After installation:

| Command | Purpose |
|---|---|
| `starter:reset` | Delete the old installation and rerun the wizard; local only |
| `starter:sync` | Synchronize developer source into the local database |
| `starter:app` | Create a new App/subdomain through a wizard |
| `starter:views-publish` | Copy active-theme views into the project override area |
| `starter:views-status` | Compare project overrides with the active package |
| `starter:views-replace` | Restore selected overrides with an automatic backup |
| `starter:deploy` | Deploy to production with complete preflight validation |

## C. Optional API Gateway

The API gateway is disabled by default. Enable it in `.env`:

```dotenv
STARTER_API_ENABLED=true
```

Then run:

```bash
php artisan starter:sync
```

App API routes live in `routes/apps/<app>.api.php` and are served from
`api.<APP_DOMAIN>/<app>` without an additional `/api` prefix. Every endpoint
still requires explicit authentication, authorization, validation, and rate
limits. Production API documentation is restricted to Superuser.

## Documentation

This README is the concise GitHub guide. Installation, App architecture,
authorization, local workflow, Agentic AI, production deployment, API Gateway,
and troubleshooting guides are available on the
[official documentation website](https://starterkit-larawire.altekno.id/en/docs).
Technical rules for agents and contributors remain available in the package's
`docs/` directory.

## License

The source may be installed, modified, and deployed for internal applications
under [LICENSE](LICENSE). Selling, sublicensing, or republishing this package or
a competing starter is not permitted. Third-party components remain under
their respective licenses; see
[THIRD_PARTY_NOTICES.md](THIRD_PARTY_NOTICES.md).

Minimum Livewire version: **4.4.12**, including the authorization fix for GHSA-mhf7-xp6r-6qrc.

After updating, run `php artisan starter:sync` to publish the three WAV files
and the JavaScript player together. Existing preference keys and private
uploads are preserved.
