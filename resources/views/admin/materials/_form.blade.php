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

    $initialItems = collect($initialItems)
        ->values()
        ->map(fn ($row, $idx) => array_merge($row, ['_uid' => $idx + 1]))
        ->toArray();

    $itemFieldErrors = [];
    foreach ($errors->getMessages() as $key => $messages) {
        if (preg_match('/^items\.(\d+)\.([a-z_]+)$/', $key, $matches)) {
            // Kunci error pakai _uid agar penghapusan satu baris tidak menggeser atau menghapus error baris lain.
            $uid = $initialItems[(int) $matches[1]]['_uid'] ?? null;
            if ($uid !== null) {
                $itemFieldErrors[$uid][$matches[2]] = $messages[0];
            }
        }
    }
    $unmappedItemErrors = collect($errors->getMessages())
        ->filter(fn ($msgs, $key) => str_starts_with($key, 'items.') && ! preg_match('/^items\.\d+\.(label|external_url|file)$/', $key))
        ->flatten()
        ->values()
        ->toArray();
@endphp

<div class="space-y-5" x-data="{
    materialType: {{ \Illuminate\Support\Js::from(old('type', $material->type ?? 'leaflet')) }},
    nextUid: {{ count($initialItems) + 1 }},
    items: {{ \Illuminate\Support\Js::from($initialItems) }},
    itemErrors: {{ \Illuminate\Support\Js::from($itemFieldErrors) }},
    hadValidationErrors: {{ ($errors->any() && is_array(old('items'))) ? 'true' : 'false' }},
    itemError(uid, field) {
        return this.itemErrors[uid]?.[field] || '';
    },
    clearItemError(uid, field) {
        if (this.itemErrors[uid]?.[field]) {
            delete this.itemErrors[uid][field];
        }
    },
    isYoutubeUrl(url) {
        if (!url) return false;
        try {
            const host = new URL(url).hostname.toLowerCase();
            return host === 'youtu.be'
                || host === 'youtube.com'
                || host.endsWith('.youtube.com')
                || host === 'youtube-nocookie.com'
                || host.endsWith('.youtube-nocookie.com');
        } catch {
            return false;
        }
    },
    addItem() {
        this.items.push({ _uid: this.nextUid++, existing_id: '', label: '', input_mode: 'external', external_url: '', aspect_ratio: 'auto', existing_file: '' });
    },
    removeItem(index) {
        if (this.items.length > 1) {
            const [removed] = this.items.splice(index, 1);
            if (removed && this.itemErrors[removed._uid]) {
                delete this.itemErrors[removed._uid];
            }
            this.$nextTick(() => this.$refs.addItemBtn?.focus());
        }
    }
}">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="space-y-2">
            <label for="category_id" class="block text-sm font-semibold text-slate-800">Kategori Edukasi <span aria-hidden="true" class="text-red-600">*</span></label>
            <x-select id="category_id" name="category_id" required :has-error="$errors->has('category_id')"
                      :aria-invalid="$errors->has('category_id') ? 'true' : null"
                      :aria-describedby="$errors->has('category_id') ? 'category-id-error' : null">
                <option value="">Pilih Kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $material->category_id ?? '') === (string) $category->id)>
                        {{ $category->name }}{{ $category->is_active ? '' : ' (Nonaktif)' }}
                    </option>
                @endforeach
            </x-select>
            @error('category_id')
                <p id="category-id-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-2">
            <label for="type" class="block text-sm font-semibold text-slate-800">Tipe Materi <span aria-hidden="true" class="text-red-600">*</span></label>
            <x-select id="type" name="type" x-model="materialType" required :has-error="$errors->has('type')"
                      :aria-invalid="$errors->has('type') ? 'true' : null"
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
        <label for="title" class="block text-sm font-semibold text-slate-800">Judul Materi <span aria-hidden="true" class="text-red-600">*</span></label>
        <input id="title" name="title" type="text" value="{{ old('title', $material->title ?? '') }}" required
               @error('title') aria-invalid="true" aria-describedby="title-error" @enderror
               placeholder="Panduan Etika Batuk dan Cuci Tangan"
               class="w-full min-h-11 px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('title') ? 'border-red-500' : 'border-slate-300' }}">
        @error('title')
            <p id="title-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="space-y-2">
        <label for="description" class="block text-sm font-semibold text-slate-800">Ringkasan Materi</label>
        <textarea id="description" name="description" rows="3"
                  @error('description') aria-invalid="true" aria-describedby="description-error" @enderror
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
                <p id="items-helper" class="text-xs text-slate-500">Unggah PDF, JPG, atau PNG maksimal 10 MB, atau tempel tautan Google Drive atau YouTube.</p>
            </div>
            <x-button variant="secondary" type="button" x-ref="addItemBtn" @click="addItem()" class="w-full sm:w-auto">Tambah Lampiran</x-button>
        </div>

        @error('items')
            <p role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror

        @if (! empty($unmappedItemErrors))
            <div role="alert" class="rounded-xl bg-red-50 border border-red-200 p-3 text-xs text-red-700 space-y-1">
                @foreach ($unmappedItemErrors as $msg)
                    <p>{{ $msg }}</p>
                @endforeach
            </div>
        @endif

        <div class="space-y-4">
            <template x-for="(item, index) in items" :key="item._uid">
                <div class="border-t border-slate-200 pt-4 space-y-3">
                    <input type="hidden" :name="'items[' + index + '][existing_id]'" :value="item.existing_id || ''">

                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-slate-700">
                            Lampiran <span x-text="index + 1"></span>
                        </span>
                        <button type="button" x-show="items.length > 1" @click="removeItem(index)"
                                :aria-label="'Hapus Lampiran ' + (index + 1)"
                                class="min-h-11 px-3 py-2 rounded-xl border border-red-200 text-xs font-semibold text-red-700 hover:bg-red-50 focus:outline-none focus-visible:ring-2 focus-visible:ring-red-500 cursor-pointer">
                            Hapus Baris
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div class="space-y-1">
                            <label :for="'item-label-' + item._uid" class="block text-xs font-semibold text-slate-700">Judul Lampiran</label>
                            <input :id="'item-label-' + item._uid" type="text" :name="'items[' + index + '][label]'" x-model="item.label"
                                   @input="clearItemError(item._uid, 'label')"
                                   :aria-invalid="itemError(item._uid, 'label') ? 'true' : null"
                                   :aria-describedby="itemError(item._uid, 'label') ? 'item-label-error-' + item._uid : null"
                                   placeholder="Halaman 1 atau Video Penjelasan"
                                   :class="itemError(item._uid, 'label') ? 'border-red-500' : 'border-slate-300'"
                                   class="w-full min-h-11 px-3 py-2 rounded-xl border bg-white text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                            <p x-show="itemError(item._uid, 'label')" x-cloak :id="'item-label-error-' + item._uid" role="alert"
                               class="text-xs font-medium text-red-600" x-text="itemError(item._uid, 'label')"></p>
                        </div>

                        <div class="space-y-1">
                            <label :for="'item-mode-' + item._uid" class="block text-xs font-semibold text-slate-700">Sumber Lampiran</label>
                            <x-select x-bind:id="'item-mode-' + item._uid" x-bind:name="'items[' + index + '][input_mode]'" x-model="item.input_mode">
                                <option value="external">Tautan Google Drive atau YouTube</option>
                                <option value="upload">Unggah Berkas PDF atau Gambar</option>
                            </x-select>
                        </div>
                    </div>

                    <div x-show="item.input_mode === 'external'"
                         :class="(materialType === 'video' || isYoutubeUrl(item.external_url)) ? 'grid grid-cols-1 sm:grid-cols-3 gap-3' : 'space-y-1'">
                        <div :class="(materialType === 'video' || isYoutubeUrl(item.external_url)) ? 'sm:col-span-2 space-y-1' : 'space-y-1'">
                            <label :for="'item-url-' + item._uid" class="block text-xs font-semibold text-slate-700">Tautan Eksternal <span aria-hidden="true" class="text-red-600">*</span></label>
                            <input :id="'item-url-' + item._uid" type="url" :name="'items[' + index + '][external_url]'" x-model="item.external_url"
                                   @input="clearItemError(item._uid, 'external_url')"
                                   aria-required="true"
                                   :aria-invalid="itemError(item._uid, 'external_url') ? 'true' : null"
                                   :aria-describedby="itemError(item._uid, 'external_url') ? 'items-helper item-url-error-' + item._uid : 'items-helper'"
                                   placeholder="https://drive.google.com/file/d/... atau https://youtu.be/..."
                                   :class="itemError(item._uid, 'external_url') ? 'border-red-500' : 'border-slate-300'"
                                   class="w-full min-h-11 px-3 py-2 rounded-xl border bg-white text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                            <p x-show="itemError(item._uid, 'external_url')" x-cloak :id="'item-url-error-' + item._uid" role="alert"
                               class="text-xs font-medium text-red-600" x-text="itemError(item._uid, 'external_url')"></p>
                        </div>
                        <div x-show="materialType === 'video' || isYoutubeUrl(item.external_url)" class="space-y-1">
                            <label :for="'item-ratio-' + item._uid" class="block text-xs font-semibold text-slate-700">Rasio Video</label>
                            <x-select x-bind:id="'item-ratio-' + item._uid" x-bind:name="'items[' + index + '][aspect_ratio]'" x-model="item.aspect_ratio">
                                <option value="auto">Otomatis</option>
                                <option value="landscape">Mendatar 16:9</option>
                                <option value="portrait">Vertikal 9:16</option>
                            </x-select>
                        </div>
                    </div>

                    <div x-show="item.input_mode === 'upload'" class="space-y-1">
                        <label :for="'item-file-' + item._uid" class="block text-xs font-semibold text-slate-700">Berkas PDF atau Gambar <span aria-hidden="true" class="text-red-600">*</span></label>
                        <input :id="'item-file-' + item._uid" type="file" :name="'items[' + index + '][file]'" accept=".pdf,.jpg,.jpeg,.png"
                               @change="clearItemError(item._uid, 'file')"
                               :aria-required="item.existing_file ? 'false' : 'true'"
                               :aria-invalid="itemError(item._uid, 'file') ? 'true' : null"
                               :aria-describedby="itemError(item._uid, 'file') ? 'items-helper item-file-error-' + item._uid : 'items-helper'"
                               class="w-full text-sm text-slate-700 rounded-lg focus:outline-none focus-visible:ring-2 focus-visible:ring-primary file:mr-3 file:min-h-11 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-white hover:file:bg-primary-dark">
                        <p x-show="materialType === 'video'" x-cloak class="text-xs text-amber-700">
                            Unggah berkas video tidak didukung. Gunakan tautan YouTube pada pilihan Sumber Lampiran.
                        </p>
                        <p x-show="item.existing_file" class="text-xs text-slate-600">
                            Berkas saat ini: <span class="font-semibold" x-text="item.existing_file"></span>
                        </p>
                        <p x-show="hadValidationErrors && !item.existing_file && !itemError(item._uid, 'file')" x-cloak class="text-xs text-amber-700">
                            Pilih ulang berkas jika sebelumnya sudah memilih berkas sebelum menyimpan.
                        </p>
                        <p x-show="itemError(item._uid, 'file')" x-cloak :id="'item-file-error-' + item._uid" role="alert"
                           class="text-xs font-medium text-red-600" x-text="itemError(item._uid, 'file')"></p>
                    </div>
                </div>
            </template>
        </div>
    </div>

    <div class="pt-1">
        <input type="hidden" name="is_active" value="0">
        <label class="inline-flex items-center gap-2 min-h-10 text-sm font-semibold text-slate-800 cursor-pointer">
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
