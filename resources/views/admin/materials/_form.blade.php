@php
    $existingFilesMap = isset($material)
        ? $material->items->mapWithKeys(fn ($it) => [$it->id => $it->file_path ? basename($it->file_path) : ''])
        : collect();

    $initialItems = old('items');
    if (is_array($initialItems)) {
        $initialItems = collect($initialItems)->map(function ($row) use ($existingFilesMap) {
            $existingId = isset($row['existing_id']) ? (int) $row['existing_id'] : null;

            return [
                'existing_id' => $row['existing_id'] ?? '',
                'label' => $row['label'] ?? '',
                'input_mode' => $row['input_mode'] ?? 'external',
                'external_url' => $row['external_url'] ?? '',
                'aspect_ratio' => $row['aspect_ratio'] ?? 'auto',
                'existing_file' => $existingId ? ($existingFilesMap[$existingId] ?? '') : '',
            ];
        })->values()->toArray();
    } elseif (isset($material) && $material->items->isNotEmpty()) {
        $initialItems = $material->items->map(function ($item) {
            return [
                'existing_id' => $item->id,
                'label' => $item->label ?? '',
                'input_mode' => $item->source_type === 'upload' ? 'upload' : 'external',
                'external_url' => $item->external_url ?? '',
                'aspect_ratio' => $item->aspect_ratio ?? 'auto',
                'existing_file' => $item->file_path ? basename($item->file_path) : '',
            ];
        })->values()->toArray();
    } else {
        $initialItems = [
            ['existing_id' => '', 'label' => '', 'input_mode' => 'external', 'external_url' => '', 'aspect_ratio' => 'auto', 'existing_file' => ''],
        ];
    }
@endphp

<div class="space-y-5" x-data="{
    submitting: false,
    materialType: '{{ old('type', $material->type ?? 'leaflet') }}',
    items: {{ \Illuminate\Support\Js::from($initialItems) }},
    addItem() {
        this.items.push({ existing_id: '', label: '', input_mode: 'external', external_url: '', aspect_ratio: 'auto', existing_file: '' });
    },
    removeItem(index) {
        if (this.items.length > 1) {
            this.items.splice(index, 1);
        }
    }
}">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="space-y-2">
            <label for="category_id" class="block text-sm font-semibold text-slate-800">Kategori Edukasi</label>
            <x-select id="category_id" name="category_id" required :has-error="$errors->has('category_id')"
                      aria-invalid="{{ $errors->has('category_id') ? 'true' : 'false' }}"
                      :aria-describedby="$errors->has('category_id') ? 'category-id-error' : null">
                <option value="">Pilih Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $material->category_id ?? '') === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </x-select>
            @error('category_id')
                <p id="category-id-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-2">
            <label for="type" class="block text-sm font-semibold text-slate-800">Tipe Materi</label>
            <x-select id="type" name="type" x-model="materialType" required :has-error="$errors->has('type')"
                      aria-invalid="{{ $errors->has('type') ? 'true' : 'false' }}"
                      :aria-describedby="$errors->has('type') ? 'type-error' : null">
                <option value="leaflet">Leaflet</option>
                <option value="video">Video</option>
            </x-select>
            @error('type')
                <p id="type-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="space-y-2">
        <label for="title" class="block text-sm font-semibold text-slate-800">Judul Materi</label>
        <input id="title" name="title" type="text" value="{{ old('title', $material->title ?? '') }}" required
               aria-invalid="{{ $errors->has('title') ? 'true' : 'false' }}"
               @error('title') aria-describedby="title-error" @enderror
               placeholder="Panduan Etika Batuk dan Cuci Tangan"
               class="w-full min-h-11 px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('title') ? 'border-red-500' : 'border-slate-300' }}">
        @error('title')
            <p id="title-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-2">
        <label for="description" class="block text-sm font-semibold text-slate-800">Ringkasan Materi</label>
        <textarea id="description" name="description" rows="3"
                  aria-invalid="{{ $errors->has('description') ? 'true' : 'false' }}"
                  @error('description') aria-describedby="description-error" @enderror
                  placeholder="Ringkasan isi materi edukasi"
                  class="w-full px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('description') ? 'border-red-500' : 'border-slate-300' }}">{{ old('description', $material->description ?? '') }}</textarea>
        @error('description')
            <p id="description-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <!-- Lampiran Multi-Halaman -->
    <div class="space-y-4 pt-2">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <div>
                <h2 class="text-sm font-semibold text-slate-900">Daftar Lampiran Materi</h2>
                <p class="text-xs text-slate-500">Unggah PDF, JPG, atau PNG maksimal 10 MB, atau tempel tautan Google Drive atau YouTube.</p>
            </div>
            <x-button variant="secondary" type="button" @click="addItem()" class="w-full sm:w-auto">Tambah Lampiran</x-button>
        </div>

        @error('items')
            <p role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror

        @if ($errors->has('items.*'))
            <div role="alert" class="rounded-xl bg-red-50 border border-red-200 p-3 text-xs text-red-700 space-y-1">
                @foreach ($errors->get('items.*') as $messages)
                    @foreach ($messages as $msg)
                        <p>{{ $msg }}</p>
                    @endforeach
                @endforeach
            </div>
        @endif

        <div class="space-y-4">
            <template x-for="(item, index) in items" :key="index">
                <div class="border-t border-slate-200 pt-4 space-y-3">
                    <input type="hidden" :name="'items[' + index + '][existing_id]'" :value="item.existing_id || ''">

                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-slate-700">
                            Lampiran <span x-text="index + 1"></span>
                        </span>
                        <button type="button" x-show="items.length > 1" @click="removeItem(index)"
                                class="min-h-10 px-3 py-2 rounded-xl border border-red-200 text-xs font-semibold text-red-700 hover:bg-red-50 cursor-pointer">
                            Hapus Baris
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="space-y-1">
                            <label :for="'item-label-' + index" class="block text-xs font-semibold text-slate-700">Judul Lampiran</label>
                            <input :id="'item-label-' + index" type="text" :name="'items[' + index + '][label]'" x-model="item.label"
                                   placeholder="Halaman 1 atau Video Penjelasan"
                                   class="w-full min-h-11 px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>

                        <div class="space-y-1">
                            <label :for="'item-mode-' + index" class="block text-xs font-semibold text-slate-700">Sumber Lampiran</label>
                            <x-select x-bind:id="'item-mode-' + index" x-bind:name="'items[' + index + '][input_mode]'" x-model="item.input_mode">
                                <option value="external">Tautan Google Drive atau YouTube</option>
                                <option value="upload">Unggah Berkas PDF atau Gambar</option>
                            </x-select>
                        </div>
                    </div>

                    <div x-show="item.input_mode === 'external'"
                         :class="(materialType === 'video' || (item.external_url && (item.external_url.includes('youtube') || item.external_url.includes('youtu.be')))) ? 'grid grid-cols-1 sm:grid-cols-3 gap-3' : 'space-y-1'">
                        <div :class="(materialType === 'video' || (item.external_url && (item.external_url.includes('youtube') || item.external_url.includes('youtu.be')))) ? 'sm:col-span-2 space-y-1' : 'space-y-1'">
                            <label :for="'item-url-' + index" class="block text-xs font-semibold text-slate-700">Tautan Eksternal</label>
                            <input :id="'item-url-' + index" type="url" :name="'items[' + index + '][external_url]'" x-model="item.external_url"
                                   placeholder="https://drive.google.com/file/d/... atau https://youtu.be/..."
                                   class="w-full min-h-11 px-3 py-2 rounded-xl border border-slate-300 bg-white text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                        </div>
                        <div x-show="materialType === 'video' || (item.external_url && (item.external_url.includes('youtube') || item.external_url.includes('youtu.be')))" class="space-y-1">
                            <label :for="'item-ratio-' + index" class="block text-xs font-semibold text-slate-700">Rasio Video</label>
                            <x-select x-bind:id="'item-ratio-' + index" x-bind:name="'items[' + index + '][aspect_ratio]'" x-model="item.aspect_ratio">
                                <option value="auto">Otomatis</option>
                                <option value="landscape">Mendatar 16:9</option>
                                <option value="portrait">Vertikal 9:16</option>
                            </x-select>
                        </div>
                    </div>

                    <div x-show="item.input_mode === 'upload'" class="space-y-1">
                        <label :for="'item-file-' + index" class="block text-xs font-semibold text-slate-700">Berkas PDF atau Gambar</label>
                        <input :id="'item-file-' + index" type="file" :name="'items[' + index + '][file]'" accept=".pdf,.jpg,.jpeg,.png"
                               class="w-full text-sm text-slate-700 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-white hover:file:bg-primary-dark">
                        <p x-show="item.existing_file" class="text-xs text-slate-600">
                            Berkas saat ini: <span class="font-semibold" x-text="item.existing_file"></span>
                        </p>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <div class="pt-1">
        <label class="flex items-center gap-2 text-sm font-semibold text-slate-800 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $material->is_active ?? true))
                   class="rounded border-slate-300 text-primary focus:ring-primary">
            <span>Tampilkan materi di portal publik</span>
        </label>
    </div>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
        <x-button variant="primary" type="submit" x-bind:disabled="submitting" x-bind:aria-busy="submitting.toString()" class="w-full sm:w-auto">
            <span x-show="!submitting">{{ isset($material) ? 'Simpan Perubahan' : 'Simpan Materi' }}</span>
            <span x-show="submitting" x-cloak>Menyimpan...</span>
        </x-button>
        <x-button variant="secondary" :href="route('admin.materials.index')" class="w-full sm:w-auto">Batal</x-button>
    </div>
</div>
