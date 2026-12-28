# Portal PKRS UPT RSUD Sinjai

Aplikasi web Laravel untuk mempublikasikan inovasi layanan, mengelola materi edukasi kesehatan, dan menyusun laporan PKRS UPT RSUD Sinjai.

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
# Jalankan server lokal dan Vite
composer dev

# Jalankan pengujian otomatis
composer test

# Kompilasi aset produksi
npm run build
```
