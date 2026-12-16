# Portal PKRS UPT RSUD Sinjai — IKAN LELE

Aplikasi web Portal Promosi Kesehatan Rumah Sakit UPT RSUD Sinjai dengan fokus inovasi IKAN LELE (Informasi Kesehatan Melalui Leaflet Elektronik) berbasis Laravel.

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

## Kredensial Awal Admin
- URL Login: `/login`
- Username: `kalamangna`
- Kata sandi: `Syazani`
