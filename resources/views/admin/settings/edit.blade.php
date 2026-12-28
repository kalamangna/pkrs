@extends('layouts.admin')

@section('title', 'Pengaturan Portal — Panel Admin')
@section('heading', 'Pengaturan Portal')

@section('content')
    <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6">
        <form action="{{ route('admin.settings.update') }}" method="POST" enctype="multipart/form-data"
              x-data="{ submitting: false }"
              @submit="submitting = true"
              class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label for="site_title" class="block text-sm font-semibold text-slate-800">Judul Portal <span aria-hidden="true" class="text-red-600">*</span></label>
                    <input id="site_title" name="site_title" type="text"
                           value="{{ old('site_title', $settings['site_title'] ?? 'IKAN LELE') }}" required
                           aria-invalid="{{ $errors->has('site_title') ? 'true' : 'false' }}"
                           @error('site_title') aria-describedby="site-title-error" @enderror
                           placeholder="IKAN LELE"
                           class="w-full min-h-11 px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('site_title') ? 'border-red-500' : 'border-slate-300' }}">
                    @error('site_title')
                        <p id="site-title-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="institution_name" class="block text-sm font-semibold text-slate-800">Nama Instansi <span aria-hidden="true" class="text-red-600">*</span></label>
                    <input id="institution_name" name="institution_name" type="text"
                           value="{{ old('institution_name', $settings['institution_name'] ?? 'UPT RSUD Sinjai') }}" required
                           aria-invalid="{{ $errors->has('institution_name') ? 'true' : 'false' }}"
                           @error('institution_name') aria-describedby="institution-name-error" @enderror
                           placeholder="UPT RSUD Sinjai"
                           class="w-full min-h-11 px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('institution_name') ? 'border-red-500' : 'border-slate-300' }}">
                    @error('institution_name')
                        <p id="institution-name-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="space-y-2">
                <label for="site_subtitle" class="block text-sm font-semibold text-slate-800">Subjudul Portal <span aria-hidden="true" class="text-red-600">*</span></label>
                <input id="site_subtitle" name="site_subtitle" type="text"
                       value="{{ old('site_subtitle', $settings['site_subtitle'] ?? '') }}" required
                       aria-invalid="{{ $errors->has('site_subtitle') ? 'true' : 'false' }}"
                       @error('site_subtitle') aria-describedby="site-subtitle-error" @enderror
                       placeholder="Informasi Kesehatan Melalui Leaflet Elektronik"
                       class="w-full min-h-11 px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('site_subtitle') ? 'border-red-500' : 'border-slate-300' }}">
                @error('site_subtitle')
                    <p id="site-subtitle-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <label for="unit_name" class="block text-sm font-semibold text-slate-800">Nama Unit <span aria-hidden="true" class="text-red-600">*</span></label>
                <input id="unit_name" name="unit_name" type="text"
                       value="{{ old('unit_name', $settings['unit_name'] ?? '') }}" required
                       aria-invalid="{{ $errors->has('unit_name') ? 'true' : 'false' }}"
                       @error('unit_name') aria-describedby="unit-name-error" @enderror
                       placeholder="Unit Promosi Kesehatan Rumah Sakit"
                       class="w-full min-h-11 px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('unit_name') ? 'border-red-500' : 'border-slate-300' }}">
                @error('unit_name')
                    <p id="unit-name-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <label for="institution_address" class="block text-sm font-semibold text-slate-800">Alamat Instansi</label>
                <input id="institution_address" name="institution_address" type="text"
                       value="{{ old('institution_address', $settings['institution_address'] ?? '') }}"
                       aria-invalid="{{ $errors->has('institution_address') ? 'true' : 'false' }}"
                       @error('institution_address') aria-describedby="institution-address-error" @enderror
                       placeholder="Jalan Jenderal Sudirman Nomor 47 Kabupaten Sinjai"
                       class="w-full min-h-11 px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('institution_address') ? 'border-red-500' : 'border-slate-300' }}">
                @error('institution_address')
                    <p id="institution-address-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-2">
                <label for="logo" class="block text-sm font-semibold text-slate-800">Logo Portal</label>
                @php
                    $currentLogo = !empty($settings['logo_path']) && \Illuminate\Support\Facades\Storage::disk('public')->exists($settings['logo_path'])
                        ? \Illuminate\Support\Facades\Storage::disk('public')->url($settings['logo_path'])
                        : asset('images/logo.png');
                @endphp
                <div class="flex items-center gap-3 pb-1">
                    <img src="{{ $currentLogo }}" alt="Logo Portal"
                         class="w-12 h-12 object-contain rounded-xl border border-slate-200 p-1 bg-slate-50">
                    <span class="text-xs text-slate-500">Logo aktif saat ini</span>
                </div>
                <input id="logo" name="logo" type="file" accept=".png,.jpg,.jpeg,.webp"
                       aria-invalid="{{ $errors->has('logo') ? 'true' : 'false' }}"
                       aria-describedby="logo-help{{ $errors->has('logo') ? ' logo-error' : '' }}"
                       class="w-full text-sm text-slate-700 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-primary file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-white hover:file:bg-primary-dark">
                <p id="logo-help" class="text-xs text-slate-500">Format PNG, JPG, atau WEBP maksimal 2 MB.</p>
                @error('logo')
                    <p id="logo-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                <div class="space-y-2">
                    <label for="youtube_url" class="block text-sm font-semibold text-slate-800">Tautan YouTube</label>
                    <input id="youtube_url" name="youtube_url" type="url" inputmode="url"
                           value="{{ old('youtube_url', $settings['youtube_url'] ?? '') }}"
                           aria-invalid="{{ $errors->has('youtube_url') ? 'true' : 'false' }}"
                           @error('youtube_url') aria-describedby="youtube-url-error" @enderror
                           placeholder="https://youtube.com/@namakanal"
                           class="w-full min-h-11 px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('youtube_url') ? 'border-red-500' : 'border-slate-300' }}">
                    @error('youtube_url')
                        <p id="youtube-url-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label for="instagram_url" class="block text-sm font-semibold text-slate-800">Tautan Instagram</label>
                    <input id="instagram_url" name="instagram_url" type="url" inputmode="url"
                           value="{{ old('instagram_url', $settings['instagram_url'] ?? '') }}"
                           aria-invalid="{{ $errors->has('instagram_url') ? 'true' : 'false' }}"
                           @error('instagram_url') aria-describedby="instagram-url-error" @enderror
                           placeholder="https://instagram.com/namapengguna"
                           class="w-full min-h-11 px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('instagram_url') ? 'border-red-500' : 'border-slate-300' }}">
                    @error('instagram_url')
                        <p id="instagram-url-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label for="facebook_url" class="block text-sm font-semibold text-slate-800">Tautan Facebook</label>
                    <input id="facebook_url" name="facebook_url" type="url" inputmode="url"
                           value="{{ old('facebook_url', $settings['facebook_url'] ?? '') }}"
                           aria-invalid="{{ $errors->has('facebook_url') ? 'true' : 'false' }}"
                           @error('facebook_url') aria-describedby="facebook-url-error" @enderror
                           placeholder="https://facebook.com/namahalaman"
                           class="w-full min-h-11 px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('facebook_url') ? 'border-red-500' : 'border-slate-300' }}">
                    @error('facebook_url')
                        <p id="facebook-url-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
                <div class="space-y-2">
                    <label for="tiktok_url" class="block text-sm font-semibold text-slate-800">Tautan TikTok</label>
                    <input id="tiktok_url" name="tiktok_url" type="url" inputmode="url"
                           value="{{ old('tiktok_url', $settings['tiktok_url'] ?? '') }}"
                           aria-invalid="{{ $errors->has('tiktok_url') ? 'true' : 'false' }}"
                           @error('tiktok_url') aria-describedby="tiktok-url-error" @enderror
                           placeholder="https://tiktok.com/@namapengguna"
                           class="w-full min-h-11 px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('tiktok_url') ? 'border-red-500' : 'border-slate-300' }}">
                    @error('tiktok_url')
                        <p id="tiktok-url-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="pt-2">
                <x-button variant="primary" type="submit" x-bind:disabled="submitting" x-bind:aria-busy="submitting.toString()" class="w-full sm:w-auto">
                    <span x-show="!submitting">Simpan Perubahan</span>
                    <span x-show="submitting" x-cloak>Menyimpan...</span>
                </x-button>
            </div>
        </form>
    </div>
@endsection
