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
                'logo_path' => 'images/logo-ikanlele.png',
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
            [
                'slug' => 'kopi-panas',
                'title' => 'KOPI PANAS',
                'subtitle' => 'Kolaborasi Penerbitan Penjaminan Pelayanan di RSUD Sinjai',
                'description' => null,
                'logo_path' => null,
                'target_url' => 'https://sites.google.com/view/inovasikopipanas/beranda?authuser=6',
                'is_external' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'slug' => 'hai-sinta-and-syifa-on-care',
                'title' => 'Hai SINTA AND SYIFA on Care',
                'subtitle' => null,
                'description' => null,
                'logo_path' => null,
                'target_url' => 'https://www.canva.com/design/DAHP2fjrbVg/JRItlb7v3rbO-0UH_e5x3A/view',
                'is_external' => true,
                'is_active' => true,
                'sort_order' => 4,
            ],
            [
                'slug' => 'bintang-ke-sinjai',
                'title' => 'BINTANG KE SINJAI',
                'subtitle' => 'Percepatan Penurunan Stunting dan Wasting',
                'description' => null,
                'logo_path' => null,
                'target_url' => 'https://sites.google.com/view/inovasi-bintang-kesinjai/beranda',
                'is_external' => true,
                'is_active' => true,
                'sort_order' => 5,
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
