# Catatan Perubahan

Semua perubahan penting pada proyek ini dicatat dalam berkas ini dengan format Keep a Changelog.

## [1.1.5] - 2026-12-17
### Diubah
- Perbaikan: Pemulihan berkas `public/images/meta.png` (`1640x924`) dan penyesuaian dimensi `og:image:width` serta `og:image:height` pada `resources/views/layouts/app.blade.php`.

## [1.1.4] - 2026-12-17
### Diubah
- Perbaikan: Penyempurnaan komposisi visual `public/images/meta.png` (`1200x630`), penambahan tag `og:image:type`, `og:image:alt`, dan `twitter:image:alt` pada `resources/views/layouts/app.blade.php`.

### Dihapus
- Dihapus: View bawaan `resources/views/welcome.blade.php` yang tidak digunakan.

## [1.1.3] - 2026-12-17
### Diubah
- Perbaikan: Penambahan tag `<link rel="canonical">`, `og:locale`, `og:site_name`, dimensi `og:image` (`1200x630`), penyelarasan `og:url`, serta penetapan `og:type` menjadi `article` pada halaman detail materi edukasi.

## [1.1.2] - 2026-12-17
### Diubah
- Perbaikan: Penyelarasan sistem desain (`@theme` di `resources/css/app.css`), ritme spasi skala 4px, bobot tipografi, `tabular-nums`, penyeragaman *copy* UI/empty state, serta pemolesan konfigurasi Chart.js pada halaman publik, login, komponen Blade, dan panel admin.
- Diubah: Penggantian ilustrasi hero Portal PKRS (`portal-hero.svg`) dan IKAN LELE (`ikanlele-hero.svg`) ke vektor SVG ringan, pembaruan banner pratinjau `meta.png` (`1200x630`), penghapusan logo pada kartu inovasi portal, form inovasi, dan dasbor inovasi, serta penambahan atribut `autocomplete` pada form login.

### Dihapus
- Dihapus: Berkas gambar lama `public/images/ikanlele.png` (`1.7 MB`) yang digantikan oleh `public/images/ikanlele-hero.svg`.

## [1.1.1] - 2026-12-16
### Diubah
- Dokumentasi: Standarisasi struktur `README.md` dengan bagian `Fitur Utama`, `Prasyarat Sistem`, `Langkah Instalasi` menggunakan `composer setup`, dan blok `Perintah Operasional Utama`.

## [1.1.1] - 2026-12-16
### Ditambahkan
- Perbaikan: Pencatatan aktivitas login dan logout admin dengan objek `Autentikasi` pada **Log Aktivitas**.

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
