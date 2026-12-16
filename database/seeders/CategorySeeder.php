<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Edukasi dalam Bahasa Daerah', 'slug' => 'edukasi-bahasa-daerah', 'qr_code' => 'bahasa-daerah', 'description' => 'Materi edukasi kesehatan berbahasa daerah setempat'],
            ['name' => 'Edukasi Bayi dan Anak', 'slug' => 'edukasi-bayi-dan-anak', 'qr_code' => 'bayi-anak', 'description' => 'Panduan kesehatan, tumbuh kembang, dan perawatan bayi serta anak'],
            ['name' => 'Edukasi Berhenti Merokok', 'slug' => 'edukasi-berhenti-merokok', 'qr_code' => 'berhenti-merokok', 'description' => 'Informasi bahaya rokok dan langkah berhenti merokok'],
            ['name' => 'Edukasi Donor Darah', 'slug' => 'edukasi-donor-darah', 'qr_code' => 'donor-darah', 'description' => 'Syarat, manfaat, dan prosedur donor darah'],
            ['name' => 'Edukasi Gizi', 'slug' => 'edukasi-gizi', 'qr_code' => 'gizi', 'description' => 'Panduan gizi seimbang, diet penyakit, dan nutrisi keluarga'],
            ['name' => 'Edukasi HIV AIDS', 'slug' => 'edukasi-hiv-aids', 'qr_code' => 'hiv-aids', 'description' => 'Informasi pencegahan, penularan, dan penanganan HIV AIDS'],
            ['name' => 'Edukasi Jantung', 'slug' => 'edukasi-jantung', 'qr_code' => 'jantung', 'description' => 'Pencegahan dan perawatan penyakit jantung serta pembuluh darah'],
            ['name' => 'Edukasi Jenis Pelayanan RS', 'slug' => 'edukasi-jenis-pelayanan-rs', 'qr_code' => 'pelayanan-rs', 'description' => 'Informasi alur layanan dan fasilitas UPT RSUD Sinjai'],
            ['name' => 'Edukasi Kesehatan Jiwa', 'slug' => 'edukasi-kesehatan-jiwa', 'qr_code' => 'kesehatan-jiwa', 'description' => 'Panduan menjaga kesehatan mental dan dukungan psikososial'],
            ['name' => 'Edukasi Kulit dan Kelamin', 'slug' => 'edukasi-kulit-dan-kelamin', 'qr_code' => 'kulit-kelamin', 'description' => 'Informasi kesehatan kulit, infeksi, dan perawatan dermatologi'],
            ['name' => 'Edukasi Laboratorium', 'slug' => 'edukasi-laboratorium', 'qr_code' => 'laboratorium', 'description' => 'Persiapan dan penjelasan pemeriksaan laboratorium klinik'],
            ['name' => 'Edukasi Mata', 'slug' => 'edukasi-mata', 'qr_code' => 'mata', 'description' => 'Informasi kesehatan mata, katarak, dan gangguan penglihatan'],
            ['name' => 'Edukasi Paru', 'slug' => 'edukasi-paru', 'qr_code' => 'paru', 'description' => 'Pencegahan dan penanganan penyakit saluran pernapasan dan paru'],
            ['name' => 'Edukasi Patient Safety', 'slug' => 'edukasi-patient-safety', 'qr_code' => 'patient-safety', 'description' => 'Keselamatan pasien selama menjalani perawatan di rumah sakit'],
            ['name' => 'Edukasi Penyakit Dalam', 'slug' => 'edukasi-penyakit-dalam', 'qr_code' => 'penyakit-dalam', 'description' => 'Informasi diabetes, hipertensi, ginjal, dan penyakit dalam lainnya'],
            ['name' => 'Edukasi Perawatan', 'slug' => 'edukasi-perawatan', 'qr_code' => 'perawatan', 'description' => 'Panduan perawatan pasien rawat inap dan perawatan di rumah'],
            ['name' => 'Edukasi PPI', 'slug' => 'edukasi-ppi', 'qr_code' => 'ppi', 'description' => 'Pencegahan dan pengendalian infeksi, cuci tangan, serta etika batuk'],
            ['name' => 'Edukasi THT', 'slug' => 'edukasi-tht', 'qr_code' => 'tht', 'description' => 'Informasi kesehatan telinga, hidung, dan tenggorokan'],
            ['name' => 'Edukasi Urologi', 'slug' => 'edukasi-urologi', 'qr_code' => 'urologi', 'description' => 'Informasi kesehatan saluran kemih dan ginjal'],
            ['name' => 'Edukasi Alat Medik', 'slug' => 'edukasi-alat-medik', 'qr_code' => 'alat-medik', 'description' => 'Pengenalan dan tata cara penggunaan alat bantu medik bagi pasien'],
            ['name' => 'Edukasi di Kamar Operasi', 'slug' => 'edukasi-di-kamar-operasi', 'qr_code' => 'kamar-operasi', 'description' => 'Persiapan sebelum tindakan dan pemulihan pasca operasi'],
            ['name' => 'Edukasi Farmasi', 'slug' => 'edukasi-farmasi', 'qr_code' => 'farmasi', 'description' => 'Cara penggunaan obat yang tepat, aman, dan rasional'],
            ['name' => 'Edukasi Kebidanan dan Kandungan', 'slug' => 'edukasi-kebidanan-dan-kandungan', 'qr_code' => 'kebidanan', 'description' => 'Informasi kehamilan, persalinan, dan kesehatan ibu'],
            ['name' => 'Edukasi Senam Peregangan', 'slug' => 'edukasi-senam-peregangan', 'qr_code' => 'senam-peregangan', 'description' => 'Panduan aktivitas fisik dan senam peregangan untuk kebugaran'],
            ['name' => 'Edukasi Pasien Geriatri', 'slug' => 'edukasi-pasien-geriatri', 'qr_code' => 'geriatri', 'description' => 'Panduan perawatan dan pendampingan pasien lanjut usia'],
            ['name' => 'Edukasi Penyakit Saraf', 'slug' => 'edukasi-penyakit-saraf', 'qr_code' => 'saraf', 'description' => 'Informasi pencegahan stroke dan gangguan sistem saraf'],
        ];

        foreach ($categories as $index => $item) {
            Category::query()->updateOrCreate(
                ['slug' => $item['slug']],
                [
                    'name' => $item['name'],
                    'qr_code' => $item['qr_code'],
                    'description' => $item['description'],
                    'sort_order' => $index + 1,
                    'is_active' => true,
                ]
            );
        }
    }
}
