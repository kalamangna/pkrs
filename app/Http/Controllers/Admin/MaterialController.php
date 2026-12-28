<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use App\Models\Material;
use App\Models\MaterialItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $type = (string) $request->string('type');
        $categoryId = (string) $request->string('category_id');

        $categories = Category::query()->ordered()->get();

        $materials = Material::query()
            ->with('category')
            ->withCount('items')
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->when(in_array($type, ['leaflet', 'video'], true), fn ($q) => $q->where('type', $type))
            ->when($categoryId !== '', fn ($q) => $q->where('category_id', $categoryId))
            ->latest()
            ->paginate(15)
            ->onEachSide(1)
            ->withQueryString();

        return view('admin.materials.index', compact('materials', 'categories', 'search', 'type', 'categoryId'));
    }

    public function create(): View
    {
        $categories = Category::query()->ordered()->get();

        return view('admin.materials.create', compact('categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateMaterial($request);

        DB::transaction(function () use ($request, $validated) {
            $material = Material::query()->create([
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'slug' => $this->generateUniqueSlug($validated['title']),
                'type' => $validated['type'],
                'description' => $validated['description'] ?? null,
                'is_active' => $request->boolean('is_active', true),
            ]);

            $this->syncItems($material, $request);
            ActivityLog::record('created', 'Materi', 'Menambahkan materi '.$material->title);
        });

        return redirect()
            ->route('admin.materials.index')
            ->with('success', 'Materi edukasi berhasil ditambahkan.');
    }

    public function edit(Material $material): View
    {
        $material->load('items');
        $categories = Category::query()->ordered()->get();

        return view('admin.materials.edit', compact('material', 'categories'));
    }

    public function update(Request $request, Material $material): RedirectResponse
    {
        $validated = $this->validateMaterial($request, $material);

        DB::transaction(function () use ($request, $validated, $material) {
            $slug = $material->title !== $validated['title']
                ? $this->generateUniqueSlug($validated['title'], $material->id)
                : $material->slug;

            $material->update([
                'category_id' => $validated['category_id'],
                'title' => $validated['title'],
                'slug' => $slug,
                'type' => $validated['type'],
                'description' => $validated['description'] ?? null,
                'is_active' => $request->boolean('is_active'),
            ]);

            $this->syncItems($material, $request);
            ActivityLog::record('updated', 'Materi', 'Memperbarui materi '.$material->title);
        });

        return redirect()
            ->route('admin.materials.index')
            ->with('success', 'Materi edukasi berhasil diperbarui.');
    }

    public function toggleStatus(Material $material): RedirectResponse
    {
        $material->update(['is_active' => ! $material->is_active]);

        $statusText = $material->is_active ? 'diaktifkan' : 'dinonaktifkan';
        ActivityLog::record('toggled', 'Materi', "Materi {$material->title} {$statusText}");

        return back()->with('success', "Materi edukasi berhasil {$statusText}.");
    }

    public function destroy(Material $material): RedirectResponse
    {
        foreach ($material->items as $item) {
            if ($item->file_path && Storage::disk('public')->exists($item->file_path)) {
                Storage::disk('public')->delete($item->file_path);
            }
        }

        $title = $material->title;
        $material->delete();
        ActivityLog::record('deleted', 'Materi', 'Menghapus materi '.$title);

        return redirect()
            ->route('admin.materials.index')
            ->with('success', 'Materi edukasi berhasil dihapus.');
    }

    protected function validateMaterial(Request $request, ?Material $material = null): array
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:180'],
            'type' => ['required', Rule::in(['leaflet', 'video'])],
            'description' => ['nullable', 'string', 'max:1000'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.existing_id' => ['nullable', 'integer'],
            'items.*.label' => ['nullable', 'string', 'max:120'],
            'items.*.input_mode' => ['required', Rule::in(['upload', 'external'])],
            'items.*.external_url' => ['nullable', 'url:http,https', 'max:1000'],
            'items.*.aspect_ratio' => ['nullable', Rule::in(['auto', 'landscape', 'portrait'])],
            'items.*.file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:10240'],
        ], [
            'category_id.required' => 'Kategori edukasi wajib dipilih.',
            'category_id.exists' => 'Kategori edukasi yang dipilih tidak ditemukan.',
            'title.required' => 'Judul materi wajib diisi.',
            'title.max' => 'Judul materi maksimal 180 karakter.',
            'type.required' => 'Tipe materi wajib dipilih.',
            'type.in' => 'Tipe materi harus berupa Leaflet atau Video.',
            'description.max' => 'Ringkasan materi maksimal 1.000 karakter.',
            'items.required' => 'Minimal harus ada satu lampiran materi.',
            'items.array' => 'Format daftar lampiran tidak valid.',
            'items.min' => 'Minimal harus ada satu lampiran materi.',
            'items.*.label.max' => 'Judul lampiran maksimal 120 karakter.',
            'items.*.input_mode.required' => 'Sumber lampiran wajib dipilih.',
            'items.*.input_mode.in' => 'Sumber lampiran tidak valid.',
            'items.*.external_url.url' => 'Tautan eksternal harus berupa URL yang valid.',
            'items.*.external_url.max' => 'Tautan eksternal maksimal 1.000 karakter.',
            'items.*.aspect_ratio.in' => 'Pilihan rasio video tidak valid.',
            'items.*.file.file' => 'Berkas lampiran tidak valid.',
            'items.*.file.mimes' => 'Format berkas tidak didukung. Gunakan PDF, JPG, atau PNG.',
            'items.*.file.max' => 'Berkas gagal diunggah. Ukuran maksimal 10 MB.',
        ]);

        $type = $validated['type'];
        $itemErrors = [];

        foreach ($request->input('items', []) as $index => $row) {
            $mode = $row['input_mode'] ?? 'external';
            $hasFile = $request->hasFile("items.{$index}.file");
            $existingId = $row['existing_id'] ?? null;
            $hasExistingFile = $existingId && $material && MaterialItem::query()
                ->where('id', $existingId)
                ->where('material_id', $material->id)
                ->whereNotNull('file_path')
                ->exists();

            if ($type === 'video' && $mode === 'upload') {
                $itemErrors["items.{$index}.input_mode"] = 'Materi video tidak mendukung unggah berkas. Gunakan tautan YouTube.';

                continue;
            }

            if ($mode === 'upload' && ! $hasFile && ! $hasExistingFile) {
                $itemErrors["items.{$index}.file"] = 'Pilih berkas PDF atau gambar untuk diunggah.';
            }

            if ($mode === 'external') {
                $externalUrl = trim((string) ($row['external_url'] ?? ''));
                if ($externalUrl === '') {
                    $itemErrors["items.{$index}.external_url"] = $type === 'video'
                        ? 'Masukkan tautan YouTube.'
                        : 'Masukkan tautan Google Drive.';
                } elseif ($type === 'video' && ! MaterialItem::isYoutubeUrl($externalUrl)) {
                    $itemErrors["items.{$index}.external_url"] = 'Materi video harus memakai tautan YouTube.';
                } elseif ($type === 'leaflet' && ! MaterialItem::isDriveUrl($externalUrl)) {
                    $itemErrors["items.{$index}.external_url"] = 'Materi leaflet harus memakai tautan Google Drive. Untuk YouTube, ubah Tipe Materi ke Video.';
                }
            }
        }

        if (! empty($itemErrors)) {
            throw ValidationException::withMessages($itemErrors);
        }

        return $validated;
    }

    protected function syncItems(Material $material, Request $request): void
    {
        $existingItems = $material->items()->get()->keyBy('id');
        $keptIds = [];

        foreach ($request->input('items', []) as $index => $row) {
            $existingId = isset($row['existing_id']) ? (int) $row['existing_id'] : null;
            $existing = $existingId ? $existingItems->get($existingId) : null;
            $mode = $row['input_mode'] ?? 'external';
            $label = trim((string) ($row['label'] ?? '')) ?: null;

            $sourceType = 'external';
            $filePath = null;
            $externalUrl = null;

            if ($mode === 'upload') {
                $sourceType = 'upload';
                if ($request->hasFile("items.{$index}.file")) {
                    if ($existing && $existing->file_path && Storage::disk('public')->exists($existing->file_path)) {
                        Storage::disk('public')->delete($existing->file_path);
                    }
                    $filePath = $request->file("items.{$index}.file")->store('materials', 'public');
                } elseif ($existing && $existing->file_path) {
                    $filePath = $existing->file_path;
                }
            } else {
                $externalUrl = trim((string) ($row['external_url'] ?? ''));
                $sourceType = MaterialItem::detectExternalSourceType($externalUrl);
                if ($existing && $existing->file_path && Storage::disk('public')->exists($existing->file_path)) {
                    Storage::disk('public')->delete($existing->file_path);
                }
            }

            $aspectRatio = $sourceType === 'youtube' ? ($row['aspect_ratio'] ?? 'auto') : 'auto';

            if ($existing) {
                $existing->update([
                    'label' => $label,
                    'source_type' => $sourceType,
                    'file_path' => $filePath,
                    'external_url' => $externalUrl,
                    'aspect_ratio' => $aspectRatio,
                    'sort_order' => $index + 1,
                ]);
                $keptIds[] = $existing->id;
            } else {
                $created = $material->items()->create([
                    'label' => $label,
                    'source_type' => $sourceType,
                    'file_path' => $filePath,
                    'external_url' => $externalUrl,
                    'aspect_ratio' => $aspectRatio,
                    'sort_order' => $index + 1,
                ]);
                $keptIds[] = $created->id;
            }
        }

        // Hapus item yang dibuang dari form beserta file fisiknya
        foreach ($existingItems as $id => $item) {
            if (! in_array($id, $keptIds, true)) {
                if ($item->file_path && Storage::disk('public')->exists($item->file_path)) {
                    Storage::disk('public')->delete($item->file_path);
                }
                $item->delete();
            }
        }
    }

    protected function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'materi';
        $slug = $base;
        $counter = 2;

        while (Material::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
