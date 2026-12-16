# Third-party notices

Starterkit Larawire Agentic depends on open-source Composer packages whose
licenses are installed with those packages under `vendor/` and declared by
their package metadata.

## Notification sound effects

The three WAV effects in `public/assets/starter/audio/` are adapted from
[Interface Sounds 1.0 by Kenney](https://opengameart.org/content/interface-sounds),
released under [CC0 1.0](https://creativecommons.org/publicdomain/zero/1.0/).
The source archive `kenney_interfaceSounds.zip` has SHA-256
`f2193d072726d6758a5f7871b2dcc54dcce0d5c35c6f0a62f92549b327c81232`.

| Packaged effect | Original file |
| --- | --- |
| ting-tong.wav | glass_001.ogg (double tap) |
| pop.wav | drop_004.ogg |
| petik.wav | pluck_002.ogg |

The edits adjust playback speed, attack, filtering, ambience and levels.
The files are encoded as 24 kHz mono PCM.

## CMS editing libraries

The optional CMS editor uses [Quill 2.0.3](https://github.com/slab/quill/tree/v2.0.3),
copyright Slab and the contributors named in its BSD 3-Clause license. Its
runtime and full license are included in `public/assets/starter/vendor/quill/`.
Menu ordering uses [SortableJS 1.15.7](https://github.com/SortableJS/Sortable/tree/1.15.7),
copyright its contributors, under the MIT License retained in
`public/assets/starter/vendor/sortable/LICENSE`.
Pinned source URLs and SHA-256 checksums are recorded in `docs/cms-dependencies.json`.
These libraries are served locally; neither requires a cloud service or API key.

Server-side rich-content cleaning uses Symfony HTML Sanitizer under its MIT
License and its Composer-managed dependencies. Their license texts are retained
in `vendor/` by Composer.

Authenticator enrollment QR codes use
[BaconQrCode](https://github.com/Bacon/BaconQrCode), licensed under the
BSD 2-Clause License, together with its transitive
[DASPRiD Enum](https://github.com/DASPRiD/Enum) dependency under the same
license. Their license metadata and texts are installed by Composer.

The Tabler integration is derived from [Tabler](https://github.com/tabler/tabler),
copyright the Tabler authors and licensed under the MIT License. Its license is
retained at `docs/template/tabler/LICENSE`. Raw Tabler HTML/assets are supplied
separately and are not part of the Composer archive.

DashCode is a commercial theme used under the repository owner's applicable
license for internal projects. Its vendor HTML and source package are not part
of the Composer archive.

Vuexy 3.0.0 is a commercial theme licensed by the owner for personal/internal
use. Its runtime is supplied through the owner-managed private local archive;
there is no public redistribution permission or public download URL. The
canonical package contains only the theme-owned integration, source atlas, and
manifest metadata, never the vendor HTML or runtime ZIP.

## Oklab conversion matrices

The small Oklab conversion implementation in `StarterBrandColor` uses the
public-domain conversion matrices published by Björn Ottosson at
https://bottosson.github.io/posts/oklab/ (2021 matrix revision). No external
color library or runtime dependency is included.

## Sign in with Google

The Google “G” in the sign-in button is a Google brand asset. Its use follows
the [Sign in with Google branding guidelines](https://developers.google.com/identity/branding-guidelines).

## PowerGrid tables

The three dashboards serve the same locally compiled PowerGrid runtime. Its
JavaScript includes PowerGrid, Power Components Partials, and Tom Select with
Sifter and Unicode Variants. Table styles use Tailwind CSS 4. Bundled license
notices are retained in `public/assets/starter/licenses/`.

Maintainers rebuild the assets after a frontend or PowerGrid update by running
`composer install`, `npm ci`, and `npm run build` in this package. Commit the
generated files under `public/assets/starter/` along with their sources. The
installer and sync command publish these assets into each Laravel host.
