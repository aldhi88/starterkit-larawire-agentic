# Starterkit Larawire Agentic

**Bahasa Indonesia** · [English](README.en.md)

[Website resmi](https://starterkit-larawire.altekno.id/) ·
[Dokumentasi](https://starterkit-larawire.altekno.id/docs) ·
[Packagist](https://packagist.org/packages/aldhi88/starterkit-larawire-agentic)

Starterkit Larawire dibangun menggunakan dan mengapresiasi karya
[Laravel](https://laravel.com/), [Livewire](https://livewire.laravel.com/),
[Livewire PowerGrid](https://livewire-powergrid.com/),
[Tabler](https://tabler.io/),
[Laravel Lang](https://laravel-lang.com/),
[Scramble](https://scramble.dedoc.co/), dan [Pest](https://pestphp.com/).

> Versi minimum Laravel: **13.30**. Constraint Composer pada setiap release
> menentukan versi yang sudah diuji; dukungan major Laravel baru ditambahkan
> setelah lolos compatibility test.

## A. Tentang

### Apa itu Starterkit Larawire Agentic?

Bayangkan Starterkit Larawire seperti Laravel authentication starter kit dengan
fondasi yang lebih lengkap. Package ini menyiapkan project aplikasi internal
perusahaan baru dengan fitur yang biasanya dibuat berulang kali:

- login menggunakan username atau email, dengan OTP email opsional;
- Superuser, user, role, dan authorization berdasarkan module;
- profil perusahaan dan pengaturan keamanan;
- log aktivitas;
- pemisahan App dan subdomain;
- sinkronisasi route, module, dan menu dari source code;
- tabel menggunakan Livewire PowerGrid;
- API gateway dan dokumentasi OpenAPI opsional;
- layout vertical dan horizontal; serta
- kontrak development AGENTS AI.

Satu instalasi digunakan untuk satu perusahaan/client, bukan SaaS multi-tenant.

### Cara kerja App dan subdomain

Misalnya kamu membuat ERP internal dengan bagian Sales, HR, Gudang, dan
Karyawan. Setiap bagian dapat dipisahkan menjadi App:

| App | Contoh alamat | Tanggung jawab |
|---|---|---|
| Sales | `sales.company.test` | Prospek, penawaran, dan penjualan |
| HR | `hr.company.test` | Rekrutmen dan proses HR |
| Gudang | `gudang.company.test` | Stok dan pergerakan barang |
| Karyawan | `karyawan.company.test` | Layanan mandiri karyawan |

Semua App tetap menggunakan satu project Laravel, database, profil perusahaan,
dan sesi login. Subdomain hanya memisahkan area kerja, bukan membuat instalasi
Laravel yang berbeda.

Di production, arahkan domain utama dan semua subdomain App ke directory
Laravel `public/` yang sama. Wildcard DNS seperti `*.company.com` dapat dipakai
jika didukung hosting.

### File yang biasa diedit developer

Setiap App memiliki konfigurasi dan source fiturnya sendiri:

```text
config/apps/<app>.php                    Definisi App, module, dan menu
routes/apps/<app>.php                   Route web pada subdomain App
routes/apps/<app>.api.php               Route API App opsional
app/Livewire/Apps/<App>/                Komponen Livewire
resources/views/apps/<app>/             View App
database/migrations/apps/<app>/         Migration App
tests/Feature/Apps/<App>/               Test App
```

Buat struktur awal menggunakan:

```bash
php artisan starter:app
```

File route menentukan halaman yang tersedia. `config/apps/<app>.php`
menghubungkan route dengan module dan menu. Menu hanya navigasi; module adalah
batas authorization yang sebenarnya. Setiap menu baru menuliskan atribut
boolean `visible`; gunakan `false` untuk menyembunyikannya dari navigasi tanpa
mengubah akses route atau kandidat halaman awal. Config lama yang belum memiliki
atribut tersebut tetap diperlakukan sebagai `visible => true`.

```php
[
    'label' => 'Proses Internal',
    'route' => 'hr.internal-process.index',
    'visible' => false,
]
```

Parent yang disembunyikan juga menyembunyikan seluruh turunannya dari navigasi.

### Logo aplikasi dan favicon

Di **Pengaturan → Profil Perusahaan**, manager pengaturan dapat mengganti
**Logo Aplikasi** horizontal dan **Favicon** secara terpisah. Logo ditampilkan
tanpa teks tambahan pada navigasi vertikal/horizontal, login, dan landing.
Unggah sumber PNG/JPG/WebP hingga 10 MB, lalu geser/zoom dan pilih tampil utuh atau
penuhi bingkai sebelum menyetujui crop. Hasil berupa PNG transparan: logo
800×200 px (4:1), favicon 256×256 px (1:1). Batal mempertahankan aset sebelumnya.
Logo tampil tanpa latar atau bingkai tambahan; kontras disiapkan pada file logo.
Logo instalasi lama tetap dipakai setelah update.

### Preferensi audio notifikasi

Di **Pengaturan → Notifikasi**, pilih **Kaca Ganda** (default), **Sinyal**,
atau **Bambu**. Ketiganya berdurasi satu detik dan diputar dari aset lokal.
Setiap pengguna juga dapat mengunggah MP3 atau WAV
pribadi hingga 5 MB. Unggahan baru menggantikan file pribadi sebelumnya.
Klik **Dengarkan** untuk mencoba suara, lalu simpan pilihan Anda.
Menu akun hanya menyediakan **Pengaturan**, tanpa pintasan Notifikasi terpisah.
Untuk user biasa, Pengaturan membuka preferensi notifikasi pribadi tanpa
memberikan hak pengaturan administratif atau Log Aktivitas.
Suara tidak otomatis diputar saat halaman dibuka atau preferensi disimpan.
Aplikasi menentukan pemicu notifikasinya dan dapat memanggil
`await window.StarterTemplate.playNotificationSound()` untuk memakai pilihan
akun saat ini; hasil `false` berarti browser belum mengizinkan audio.

### Mengatur akses role secara dinamis

Akses **Pengaturan** dan **Log Aktivitas** berdiri sendiri. Pengelola tanpa akses
log tidak dapat memberikannya, memilih role yang lebih tinggi, atau mengelola
akun dengan kewenangan log yang tidak dimilikinya. Batas ini berlaku juga untuk
request langsung, reset password/authenticator, dan aksi massal.

Administrator memberikan module kepada role melalui halaman Pengaturan. Satu
role dapat membuka satu atau beberapa App, dan setiap App mempunyai halaman
awal yang dipilih. Superuser selalu memiliki akses penuh dan dilindungi sebagai
akun sistem tersembunyi.

Setelah route, module, atau menu berubah, sinkronkan metadata source code:

```bash
php artisan starter:sync
```

### Navigasi per aplikasi dan role

Di **Pengaturan → Modul**, gunakan **Daftar modul** untuk memilih nama dan deskripsi kustom. Matikan salah satu switch untuk mengikuti nilai bawaan kode lagi. **Grup modul** mengatur hak akses, sedangkan **Daftar menu** mengatur navigasi.

Pilih aplikasi dan **Semua role** atau satu role. Tambahkan grup menu, seret menu antargrup, lalu pilih **Simpan menu**. Gunakan ikon mata untuk mengatur visibilitas dan ikon pensil untuk mengubah label, ikon, atau grup. Submenu tetap berada di bawah induknya. **Reset ke bawaan** pada satu role mengembalikan susunan bersama aplikasi. Reset pada **Semua role** mengikuti kode lagi.

Konfigurasi lama tetap berlaku. Untuk menentukan judul grup dari kode, tambahkan `'menu_groups' => ['layanan' => 'Modul Layanan']` di tingkat aplikasi pada `config/apps/<app>.php`, kemudian `'group' => 'layanan'` pada menu tingkat atas. Gunakan `code` unik dan tetap dalam satu modul untuk menu baru. Saat upgrade, jalankan `php artisan starter:sync` di lokal untuk membuat tabel tambahan `starter_menu_layouts`. Periksa `php artisan starter:views-status` jika proyek memiliki salinan Blade navigasi. Gabungkan pembaruan navigasi pada salinan yang dikustomisasi. Gunakan `php artisan starter:deploy` di produksi.

### Validasi manusia saat login

Fresh install mengaktifkan tantangan lima angka unik pada form login. Angka
dirender sebagai gambar server-side, disimpan sebagai hash di session, memiliki
masa berlaku terbatas, dan diganti setelah jawaban salah. Pengaturan dapat
diubah melalui environment:

```dotenv
STARTER_LOGIN_HUMAN_CHALLENGE_ENABLED=true
```

### OTP login opsional

Aktifkan verifikasi OTP email setelah password benar melalui environment:

```dotenv
STARTER_LOGIN_OTP_ENABLED=true
```

OTP terdiri dari enam digit, berlaku lima menit, dan dibatasi hingga lima
percobaan. Pengiriman ulang tersedia setelah 60 detik dan dibatasi tiga kali
dalam jendela lima menit. Flow ini memakai mailer dan queue Laravel yang aktif;
payload job dienkripsi dan dikirim setelah transaction commit. Queue `sync`
mengirim inline, sedangkan backend durable memerlukan worker aktif. Flow juga
mencatat security audit event dan menonaktifkan remember-me agar sesi tidak dapat
hidup kembali tanpa bukti OTP. Nilai default `false` mempertahankan flow login
lama.

### Authenticator two-factor

Aktifkan atau nonaktifkan fitur two-factor authentication berbasis TOTP secara
global melalui environment:

```dotenv
STARTER_LOGIN_TWO_FACTOR_ENABLED=true
```

Saat aktif, user dapat melakukan aktivasi dari tab Keamanan di halaman profil.
Setup menyediakan QR code yang kompatibel dengan Google Authenticator,
verifikasi sebelum aktivasi, serta kode pemulihan sekali tampil. Kode
authenticator kemudian diminta pada setiap login setelah password dan OTP email
opsional berhasil diverifikasi. Nilai `false` menyembunyikan panel aktivasi dan
melewati tahap authenticator tanpa menghapus secret milik user, sehingga
proteksi kembali berlaku saat fitur diaktifkan lagi.

### Login dengan Google

Buat OAuth client bertipe **Web application** di Google Auth Platform. Atur audience dan daftarkan alamat callback persis sesuai domain utama, misalnya `https://kampus.ac.id/auth/google/callback`. Isi kredensial milik proyek di `.env` dan ubah sakelar menjadi `true` untuk mengaktifkan tombol login. Untuk proyek lama, jalankan `php artisan starter:sync` agar kolom identitas tersedia. Jika proyek memakai override tampilan login, gabungkan perubahan tombol dari template paket.

Saat pertama kali, pilih akun Google lalu masuk dengan password LaraWire untuk email yang sama. OTP dan Authenticator yang aktif tetap diperlukan. Login berikutnya mengenali ID Google yang telah ditautkan. Nilai `false` menonaktifkan tombol dan kedua endpoint.

Setelah login dengan Google, **Edit Profil Saya → Keamanan** menampilkan tautan ke pengaturan keamanan Google. Untuk mengganti password aplikasi, masuk dengan password aplikasi. Kewajiban mengganti password sementara tetap berlaku. Jika proyek memakai salinan Blade sendiri, tinjau `profile/edit-my-profile.blade.php` melalui `php artisan starter:views-status` dan gabungkan perubahan tampilan.

```dotenv
STARTER_LOGIN_GOOGLE_ENABLED=false
GOOGLE_CLIENT_ID=
GOOGLE_CLIENT_SECRET=
```

### Theme dan layout

Starterkit menyediakan theme dengan layout `vertical` dan `horizontal`:

| Theme | Lisensi source | Catatan |
|---|---|---|
| Tabler | MIT | Bebas digunakan sesuai lisensi Tabler |
| DashCode | Komersial | Lisensi dikelola owner untuk project internal tim |
| Vuexy 3.0.0 | Komersial, lokal/privat | Penggunaan pribadi/internal berlisensi; package dan browser matrix terverifikasi |

Layout `vertical` memakai sidebar kiri gelap secara bawaan, termasuk saat menu dibuka di ponsel. Area konten dan layout `horizontal` tetap mengikuti tema masing-masing. Jika proyek DashCode atau Tabler memiliki salinan lokal `templates/layouts/navigation/vertical.blade.php`, periksa `php artisan starter:views-status` dan gabungkan perubahan sidebar dari paket.

Pilihan disimpan di environment:

```dotenv
STARTER_THEME=tabler
STARTER_LAYOUT=vertical
```

Developer dapat memberi warna brand yang berlaku di landing, login, dan aplikasi
tanpa mengubah CSS template. Isi **ketiganya** sebagai hex enam digit dalam
tanda kutip di `.env` aplikasi Laravel:

```dotenv
STARTER_BRAND_PRIMARY="#B4232D"
STARTER_BRAND_SECONDARY="#702A35"
STARTER_BRAND_ACCENT="#E7A43B"
```

`PRIMARY` dipakai untuk tombol dan navigasi utama, `SECONDARY` untuk elemen
pendukung, dan `ACCENT` untuk sorotan/fokus. Starterkit membentuk warna hover,
teks, dan latar lembut dari ketiganya; warna status sukses, peringatan, dan
bahaya tetap mengikuti makna template. Biarkan ketiga nilai kosong untuk warna
asli template. Setelah mengubah `.env` pada instalasi yang memakai cache
konfigurasi, jalankan `php artisan config:cache`.
Jika ada nilai yang tidak lengkap atau tidak valid, halaman tetap memakai warna
asli; `starter:sync` dan validasi deployment menolak konfigurasi tersebut.

Pemetaan warna tiap template berada dalam file terpisah:
`resources/themes/<theme>/brand-palette.css`. File ini memetakan tiga warna
tersebut ke variabel dan komponen asli template aktif; stylesheet bawaan vendor
dan `runtime/css/<theme>.css` tidak perlu diedit untuk mengganti brand. Saat
menambah template, sertakan file palette dengan nama dan lokasi yang sama.
Tombol primary memakai brand primary, tombol secondary memakai brand secondary,
termasuk state interaksinya. Tombol danger, warning, default, light, dark, dan
varian semantic lain mempertahankan warna asli template.

Turunan warna memakai satu engine Oklab untuk ketiga template: latar lembut,
border, warna teks, hover, serta pasangan light/dark dibuat otomatis dari tiga
warna yang sama. Warna asli primary/secondary tetap dipakai pada tombol solid.
Alert primary/secondary dan badge lembut mengikuti brand; success/info/warning/
danger mempertahankan hue status native dengan intensitas tonal yang seimbang.
Teks pesan tetap netral, ikon dan tautan memakai warna status yang terbaca.
Tidak ada tambahan warna environment. Adapter template baru mendeklarasikan empat
seed status native di `brand-palette.css`, lalu memetakan komponennya ke kontrak
bersama `resources/css/brand-feedback.css`; lihat aturan integrasi theme.

Wizard `starter:install` meminta pilihan Tabler, DashCode, atau Vuexy beserta layout.
Vuexy memerlukan archive runtime berlisensi dari owner: verifikasi checksum
`VUEXY_SHA256SUMS`, lalu ekstrak `vuexy.zip` ke `theme-intake/vuexy/` pada host
lokal sebelum instalasi. Archive ini berisi `runtime/`, diabaikan Git pada
repository template, dan tidak tersedia melalui downloader publik. Installer
memvalidasi seluruh file terhadap manifest sebelum mempublikasikannya.
Aset runtime minimum theme open-source diunduh otomatis dari arsip GitHub yang
dipin, diperiksa ukuran dan checksum-nya, lalu dipublikasikan ke
`public/assets/<theme>/`. Vuexy memakai runtime lokal berlisensi yang diverifikasi
terhadap manifest dan tidak memiliki downloader publik. Tidak ada copy template
demo manual; source vendor dan halaman demo DashCode/Vuexy tidak didistribusikan.
Runtime komersial ditujukan untuk project internal yang berada di bawah lisensi
vendor milik owner repository.
Semua theme mempertahankan layout halaman, hierarki konten, jenis dan jumlah
komponen, urutan, grouping, penempatan, serta density yang sama. Perbedaannya
hanya kosmetik dan wrapper yang diwajibkan vendor. Custom integration asset
setiap theme wajib bernama `css/<theme-key>.css` dan `js/<theme-key>.js`.
Archive dikelola terpisah di
[`starterkit-larawire-agentic-template`](https://github.com/aldhi88/starterkit-larawire-agentic-template).

Hasil runtime `public/assets/<theme>/` wajib di-commit bersama project Laravel.
Production menggunakan hasil tersebut dan tidak mengunduh arsip theme.

Untuk menambah theme, taruh distribusi HTML/aset vendor di `theme-intake/<theme-key>/`, lalu instruksikan agent AI:

```text
Integrasikan theme <theme-key> dari theme-intake/<theme-key> sampai siap dipilih installer.
```

Agent wajib menangani audit lisensi, indexing seluruh HTML, filtering aset, seluruh halaman/komponen starter, kedua layout, PowerGrid, dan pengujian. Source demo penuh serta aset vendor tetap hanya di intake lokal/arsip pemilik; indeks, recipe, implementasi, dan peta referensinya masuk ke core package.

### Mode AGENTS AI

Installer menambahkan blok terkelola ke `AGENTS.md` project Laravel. Blok ini
mengarahkan agent AI ke aturan arsitektur, keamanan, testing, UI, theme, dan
development fitur di dalam Composer package. Fitur aplikasi tetap dibuat pada
project Laravel; `vendor/aldhi88/starterkit-larawire-agentic` bersifat read-only.

Secara bawaan, agen memanggil file CSS dan JavaScript lokal satu per satu
melalui Blade. Library khusus halaman hanya dimuat saat diperlukan. Agen
hanya memakai Vite, Laravel Mix, atau alat bundling lain jika pengguna atau
klien memintanya secara eksplisit. Aset PowerGrid sudah siap pakai.

Agen memilih komponen untuk mencegah kesalahan saat mengisi data. Tahun
dipilih dari daftar, tanggal memakai Flatpickr lokal, dan pola input nomor
menyesuaikan format yang sah. Lihat [aturan input](docs/rules/ui-ux.md#input-controls).

Tabel PowerGrid bawaan menampilkan 20 baris per halaman. Tabel buatan
proyek dapat menggunakan `Aldhi88\StarterKit\Support\Starter\StarterTable::footer()`
sebagai nilai `footer` di `setUp()` agar pilihan jumlah barisnya sama.

Untuk filter tanggal PowerGrid gunakan `->params(StarterTable::dateRange(withTime: false))`.
Gunakan `true` untuk waktu hingga menit. Kalender memakai bahasa Indonesia
dan jam 24 jam. Muat Flatpickr lokal sebelum `powergrid.js` seperti di layout bawaan.
Kunci Layar di menu akun tetap tersedia saat penguncian otomatis dimatikan.

Saat memperbarui ke 2.1.5 dari versi lama, sertakan dependensi tabel dengan
`composer update aldhi88/starterkit-larawire-agentic power-components/livewire-powergrid league/commonmark -w`.
Jalankan `php artisan starter:sync` dan `php artisan starter:views-status`.
Gabungkan perubahan menu akun dan pengaturan keamanan jika ada salinan Blade lokal.

## B. Instalasi

### Upgrade dari 1.x ke 2.x

DashCode, Tabler, dan Vuexy tetap tersedia dengan sidebar atau menu atas. Versi 2 memakai PowerGrid 7 dan memuat Tailwind khusus untuk tabel. Dashboard Bootstrap milik proyek tetap dapat digunakan.

1. Di salinan lokal proyek, jalankan `composer require "aldhi88/starterkit-larawire-agentic:^2.0" --with-all-dependencies`. Jika proyek memasang PowerGrid secara langsung dengan batas versi 6, sesuaikan batas tersebut ke `^7.5.1` dalam perubahan yang sama.
2. Tinjau tabel Livewire, tema PowerGrid kustom, dan salinan Blade yang dipublikasikan. Migrasikan API filter, format data, hook komponen, dan template PowerGrid 6 yang dikustom sesuai [panduan PowerGrid 7](https://livewire-powergrid.com/release-notes-and-upgrade/upgrade-guide.html). Untuk layout aplikasi yang dioverride, bandingkan pemuatan CSS dan JavaScript tabel dengan layout paket memakai `php artisan starter:views-status`.
3. Jalankan `php artisan starter:sync` di lokal. Ini memasang aset dan migrasi grup modul serta urutan modul. Uji pencarian, filter, aksi baris, dan paginasi sebelum commit lockfile. Di production gunakan lockfile yang telah diuji dan `php artisan starter:deploy`.

PowerGrid 7 memakai kunci sesi baru. Setelah upgrade, pengguna perlu memilih kembali filter dan urutan sortir tabel satu kali.

### Instalasi local pertama kali

Persiapkan:

1. project Laravel fresh;
2. koneksi database yang benar di `.env`; dan
3. domain lokal utama pada `APP_URL`.

Dari root project Laravel:

```bash
composer require aldhi88/starterkit-larawire-agentic
```

Tidak perlu mengunduh atau menyalin template secara manual. Installer akan
mengunduh aset Tabler dari GitHub setelah theme dipilih dan memvalidasinya
sebelum source atau database project diubah.

Contoh `.env`:

```dotenv
APP_URL=http://company.test

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=company_erp
DB_USERNAME=root
DB_PASSWORD=
```

Jalankan installer:

```bash
php artisan starter:install
```

Wizard meminta theme (Tabler, DashCode, atau Vuexy lokal berlisensi), layout vertical/horizontal, lalu
lima identitas berikut:

| Pertanyaan | Boleh memakai spasi? | Contoh input |
|---|---:|---|
| Nama perusahaan/client | Ya | `PT Maju Bersama` |
| Nama App pertama | Ya | `Human Resources` |
| Domain/subdomain App | Tidak | `hr` |
| Email Superuser | Tidak | `admin@company.test` |
| Password Superuser | Tidak | dimasukkan melalui prompt tersembunyi |

Setelah App pertama ditentukan, wizard menawarkan **CMS opsional**. Pilihan
**Tidak** (default saat menekan Enter) mempertahankan landing page di domain utama dan satu App dashboard.
Pilihan **Ya** menambahkan App kedua bernama CMS pada `cms.<domain-utama>`;
App pertama tetap menggunakan nama dan subdomain yang dipilih pengguna.
Subdomain `cms` disediakan khusus untuk CMS dan tidak dapat dipakai sebagai App
dashboard pertama.

CMS menyediakan pengelolaan postingan, halaman, Card universal beserta masing-masing
kategorinya, pustaka media, galeri, susunan menu, kategori menu, dan moderasi
komentar. Seluruh tabelnya memakai prefix `cms_`. Tampilan website publik
dikembangkan sendiri oleh programmer; CMS menyediakan data kontennya.

Pada proyek yang sudah memakai LaraWire, perbarui package sesuai batas versi di
`composer.json`. Update Composer sendiri mempertahankan pilihan CMS proyek.
Untuk mengaktifkannya kemudian, jalankan di local:

```bash
composer update aldhi88/starterkit-larawire-agentic
php artisan starter:cms --dry-run
php artisan starter:cms
```

Perintah ini memeriksa benturan source, menjalankan hanya migration CMS bawaan, menampilkan
rencana sinkronisasi registry, dan menambahkan CMS ke daftar App. Instalasi ulang
tidak diperlukan. Commit source host yang dihasilkan bersama App lalu gunakan
`starter:deploy` untuk production. Tanpa pilihan CMS, source dan migration CMS
tidak dipublikasikan. Landing bawaan menampilkan tautan dokumentasi penggunaan CMS
di `/cms/documentation` hanya ketika CMS terpasang.
Lihat [panduan mapping dan penggunaan data CMS](docs/cms.md) untuk kontrak reader,
Card, media, galeri, dan menu.

Untuk domain App, masukkan hanya bagian subdomain tanpa titik dan tanpa domain
utama. Contoh `hr` akan menjadi `hr.company.test` jika `APP_URL` menggunakan
`company.test`.

Installer menjelaskan perubahan destruktif, mengonfirmasi `APP_URL`, menjalankan
wizard identitas, mengonfirmasi koneksi database, lalu memeriksa source Laravel.
Jika database yang dikonfirmasi belum ada, installer membuatnya otomatis selama
akun database memiliki izin `CREATE DATABASE`. SQLite juga dibuat otomatis jika
file database belum ada. Jika source tidak lagi fresh, instalasi berhenti sebelum
mengubah file atau data. Jika source fresh sudah menjalankan migration, installer
meminta satu konfirmasi tambahan.

Username Superuser selalu `superuser`. Password hanya dibaca melalui prompt
tersembunyi, langsung disimpan sebagai hash, dan tidak pernah ditulis ke `.env`,
argumen command, log, atau file sementara.

Password local boleh sederhana agar development praktis, tetapi tetap wajib
diisi dan dikonfirmasi. Saat `starter:deploy` perlu membuat Superuser pada
database production kosong, password wajib minimal 6 karakter serta mengandung
huruf besar, huruf kecil, dan angka.

Installer otomatis menjalankan validasi keamanan internal dan seluruh test
aplikasi sebelum me-reset database target. Tidak ada command verifikasi tambahan
yang perlu dijalankan manual. Jika verifikasi gagal, instalasi dihentikan, perubahan file
dikembalikan, dan database target belum disentuh. Jika kegagalan terjadi setelah
database di-reset, installer mengembalikan kondisi database kosong atau struktur
migration fresh bawaan Laravel.

Instalasi menjalankan `migrate:fresh`; seluruh tabel dan data pada database yang
dipilih akan dihapus.

### Reset dan instal ulang di local

Gunakan hanya jika seluruh aplikasi lama memang ingin dibuang dan dibuat ulang:

```bash
php artisan starter:reset
```

Command ini menampilkan peringatan keras, lalu menjalankan wizard instalasi yang
sama. Jika disetujui, seluruh database, source App pada boundary `Apps`, asset
App, upload logo/foto starterkit, role, user, pengaturan, menu, dan log aktivitas
lama akan dihapus. Jangan gunakan command ini untuk update rutin atau production.

### Menggunakan database kosong baru setelah starterkit terpasang

Jangan jalankan installer fresh lagi. Ubah `.env`, kemudian bangun ulang data
starter menggunakan:

```bash
php artisan starter:sync
```

Jika database baru masih kosong, sync menjalankan migration lalu meminta email
dan password Superuser baru melalui prompt tersembunyi.

### Sinkronisasi local

Jalankan setelah mengubah konfigurasi App, route, module, menu, migration, atau
pilihan theme/layout:

```bash
php artisan starter:sync
```

Sync juga memverifikasi recipe theme dan mempublikasikan asset package,
PowerGrid, dan Livewire. Tidak ada command publish asset terpisah. Commit hasil
`public/assets/<theme>/`. Jika cache aset local belum tersedia, sync dapat
mengunduh ulang arsip GitHub yang terverifikasi.

### Update starterkit di local

```bash
composer update aldhi88/starterkit-larawire-agentic
php artisan starter:sync
```

Periksa dan commit `composer.json` serta `composer.lock` pada repository
aplikasi Laravel.

### Custom view bawaan starterkit

Jangan edit file di `vendor/`. Untuk mulai melakukan custom view pada theme
aktif, publish salinan yang dimiliki project:

```bash
php artisan starter:views-publish
```

Override disimpan per theme di
`resources/views/vendor/starterkit-larawire/<theme>/starter/` dan harus
di-commit bersama project. `composer update` tidak pernah menimpa file tersebut.
Setelah package diperbarui, periksa perbedaannya:

```bash
php artisan starter:views-status
php artisan starter:views-replace --dry-run
```

Status membedakan view yang masih sama, sudah dicustom, memiliki update, atau
konflik antara custom project dan package terbaru. Untuk mengembalikan view
tertentu ke default package, jalankan:

```bash
php artisan starter:views-replace auth/login.blade.php
```

Command replace menampilkan rencana, meminta konfirmasi, dan membuat backup di
`storage/app/starter/backups/views/` sebelum menulis atau menghapus file.
Gunakan `--force` hanya pada otomasi local yang memang mengizinkan penggantian.
Command publish dan replace yang menulis file ditolak di production. Custom
view tetap wajib mempertahankan kontrak Livewire, authorization, validasi,
aksesibilitas, dan responsive theme aktif.

### Deployment production pertama kali

```bash
git clone <repository-laravel> <folder-project>
cd <folder-project>
cp .env.example .env
# atur APP_URL, database, mailer pengirim email, secret production, serta pertahankan STARTER_THEME dan STARTER_LAYOUT dari local
composer install --no-dev --optimize-autoloader
php artisan starter:deploy
```

Arahkan domain utama dan subdomain App ke `<folder-project>/public`.
`STARTER_THEME` dan `STARTER_LAYOUT` wajib sama dengan pilihan di local. Kedua
nilai ini tetap berada di `.env` local dan production agar tidak membutuhkan
file konfigurasi tambahan. Production tidak mengunduh arsip GitHub atau
menyiapkan `theme-intake/`: server memakai aset runtime theme terpilih yang
sudah dihasilkan oleh `starter:sync` dan di-commit dari local ke
`public/assets/<theme>/`.

### Update production berkala

```bash
git pull --ff-only
composer install --no-dev --optimize-autoloader
php artisan starter:deploy
```

Production memakai versi package yang terkunci di `composer.lock` project
Laravel. `starter:deploy` khusus production dan melakukan preflight lengkap:
environment production, debug mati, HTTPS, cookie aman, domain, theme/layout
eksplisit, mailer pengirim email (bukan `log`/`array`), queue connection eksplisit
selain `null`, aset runtime theme dari repository, extension, directory runtime,
koneksi database, migration, registry App, cache, dan `queue:restart` sebagai
langkah terakhir. Pada setiap run, `APP_DOMAIN`, `SESSION_DOMAIN`,
`SESSION_COOKIE`, dan `SESSION_SECURE_COOKIE` di `.env` diselaraskan otomatis
dari `APP_URL`; bila berubah, command mengulang proses dengan konfigurasi baru
sebelum preflight.
Pada database production pertama yang masih kosong, command meminta kredensial
Superuser melalui prompt aman. Jika preflight gagal, deployment berhenti sebelum
mutation. `starter:sync` dan `starter:reset` ditolak di production.

### Command Starterkit

Sebelum instalasi tersedia `starter:install`. Setelah instalasi berhasil:

| Command | Kegunaan |
|---|---|
| `starter:reset` | Menghapus instalasi lama dan mengulang wizard; hanya local |
| `starter:sync` | Menyelaraskan source developer ke database local |
| `starter:app` | Membuat App/subdomain baru melalui wizard |
| `starter:cms` | Menambahkan CMS opsional di local tanpa menghapus data aplikasi |
| `starter:views-publish` | Menyalin view theme aktif ke area override project |
| `starter:views-status` | Membandingkan override project dengan package aktif |
| `starter:views-replace` | Mengembalikan override terpilih ke default dengan backup |
| `starter:deploy` | Deploy production dengan preflight lengkap |

## C. Gateway API Opsional

Gateway API nonaktif secara default. Aktifkan melalui `.env`:

```dotenv
STARTER_API_ENABLED=true
```

Kemudian jalankan:

```bash
php artisan starter:sync
```

Route API App berada di `routes/apps/<app>.api.php` dan tersedia pada
`api.<APP_DOMAIN>/<app>` tanpa tambahan prefix `/api`. Setiap endpoint tetap
wajib memiliki authentication, authorization, validation, dan rate limit yang
jelas. Dokumentasi API production hanya dapat diakses Superuser.

## Dokumentasi

README ini adalah panduan ringkas GitHub. Panduan instalasi, arsitektur App,
authorization, workflow local, Agentic AI, deployment production, Gateway API,
dan troubleshooting tersedia di
[website dokumentasi resmi](https://starterkit-larawire.altekno.id/docs).
Aturan teknis untuk agent dan contributor tetap tersedia di `docs/` package.

## Lisensi

Source tersedia untuk instalasi, modifikasi, dan deployment aplikasi internal
sesuai [LICENSE](LICENSE). Menjual, melisensikan ulang, atau mempublikasikan
ulang package/starter yang bersaing tidak diizinkan. Komponen pihak ketiga tetap
mengikuti lisensinya masing-masing; lihat
[THIRD_PARTY_NOTICES.md](THIRD_PARTY_NOTICES.md).

Livewire minimum: **4.4.12** (perbaikan authorization advisory GHSA-mhf7-xp6r-6qrc).

Setelah memperbarui paket, jalankan `php artisan starter:sync` agar ketiga
WAV dan pemutar JavaScript diperbarui bersama. Kunci preferensi lama tetap
berlaku dan file pribadi tetap berada di penyimpanan privat.

### Activity Log integration

See [audit logging](docs/rules/audit-logging.md#noise-control-and-integration) for per-model technical-attribute exclusions, human-readable labels, categories, explicit automated actors, opt-in repeated-access aggregation, transaction boundaries, and the additive migration/upgrade procedure.
