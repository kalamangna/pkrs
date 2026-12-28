<div class="space-y-4">
    <div class="space-y-2">
        <label for="title" class="block text-sm font-semibold text-slate-800">Nama Inovasi <span aria-hidden="true" class="text-red-600">*</span></label>
        <input id="title" name="title" type="text"
               value="{{ old('title', $innovation->title ?? '') }}" required
               aria-invalid="{{ $errors->has('title') ? 'true' : 'false' }}"
               @error('title') aria-describedby="title-error" @enderror
               placeholder="Contoh: SAPA LANSIA"
               class="w-full min-h-11 px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('title') ? 'border-red-500' : 'border-slate-300' }}">
        @error('title')
            <p id="title-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-2">
        <label for="subtitle" class="block text-sm font-semibold text-slate-800">Subjudul Singkat</label>
        <input id="subtitle" name="subtitle" type="text"
               value="{{ old('subtitle', $innovation->subtitle ?? '') }}"
               aria-invalid="{{ $errors->has('subtitle') ? 'true' : 'false' }}"
               @error('subtitle') aria-describedby="subtitle-error" @enderror
               placeholder="Ringkasan kepanjangan atau slogan inovasi"
               class="w-full min-h-11 px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('subtitle') ? 'border-red-500' : 'border-slate-300' }}">
        @error('subtitle')
            <p id="subtitle-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-2">
        <label for="description" class="block text-sm font-semibold text-slate-800">Deskripsi Singkat</label>
        <textarea id="description" name="description" rows="3"
                  aria-invalid="{{ $errors->has('description') ? 'true' : 'false' }}"
                  @error('description') aria-describedby="description-error" @enderror
                  placeholder="Penjelasan ringkas manfaat layanan inovasi"
                  class="w-full px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('description') ? 'border-red-500' : 'border-slate-300' }}">{{ old('description', $innovation->description ?? '') }}</textarea>
        @error('description')
            <p id="description-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    @php
        $isSuperAdmin = auth()->user()->isSuperAdmin();
        $isInternalIkanLele = isset($innovation) && $innovation->slug === 'ikan-lele';
    @endphp

    @if ($isSuperAdmin || ! $isInternalIkanLele)
        <div class="grid grid-cols-1 {{ $isSuperAdmin ? 'sm:grid-cols-2' : '' }} gap-4">
            <div class="space-y-2">
                <label for="target_url" class="block text-sm font-semibold text-slate-800">Tautan Tujuan <span aria-hidden="true" class="text-red-600">*</span></label>
                <input id="target_url" name="target_url" type="text"
                       value="{{ old('target_url', $innovation->target_url ?? '') }}" required
                       aria-invalid="{{ $errors->has('target_url') ? 'true' : 'false' }}"
                       aria-describedby="target-url-help{{ $errors->has('target_url') ? ' target-url-error' : '' }}"
                       placeholder="https://contoh.go.id atau /ikanlele"
                       class="w-full min-h-11 px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('target_url') ? 'border-red-500' : 'border-slate-300' }}">
                <p id="target-url-help" class="text-xs text-slate-500">Awali dengan / untuk rute internal atau https:// untuk tautan luar.</p>
                @error('target_url')
                    <p id="target-url-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            @if ($isSuperAdmin)
                <div class="space-y-2">
                    <label for="sort_order" class="block text-sm font-semibold text-slate-800">Urutan Tampil</label>
                    <input id="sort_order" name="sort_order" type="number" min="0"
                           aria-invalid="{{ $errors->has('sort_order') ? 'true' : 'false' }}"
                           aria-describedby="sort-order-help{{ $errors->has('sort_order') ? ' sort-order-error' : '' }}"
                           value="{{ old('sort_order', $innovation->sort_order ?? 0) }}"
                           class="w-full min-h-11 px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('sort_order') ? 'border-red-500' : 'border-slate-300' }}">
                    <p id="sort-order-help" class="text-xs text-slate-500">Angka lebih kecil tampil lebih awal.</p>
                    @error('sort_order')
                        <p id="sort-order-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>
            @endif
        </div>
    @else
        <input type="hidden" name="target_url" value="{{ $innovation->target_url }}">
    @endif

    @if ($isSuperAdmin)
        <div class="flex flex-col sm:flex-row gap-2 sm:gap-4 pt-1">
            <label class="inline-flex items-center gap-2 min-h-10 text-sm font-semibold text-slate-800 cursor-pointer">
                <input type="hidden" name="is_external" value="0">
                <input type="checkbox" name="is_external" value="1" @checked(old('is_external', $innovation->is_external ?? false))
                       class="rounded border-slate-300 text-primary focus:ring-primary">
                <span>Buka di tab baru untuk tautan luar</span>
            </label>

            <label class="inline-flex items-center gap-2 min-h-10 text-sm font-semibold text-slate-800 cursor-pointer">
                <input type="hidden" name="is_active" value="0">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $innovation->is_active ?? true))
                       class="rounded border-slate-300 text-primary focus:ring-primary">
                <span>Tampilkan di Portal PKRS</span>
            </label>
        </div>
    @endif

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
        <x-button variant="primary" type="submit" x-bind:disabled="submitting" x-bind:aria-busy="submitting.toString()" class="w-full sm:w-auto">
            <span x-show="!submitting">{{ isset($innovation) ? 'Simpan Perubahan' : 'Simpan Inovasi' }}</span>
            <span x-show="submitting" x-cloak>Menyimpan...</span>
        </x-button>
        <x-button variant="secondary" :href="auth()->user()->isSuperAdmin() ? route('admin.innovations.index') : route('admin.dashboard')" class="w-full sm:w-auto">Batal</x-button>
    </div>
</div>
