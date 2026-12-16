# Catatan Perubahan

Semua perubahan penting pada proyek ini dicatat dalam berkas ini dengan format Keep a Changelog.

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
