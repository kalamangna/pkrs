<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Innovation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class InnovationController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $search = trim((string) $request->string('q'));

        $innovations = Innovation::query()
            ->when(! $user->isSuperAdmin(), fn ($q) => $q->where('id', $user->innovation_id))
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->ordered()
            ->paginate(15)
            ->withQueryString();

        return view('admin.innovations.index', compact('innovations', 'search'));
    }

    public function create(Request $request): View
    {
        abort_unless($request->user()->isSuperAdmin(), 403);

        return view('admin.innovations.create');
    }

    public function store(Request $request): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);

        $validated = $this->validateInnovation($request);

        $logoPath = $request->hasFile('logo')
            ? $request->file('logo')->store('innovations', 'public')
            : null;

        $innovation = Innovation::query()->create([
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'logo_path' => $logoPath,
            'target_url' => $validated['target_url'],
            'is_external' => $request->boolean('is_external'),
            'is_active' => $request->boolean('is_active', true),
            'sort_order' => (int) ($validated['sort_order'] ?? 0),
        ]);

        ActivityLog::record('created', 'Inovasi', 'Menambahkan inovasi '.$innovation->title);

        return redirect()
            ->route('admin.innovations.index')
            ->with('success', 'Inovasi PKRS berhasil ditambahkan.');
    }

    public function edit(Request $request, Innovation $innovation): View
    {
        abort_unless($request->user()->canManageInnovation($innovation), 403);

        return view('admin.innovations.edit', compact('innovation'));
    }

    public function update(Request $request, Innovation $innovation): RedirectResponse
    {
        abort_unless($request->user()->canManageInnovation($innovation), 403);

        $validated = $this->validateInnovation($request);

        $logoPath = $innovation->logo_path;
        if ($request->hasFile('logo')) {
            if ($logoPath && ! str_starts_with($logoPath, 'images/') && Storage::disk('public')->exists($logoPath)) {
                Storage::disk('public')->delete($logoPath);
            }
            $logoPath = $request->file('logo')->store('innovations', 'public');
        }

        $slug = $innovation->title !== $validated['title']
            ? $this->generateUniqueSlug($validated['title'], $innovation->id)
            : $innovation->slug;

        $isSuperAdmin = $request->user()->isSuperAdmin();

        $innovation->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'logo_path' => $logoPath,
            'target_url' => (! $isSuperAdmin && $innovation->slug === 'ikan-lele') ? $innovation->target_url : $validated['target_url'],
            'is_external' => $isSuperAdmin ? $request->boolean('is_external') : $innovation->is_external,
            'is_active' => $isSuperAdmin ? $request->boolean('is_active') : $innovation->is_active,
            'sort_order' => $isSuperAdmin ? (int) ($validated['sort_order'] ?? 0) : $innovation->sort_order,
        ]);

        ActivityLog::record('updated', 'Inovasi', 'Memperbarui inovasi '.$innovation->title);

        if (! $request->user()->isSuperAdmin()) {
            return redirect()
                ->route('admin.dashboard')
                ->with('success', 'Inovasi PKRS berhasil diperbarui.');
        }

        return redirect()
            ->route('admin.innovations.index')
            ->with('success', 'Inovasi PKRS berhasil diperbarui.');
    }

    public function toggleStatus(Request $request, Innovation $innovation): RedirectResponse
    {
        abort_unless($request->user()->canManageInnovation($innovation), 403);

        $innovation->update(['is_active' => ! $innovation->is_active]);

        $statusText = $innovation->is_active ? 'diaktifkan' : 'dinonaktifkan';
        ActivityLog::record('toggled', 'Inovasi', "Inovasi {$innovation->title} {$statusText}");

        return back()->with('success', "Inovasi PKRS berhasil {$statusText}.");
    }

    public function destroy(Request $request, Innovation $innovation): RedirectResponse
    {
        abort_unless($request->user()->isSuperAdmin(), 403);

        if ($innovation->logo_path && ! str_starts_with($innovation->logo_path, 'images/') && Storage::disk('public')->exists($innovation->logo_path)) {
            Storage::disk('public')->delete($innovation->logo_path);
        }

        $title = $innovation->title;
        $innovation->delete();
        ActivityLog::record('deleted', 'Inovasi', 'Menghapus inovasi '.$title);

        return redirect()
            ->route('admin.innovations.index')
            ->with('success', 'Inovasi PKRS berhasil dihapus.');
    }

    protected function validateInnovation(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:120'],
            'subtitle' => ['nullable', 'string', 'max:160'],
            'description' => ['nullable', 'string', 'max:500'],
            'target_url' => ['required', 'string', 'max:500', 'regex:#^(https?://|/(?!/))#'],
            'logo' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'title.required' => 'Nama inovasi wajib diisi.',
            'target_url.required' => 'Tautan tujuan inovasi wajib diisi.',
            'target_url.regex' => 'Tautan tujuan harus diawali tanda garis miring atau https.',
            'logo.image' => 'Logo inovasi harus berupa berkas gambar.',
            'logo.max' => 'Logo gagal diunggah. Ukuran maksimal 2 MB.',
        ]);
    }

    protected function generateUniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'inovasi';
        $slug = $base;
        $counter = 2;

        while (Innovation::query()
            ->where('slug', $slug)
            ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->exists()) {
            $slug = "{$base}-{$counter}";
            $counter++;
        }

        return $slug;
    }
}
