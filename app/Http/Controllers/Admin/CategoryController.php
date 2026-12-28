<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Category;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));

        $categories = Category::query()
            ->withCount('materials')
            ->when($search !== '', fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('qr_code', 'like', "%{$search}%"))
            ->ordered()
            ->paginate(15)
            ->onEachSide(1)
            ->withQueryString();

        return view('admin.categories.index', compact('categories', 'search'));
    }

    public function create(): View
    {
        return view('admin.categories.create');
    }

    public function store(Request $request): RedirectResponse
    {
        // Normalisasi sebelum validasi agar pengecekan unique konsisten di DB case-sensitive.
        $request->merge([
            'qr_code' => Str::lower(trim((string) $request->input('qr_code'))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'qr_code' => ['required', 'string', 'max:60', 'alpha_dash', Rule::unique('categories', 'qr_code'), Rule::notIn(['portal'])],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'qr_code.required' => 'Kode QR wajib diisi.',
            'qr_code.alpha_dash' => 'Kode QR hanya boleh berisi huruf, angka, tanda hubung, atau garis bawah.',
            'qr_code.unique' => 'Kode QR sudah digunakan kategori lain. Gunakan kode yang berbeda.',
            'qr_code.not_in' => 'Kode QR tidak boleh memakai kata portal.',
        ]);

        $slug = $this->generateUniqueSlug($validated['name']);

        $category = Category::query()->create([
            'name' => $validated['name'],
            'slug' => $slug,
            'qr_code' => Str::lower($validated['qr_code']),
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active', true),
        ]);

        ActivityLog::record('created', 'Kategori', 'Menambahkan kategori '.$category->name);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori edukasi berhasil ditambahkan.');
    }

    public function edit(Category $category): View
    {
        return view('admin.categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category): RedirectResponse
    {
        $request->merge([
            'qr_code' => Str::lower(trim((string) $request->input('qr_code'))),
        ]);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'qr_code' => ['required', 'string', 'max:60', 'alpha_dash', Rule::unique('categories', 'qr_code')->ignore($category->id), Rule::notIn(['portal'])],
            'description' => ['nullable', 'string', 'max:500'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'name.required' => 'Nama kategori wajib diisi.',
            'qr_code.required' => 'Kode QR wajib diisi.',
            'qr_code.alpha_dash' => 'Kode QR hanya boleh berisi huruf, angka, tanda hubung, atau garis bawah.',
            'qr_code.unique' => 'Kode QR sudah digunakan kategori lain. Gunakan kode yang berbeda.',
            'qr_code.not_in' => 'Kode QR tidak boleh memakai kata portal.',
        ]);

        $slug = $category->name !== $validated['name']
            ? $this->generateUniqueSlug($validated['name'], $category->id)
            : $category->slug;

        $category->update([
            'name' => $validated['name'],
            'slug' => $slug,
            'qr_code' => Str::lower($validated['qr_code']),
            'description' => $validated['description'] ?? null,
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
            'is_active' => $request->boolean('is_active'),
        ]);

        ActivityLog::record('updated', 'Kategori', 'Memperbarui kategori '.$category->name);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori edukasi berhasil diperbarui.');
    }

    public function destroy(Category $category): RedirectResponse
    {
        if ($category->materials()->exists()) {
            return back()->with('error', 'Kategori tidak dapat dihapus karena masih memiliki materi edukasi. Pindahkan atau hapus materi di dalamnya terlebih dahulu.');
        }

        $name = $category->name;
        $category->delete();
        ActivityLog::record('deleted', 'Kategori', 'Menghapus kategori '.$name);

        return redirect()
            ->route('admin.categories.index')
            ->with('success', 'Kategori edukasi berhasil dihapus.');
    }

    protected function generateUniqueSlug(string $name, ?int $ignoreId = null): string
    {
        $base = Str::slug($name) ?: 'kategori';
        $slug = $base;
        $counter = 2;

        while (Category::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
