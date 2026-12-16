# Portal PKRS UPT RSUD Sinjai

Aplikasi web Portal Inovasi dan Promosi Kesehatan Rumah Sakit UPT RSUD Sinjai berbasis Laravel untuk mengelola publikasi inovasi layanan, materi edukasi kesehatan, serta pelaporan kegiatan PKRS.

## Prasyarat Sistem
- PHP 8.2 atau lebih baru dengan ekstensi `gd`, `mbstring`, `pdo_sqlite` atau `pdo_mysql`
- Composer 2
- Node.js 20 atau lebih baru

## Langkah Instalasi
```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
php artisan storage:link
php artisan migrate --seed
npm run build
```

## Perintah Operasional Utama
- Jalankan server pengembangan lokal: `php artisan serve`
- Jalankan pengujian fitur: `php artisan test`
- Kompilasi aset produksi: `npm run build`
