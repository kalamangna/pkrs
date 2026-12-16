# Portal PKRS UPT RSUD Sinjai

Aplikasi web Portal Inovasi dan Promosi Kesehatan Rumah Sakit UPT RSUD Sinjai berbasis Laravel untuk mengelola publikasi inovasi layanan, materi edukasi kesehatan, serta pelaporan kegiatan PKRS.

## Fitur Utama

- Publikasi inovasi layanan dan katalog materi edukasi kesehatan UPT RSUD Sinjai
- Pengelompokan materi berdasarkan kategori dengan pelacakan klik dan kunjungan
- Pelaporan kegiatan PKRS serta pencatatan log aktivitas pengguna

## Prasyarat Sistem

- PHP 8.3 atau lebih baru dengan ekstensi `gd`, `mbstring`, `pdo_sqlite`, atau `pdo_mysql`
- Composer 2
- Node.js 20 atau lebih baru dan npm
- SQLite untuk pengembangan lokal atau MySQL 8.0 maupun MariaDB 10.6 untuk produksi

## Langkah Instalasi

```bash
composer setup
php artisan storage:link
php artisan migrate --seed
```

## Perintah Operasional Utama

```bash
# Jalankan server pengembangan lokal dan Vite secara bersamaan
composer dev

# Jalankan pengujian otomatis
composer test

# Kompilasi aset produksi
npm run build
```
