<div class="space-y-4" x-data="{ submitting: false }">
    <div class="space-y-1.5">
        <label for="title" class="block text-sm font-semibold text-slate-800">Nama Inovasi</label>
        <input id="title" name="title" type="text"
               value="{{ old('title', $innovation->title ?? '') }}" required
               placeholder="SAPA LANSIA"
               class="w-full min-h-11 px-3.5 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('title') ? 'border-red-500' : 'border-slate-300' }}">
        @error('title')
            <p class="text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-1.5">
        <label for="subtitle" class="block text-sm font-semibold text-slate-800">Subjudul Singkat</label>
        <input id="subtitle" name="subtitle" type="text"
               value="{{ old('subtitle', $innovation->subtitle ?? '') }}"
               placeholder="Ringkasan kepanjangan atau slogan inovasi"
               class="w-full min-h-11 px-3.5 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('subtitle') ? 'border-red-500' : 'border-slate-300' }}">
        @error('subtitle')
            <p class="text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-1.5">
        <label for="description" class="block text-sm font-semibold text-slate-800">Deskripsi Singkat</label>
        <textarea id="description" name="description" rows="3"
                  placeholder="Penjelasan ringkas manfaat layanan inovasi"
                  class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('description') ? 'border-red-500' : 'border-slate-300' }}">{{ old('description', $innovation->description ?? '') }}</textarea>
        @error('description')
            <p class="text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    @php
        $isSuperAdmin = auth()->user()->isSuperAdmin();
        $isInternalIkanLele = isset($innovation) && $innovation->slug === 'ikan-lele';
    @endphp

    @if ($isSuperAdmin || ! $isInternalIkanLele)
        <div class="grid grid-cols-1 {{ $isSuperAdmin ? 'sm:grid-cols-2' : '' }} gap-4">
            <div class="space-y-1.5">
                <label for="target_url" class="block text-sm font-semibold text-slate-800">Tautan Tujuan</label>
                <input id="target_url" name="target_url" type="text"
                       value="{{ old('target_url', $innovation->target_url ?? '') }}" required
                       placeholder="https://contoh.go.id atau /ikanlele"
                       class="w-full min-h-11 px-3.5 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('target_url') ? 'border-red-500' : 'border-slate-300' }}">
                @error('target_url')
                    <p class="text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            @if ($isSuperAdmin)
                <div class="space-y-1.5">
                    <label for="sort_order" class="block text-sm font-semibold text-slate-800">Urutan Tampil</label>
                    <input id="sort_order" name="sort_order" type="number" min="0"
                           value="{{ old('sort_order', $innovation->sort_order ?? 0) }}"
                           class="w-full min-h-11 px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                </div>
            @endif
        </div>
    @else
        <input type="hidden" name="target_url" value="{{ $innovation->target_url }}">
    @endif

    <div class="space-y-1.5">
        <label for="logo" class="block text-sm font-semibold text-slate-800">Logo Inovasi</label>
        @if (isset($innovation) && $innovation->logo_url)
            <div class="flex items-center gap-3 pb-1">
                <img src="{{ $innovation->logo_url }}" alt="Logo {{ $innovation->title }}"
                     class="w-12 h-12 object-contain rounded-xl border border-slate-200 p-1 bg-slate-50">
                <span class="text-xs text-slate-500">Logo aktif saat ini</span>
            </div>
        @endif
        <input id="logo" name="logo" type="file" accept=".png,.jpg,.jpeg,.webp"
               class="w-full text-sm text-slate-700 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-white hover:file:bg-primary-dark">
        <p class="text-xs text-slate-500">Format PNG, JPG, atau WEBP maksimal 2 MB.</p>
        @error('logo')
            <p class="text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    @if ($isSuperAdmin)
        <div class="flex flex-col sm:flex-row gap-4 pt-1">
            <label class="flex items-center gap-2 text-sm font-semibold text-slate-800 cursor-pointer">
                <input type="checkbox" name="is_external" value="1" @checked(old('is_external', $innovation->is_external ?? false))
                       class="rounded border-slate-300 text-primary focus:ring-primary">
                <span>Buka di tab baru untuk tautan luar</span>
            </label>

            <label class="flex items-center gap-2 text-sm font-semibold text-slate-800 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $innovation->is_active ?? true))
                       class="rounded border-slate-300 text-primary focus:ring-primary">
                <span>Tampilkan di Portal PKRS</span>
            </label>
        </div>
    @endif

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
        <x-button variant="primary" type="submit" x-bind:disabled="submitting" class="w-full sm:w-auto">
            <span x-show="!submitting">{{ isset($innovation) ? 'Simpan Perubahan' : 'Simpan Inovasi' }}</span>
            <span x-show="submitting" x-cloak>Menyimpan...</span>
        </x-button>
        <x-button variant="secondary" :href="auth()->user()->isSuperAdmin() ? route('admin.innovations.index') : route('admin.dashboard')" class="w-full sm:w-auto">Batal</x-button>
    </div>
</div>
