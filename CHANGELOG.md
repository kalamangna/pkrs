# Catatan Perubahan

Catatan perubahan versi proyek dalam format Keep a Changelog.

## [1.1.6] - 2026-12-28
### Ditambahkan
- Menambah focus trap, fokus awal ke tombol `Batal`, `aria-labelledby`, dan restore focus pada `resources/views/components/confirm-modal.blade.php`.
- Menambah header `Content-Security-Policy-Report-Only` pada `app/Http/Middleware/SecurityHeaders.php` dan memperluas uji otorisasi `innovation_admin` pada `tests/Feature/PortalAndAdminTest.php`.
- Menambah tampilan kartu ponsel (`md:hidden`) untuk `resources/views/admin/activity-logs/index.blade.php` dan aturan `prefers-reduced-motion: reduce` pada `resources/css/app.css`.

### Diubah
- Memisahkan `chart.js/auto` ke entry Vite `resources/js/admin-charts.js` yang membaca token `@theme` sehingga bundle JS publik turun dari `270.69 kB` ke `54.34 kB`.
- Menghapus bundel font `Instrument Sans` tak terpakai di `vite.config.js`, memangkas Google Fonts ke bobot `400;500;600`, dan meng-cache hitungan `VisitLog` footer selama 60 detik.
- Melengkapi `:title` pada `iframe` pembaca materi, `<label class="sr-only">` pencarian admin, `:id`/`:for` dinamis lampiran materi, `aria-invalid`/`aria-describedby`/`role="alert"` error form, `aria-controls` menu mobile, `aria-hidden="true"` pada 16 ikon SVG, serta fokus/ukuran sentuh toggle password dan status badge.
- Menyesuaikan `viewport-fit=cover`, `min-h-dvh`, safe-area inset, paginasi `320px`, kartu Super Admin dashboard, dan `print:border-0` laporan STARKES.
- Memperjelas modal konfirmasi hapus dengan nama objek, langkah pemulihan error kategori, empty state kosong vs hasil filter, helper text form, dan prosa `README.md` serta `CHANGELOG.md`.
- Menyelaraskan komponen `alert` dan `badge` ke token `@theme`, menghapus `<meta name="title">` duplikat, menghapus tag sosial pada halaman login `noindex`, dan menghapus logika upload `logo` mati di `InnovationController`.

## [1.1.5] - 2026-12-17
### Diubah
- Memulihkan `public/images/meta.png` (`1640x924`) dan menyesuaikan `og:image:width` serta `og:image:height` di `resources/views/layouts/app.blade.php`.

## [1.1.4] - 2026-12-17
### Diubah
- Memperbarui komposisi `public/images/meta.png` (`1200x630`) serta menambah `og:image:type`, `og:image:alt`, dan `twitter:image:alt` di `resources/views/layouts/app.blade.php`.

### Dihapus
- Menghapus `resources/views/welcome.blade.php` yang tidak terpakai.

## [1.1.3] - 2026-12-17
### Diubah
- Menambah `<link rel="canonical">`, `og:locale`, `og:site_name`, dan dimensi `og:image` (`1200x630`) di layout publik, menyelaraskan `og:url`, serta menetapkan `og:type` `article` pada detail materi.

## [1.1.2] - 2026-12-17
### Diubah
- Menyelaraskan token `@theme` di `resources/css/app.css`, spasi 4px, bobot tipografi, `tabular-nums`, teks UI, dan konfigurasi Chart.js pada halaman publik, login, komponen Blade, serta panel admin.
- Mengganti hero Portal PKRS (`portal-hero.svg`) dan IKAN LELE (`ikanlele-hero.svg`) ke SVG, memperbarui `meta.png` (`1200x630`), menghapus logo pada kartu, form, dan dasbor inovasi, serta menambah `autocomplete` di form login.

### Dihapus
- Menghapus `public/images/ikanlele.png` (`1.7 MB`) setelah `public/images/ikanlele-hero.svg` menggantikannya.

## [1.1.1] - 2026-12-16
### Ditambahkan
- Mencatat aktivitas login dan logout admin dengan objek `Autentikasi` pada Log Aktivitas.

### Diubah
- Menstandarkan `README.md` menjadi empat bagian: `Fitur Utama`, `Prasyarat Sistem`, `Langkah Instalasi`, dan `Perintah Operasional Utama`.

## [1.1.0] - 2026-12-16
### Ditambahkan
- Fitur: Halaman **Profil Akun** (`/admin/profile`) bagi Super Admin dan Admin Inovasi untuk memperbarui nama petugas serta mengganti kata sandi sendiri dengan verifikasi password saat ini.
- Fitur: Modul **Log Aktivitas** (`/admin/activity-logs`) khusus Super Admin beserta tabel `activity_logs` yang mencatat penambahan, pembaruan, perubahan status, dan penghapusan data oleh seluruh admin.

### Diubah
- Perbaikan: Menambahkan `sticky top-0 z-20` dan `min-w-0` pada topbar panel admin agar tombol menu dan judul halaman tetap rapi di ponsel dan tablet.

## [1.0.5] - 2026-12-16
### Keamanan
- Keamanan: Penambahan middleware `SecurityHeaders` (`X-Frame-Options`, `X-Content-Type-Options`, `Referrer-Policy`, `Permissions-Policy`, HSTS), pembatasan skema `url:http,https` pada tautan eksternal/media sosial, penolakan URL *protocol-relative* pada inovasi, pembatasan scope `existing_id` lampiran materi, dan panjang minimal kata sandi 8 karakter.

### Diubah
- Diubah: Perapian footer mobile (statistik kunjungan, tombol login ringkas, `min-h-dvh`), penyederhanaan halaman login beserta meta tag, penyelarasan judul/meta publik, perapian kartu inovasi, hero/kartu IKAN LELE, katalog, detail materi, serta penyesuaian aset `public/images/` (`logo.png`, `ikanlele.png`, `meta.png`).

## [1.0.4] - 2026-12-16
### Ditambahkan
- Fitur: Tombol hamburger navigasi pada header publik untuk tampilan ponsel agar header tetap satu baris ringkas.

## [1.0.3] - 2026-12-16
### Diubah
- Perbaikan: Penyesuaian `og:image` dan `twitter:image` ke `meta.png` serta pemadatan `meta_description` pada halaman publik.

## [1.0.2] - 2026-12-16
### Diubah
- Konfigurasi: Menyertakan aset terkompilasi `public/build` ke dalam repositori Git untuk deployment produksi.

## [1.0.1] - 2026-12-16
### Diubah
- Dokumentasi: Penghapusan kredensial awal admin serta penyesuaian judul dan deskripsi umum Portal PKRS UPT RSUD Sinjai pada `README.md`.

## [1.0.0] - 2026-12-16
### Ditambahkan
- Fitur: Halaman depan Portal PKRS UPT RSUD Sinjai pada rute utama dengan daftar inovasi RSUD Sinjai serta modul IKAN LELE pada awalan rute `/ikanlele`.
- Fitur: Katalog publik materi edukasi dengan pencarian, filter kategori, filter tipe leaflet atau video, rasio video adaptif potret 9:16 dan lanskap 16:9, jumlah dibaca per materi, serta halaman pembaca detail multi-lampiran.
- Fitur: Rute pendek QR Code `/ikanlele/q/{kode}` untuk portal utama dan tiap kategori beserta pencatatan kunjungan scan QR otomatis.
- Fitur: Panel admin terautentikasi berbasis peran Super Admin dan Admin Inovasi di `/admin` mencakup dasbor statistik, manajemen inovasi, manajemen kategori dan unduh QR Code PNG serta SVG, manajemen materi dengan unggah berkas lokal atau tautan eksternal, manajemen pengguna, pengaturan portal, serta laporan resmi PKRS STARKES dengan pratinjau PDF berlogo Pemerintah Kabupaten Sinjai.
- Fitur: Seeder awal berisi 5 inovasi aktif, 26 kategori edukasi kesehatan, 140 materi dengan 142 lampiran, pengaturan instansi, dan akun admin PKRS.
