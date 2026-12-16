<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function edit(): View
    {
        $settings = Setting::allMap();

        return view('admin.settings.edit', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'site_title' => ['required', 'string', 'max:100'],
            'site_subtitle' => ['required', 'string', 'max:180'],
            'institution_name' => ['required', 'string', 'max:150'],
            'unit_name' => ['required', 'string', 'max:150'],
            'institution_address' => ['nullable', 'string', 'max:255'],
            'youtube_url' => ['nullable', 'url:http,https', 'max:255'],
            'instagram_url' => ['nullable', 'url:http,https', 'max:255'],
            'facebook_url' => ['nullable', 'url:http,https', 'max:255'],
            'tiktok_url' => ['nullable', 'url:http,https', 'max:255'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
        ], [
            'site_title.required' => 'Judul portal wajib diisi.',
            'site_subtitle.required' => 'Subjudul portal wajib diisi.',
            'institution_name.required' => 'Nama instansi wajib diisi.',
            'unit_name.required' => 'Nama unit wajib diisi.',
            'logo.image' => 'Logo harus berupa berkas gambar.',
            'logo.max' => 'Logo gagal diunggah. Ukuran maksimal 2 MB.',
        ]);

        foreach (['site_title', 'site_subtitle', 'institution_name', 'unit_name', 'institution_address', 'youtube_url', 'instagram_url', 'facebook_url', 'tiktok_url'] as $key) {
            Setting::setValue($key, $validated[$key] ?? '');
        }

        if ($request->hasFile('logo')) {
            $oldLogo = Setting::getValue('logo_path');
            if ($oldLogo && Storage::disk('public')->exists($oldLogo)) {
                Storage::disk('public')->delete($oldLogo);
            }

            $logoPath = $request->file('logo')->store('settings', 'public');
            Setting::setValue('logo_path', $logoPath);
        }

        ActivityLog::record('updated', 'Pengaturan', 'Memperbarui pengaturan portal');

        return redirect()
            ->route('admin.settings.edit')
            ->with('success', 'Pengaturan portal berhasil disimpan.');
    }
}
