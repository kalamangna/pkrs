<div class="space-y-4" x-data="{ submitting: false }">
    <div class="space-y-1.5">
        <label for="name" class="block text-sm font-semibold text-slate-800">Nama Kategori</label>
        <input id="name" name="name" type="text" value="{{ old('name', $category->name ?? '') }}" required
               placeholder="Edukasi Kesehatan Anak"
               class="w-full min-h-11 px-3.5 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('name') ? 'border-red-500' : 'border-slate-300' }}">
        @error('name')
            <p class="text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-1.5">
        <label for="qr_code" class="block text-sm font-semibold text-slate-800">Kode Pendek QR</label>
        <input id="qr_code" name="qr_code" type="text" value="{{ old('qr_code', $category->qr_code ?? '') }}" required
               placeholder="mata"
               class="w-full min-h-11 px-3.5 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('qr_code') ? 'border-red-500' : 'border-slate-300' }}">
        <p class="text-xs text-slate-500">Gunakan huruf kecil, angka, atau tanda hubung tanpa spasi.</p>
        @error('qr_code')
            <p class="text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-1.5">
        <label for="description" class="block text-sm font-semibold text-slate-800">Deskripsi Singkat</label>
        <textarea id="description" name="description" rows="3"
                  placeholder="Ringkasan topik edukasi"
                  class="w-full px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('description') ? 'border-red-500' : 'border-slate-300' }}">{{ old('description', $category->description ?? '') }}</textarea>
        @error('description')
            <p class="text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="space-y-1.5">
            <label for="sort_order" class="block text-sm font-semibold text-slate-800">Urutan Tampil</label>
            <input id="sort_order" name="sort_order" type="number" min="0" value="{{ old('sort_order', $category->sort_order ?? 0) }}"
                   class="w-full min-h-11 px-3.5 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
        </div>

        <div class="flex items-end pb-2">
            <label class="flex items-center gap-2 text-sm font-semibold text-slate-800 cursor-pointer">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $category->is_active ?? true))
                       class="rounded border-slate-300 text-primary focus:ring-primary">
                <span>Aktifkan kategori ini</span>
            </label>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
        <x-button variant="primary" type="submit" x-bind:disabled="submitting" class="w-full sm:w-auto">
            <span x-show="!submitting">{{ isset($category) ? 'Simpan Perubahan' : 'Simpan Kategori' }}</span>
            <span x-show="submitting" x-cloak>Menyimpan...</span>
        </x-button>
        <x-button variant="secondary" :href="route('admin.categories.index')" class="w-full sm:w-auto">Batal</x-button>
    </div>
</div>
