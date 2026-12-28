<?php

namespace Database\Seeders;

use App\Models\Innovation;
use Illuminate\Database\Seeder;

class InnovationSeeder extends Seeder
{
    public function run(): void
    {
        $innovations = [
            [
                'slug' => 'ikan-lele',
                'title' => 'IKAN LELE',
                'subtitle' => 'Informasi Kesehatan Melalui Leaflet Elektronik',
                'description' => 'Leaflet dan video edukasi kesehatan berbasis scan QR Code.',
                'logo_path' => null,
                'target_url' => '/ikanlele',
                'is_external' => false,
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'slug' => 'sapa-lansia',
                'title' => 'SAPA LANSIA',
                'subtitle' => 'Pelayanan Kesehatan bagi Warga Lanjut Usia',
                'description' => null,
                'logo_path' => null,
                'target_url' => 'https://sites.google.com/view/sapa-lansia/beranda?authuser=6',
                'is_external' => true,
                'is_active' => true,
                'sort_order' => 2,
            ],
        ];

        foreach ($innovations as $item) {
            Innovation::query()->updateOrCreate(
                ['slug' => $item['slug']],
                $item
            );
        }
    }
}
