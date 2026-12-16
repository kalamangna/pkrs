<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'site_title' => 'IKAN LELE',
            'site_subtitle' => 'Informasi Kesehatan Melalui Leaflet Elektronik',
            'institution_name' => 'UPT RSUD Sinjai',
            'unit_name' => 'Unit Promosi Kesehatan Rumah Sakit',
            'institution_address' => 'Jalan Jenderal Sudirman Nomor 47 Kabupaten Sinjai',
            'logo_path' => '',
            'youtube_url' => 'https://www.youtube.com/@rsudsinjai',
            'instagram_url' => 'https://www.instagram.com/rsud.sinjai/',
            'facebook_url' => 'https://www.facebook.com/RsudSinjai',
            'tiktok_url' => 'https://www.tiktok.com/@rsudsinjai',
        ];

        foreach ($defaults as $key => $value) {
            Setting::query()->updateOrCreate(
                ['key' => $key],
                ['value' => $value]
            );
        }
    }
}
