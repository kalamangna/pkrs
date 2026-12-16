<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Material;
use App\Models\MaterialItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class MaterialSeeder extends Seeder
{
    public function run(): void
    {
        $featuredMaterials = [
            [
                'category_slug' => 'edukasi-bayi-dan-anak',
                'title' => 'Edukasi Bayi dan Anak',
                'slug' => 'edukasi-bayi-dan-anak',
                'type' => 'leaflet',
                'description' => 'Kumpulan leaflet panduan kesehatan bayi dan anak UPT RSUD Sinjai.',
                'clicks_count' => 31,
                'items' => [
                    ['label' => 'Leaflet Bagian 1', 'source_type' => 'drive_file', 'external_url' => 'https://drive.google.com/file/d/1tnNVNy8ZPi1erPrciRqURsdI4VvbYJ6A/preview'],
                    ['label' => 'Leaflet Bagian 2', 'source_type' => 'drive_file', 'external_url' => 'https://drive.google.com/file/d/1ve-l_o0vbk2dbGW4uQAmcmQT_KDHpoUy/preview'],
                    ['label' => 'Leaflet Bagian 3', 'source_type' => 'drive_file', 'external_url' => 'https://drive.google.com/file/d/1my0RUqRFNyG0WDL3N-nUK8mkmUVOfyzf/preview'],
                ],
            ],
            [
                'category_slug' => 'edukasi-gizi',
                'title' => 'Wortel',
                'slug' => 'wortel',
                'type' => 'video',
                'description' => 'Video edukasi manfaat gizi wortel untuk kesehatan tubuh dan mata.',
                'clicks_count' => 6,
                'items' => [
                    ['label' => 'Video Edukasi Wortel', 'source_type' => 'youtube', 'external_url' => 'https://www.youtube-nocookie.com/embed/ZrcfjOwk1-4?rel=0', 'aspect_ratio' => 'portrait'],
                ],
            ],
            [
                'category_slug' => 'edukasi-mata',
                'title' => 'Katarak',
                'slug' => 'katarak',
                'type' => 'video',
                'description' => 'Video edukasi mengenal gejala, pencegahan, dan penanganan katarak.',
                'clicks_count' => 5,
                'items' => [
                    ['label' => 'Video Edukasi Katarak', 'source_type' => 'youtube', 'external_url' => 'https://www.youtube-nocookie.com/embed/15pVKs_78Po?rel=0', 'aspect_ratio' => 'portrait'],
                ],
            ],
            [
                'category_slug' => 'edukasi-berhenti-merokok',
                'title' => 'Edukasi Berhenti Merokok',
                'slug' => 'edukasi-berhenti-merokok',
                'type' => 'leaflet',
                'description' => 'Leaflet panduan langkah praktis berhenti merokok dan menjaga kesehatan paru.',
                'clicks_count' => 8,
                'items' => [
                    ['label' => 'Leaflet Berhenti Merokok', 'source_type' => 'drive_file', 'external_url' => 'https://drive.google.com/file/d/1VyyWupv6eVUgrxtf4U4_jc32Ks6ONHHk/preview'],
                ],
            ],
            [
                'category_slug' => 'edukasi-alat-medik',
                'title' => 'Alat Medik',
                'slug' => 'alat-medik',
                'type' => 'leaflet',
                'description' => 'Leaflet pengenalan penggunaan alat medik bagi pasien dan keluarga.',
                'clicks_count' => 3,
                'items' => [
                    ['label' => 'Leaflet Alat Medik', 'source_type' => 'drive_file', 'external_url' => 'https://drive.google.com/file/d/1ZRkRADRICB84ZvZsGzDQsY7Hw8ZgsSgK/preview'],
                ],
            ],
            [
                'category_slug' => 'edukasi-jantung',
                'title' => 'Mitos Atau Fakta Jantung Koroner',
                'slug' => 'mitos-atau-fakta-jantung-koroner',
                'type' => 'video',
                'description' => 'Video penjelasan mitos dan fakta seputar penyakit jantung koroner.',
                'clicks_count' => 1,
                'items' => [
                    ['label' => 'Video Jantung Koroner', 'source_type' => 'youtube', 'external_url' => 'https://www.youtube-nocookie.com/embed/uOqpAVfgNjI?rel=0', 'aspect_ratio' => 'portrait'],
                ],
            ],
        ];

        $seededDriveIds = [];

        foreach ($featuredMaterials as $data) {
            $category = Category::query()->where('slug', $data['category_slug'])->first();
            if (! $category) {
                continue;
            }

            $material = Material::query()->updateOrCreate(
                ['slug' => $data['slug']],
                [
                    'category_id' => $category->id,
                    'title' => $data['title'],
                    'type' => $data['type'],
                    'description' => $data['description'],
                    'is_active' => true,
                    'clicks_count' => $data['clicks_count'],
                ]
            );

            $material->items()->delete();
            foreach ($data['items'] as $index => $item) {
                if (preg_match('#/file/d/([a-zA-Z0-9_-]+)#', $item['external_url'], $m)) {
                    $seededDriveIds[$m[1]] = true;
                }

                MaterialItem::query()->create([
                    'material_id' => $material->id,
                    'label' => $item['label'],
                    'source_type' => $item['source_type'],
                    'external_url' => $item['external_url'],
                    'aspect_ratio' => $item['aspect_ratio'] ?? 'auto',
                    'sort_order' => $index + 1,
                ]);
            }
        }

        // Impor seluruh file leaflet dari folder Google Drive per kategori
        $jsonPath = database_path('seeders/data/gdrive_materials.json');
        if (! is_file($jsonPath)) {
            return;
        }

        $folderMap = json_decode((string) file_get_contents($jsonPath), true) ?: [];
        $categoriesBySlug = Category::query()->get()->keyBy('slug');

        foreach ($folderMap as $categorySlug => $files) {
            $category = $categoriesBySlug->get($categorySlug);
            if (! $category || ! is_array($files)) {
                continue;
            }

            foreach ($files as $file) {
                $fileId = $file['id'] ?? null;
                $rawName = trim((string) ($file['name'] ?? ''));
                if (! $fileId || $rawName === '' || isset($seededDriveIds[$fileId])) {
                    continue;
                }

                $seededDriveIds[$fileId] = true;
                $title = preg_replace('/\.pdf$/i', '', $rawName) ?: $rawName;
                $previewUrl = 'https://drive.google.com/file/d/'.$fileId.'/preview';

                // Lewati jika URL preview ini sudah ada di material_items
                $alreadyExists = MaterialItem::query()->where('external_url', $previewUrl)->exists();
                if ($alreadyExists) {
                    continue;
                }

                $baseSlug = Str::slug($title) ?: 'materi';
                $slug = $baseSlug;
                $counter = 2;
                while (Material::query()->where('slug', $slug)->exists()) {
                    $slug = "{$baseSlug}-{$counter}";
                    $counter++;
                }

                $material = Material::query()->create([
                    'category_id' => $category->id,
                    'title' => $title,
                    'slug' => $slug,
                    'type' => 'leaflet',
                    'description' => null,
                    'is_active' => true,
                    'clicks_count' => 0,
                ]);

                MaterialItem::query()->create([
                    'material_id' => $material->id,
                    'label' => 'Leaflet PDF',
                    'source_type' => 'drive_file',
                    'external_url' => $previewUrl,
                    'sort_order' => 1,
                ]);
            }
        }
    }
}
