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

        $innovation = Innovation::query()->create([
            'title' => $validated['title'],
            'slug' => $this->generateUniqueSlug($validated['title']),
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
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

        $isLockedIkanLele = $innovation->slug === 'ikan-lele';

        // Pertahankan slug ikan-lele agar kunci target_url tidak lepas saat judul diubah.
        $slug = (! $isLockedIkanLele && $innovation->title !== $validated['title'])
            ? $this->generateUniqueSlug($validated['title'], $innovation->id)
            : $innovation->slug;

        $isSuperAdmin = $request->user()->isSuperAdmin();

        $innovation->update([
            'title' => $validated['title'],
            'slug' => $slug,
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'] ?? null,
            'target_url' => (! $isSuperAdmin && $isLockedIkanLele) ? $innovation->target_url : $validated['target_url'],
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
            'target_url' => [
                'required',
                'string',
                'max:500',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $url = (string) $value;
                    if (preg_match('/\s/', $url)) {
                        $fail('Tautan tujuan tidak boleh mengandung spasi atau baris baru.');

                        return;
                    }

                    if (str_starts_with($url, '/')) {
                        if (str_starts_with($url, '//')) {
                            $fail('Tautan tujuan harus diawali /, http://, atau https://.');
                        }

                        return;
                    }

                    $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
                    $host = parse_url($url, PHP_URL_HOST);
                    if (! filter_var($url, FILTER_VALIDATE_URL) || ! in_array($scheme, ['http', 'https'], true) || ! $host) {
                        $fail('Tautan tujuan harus diawali /, http://, atau https:// dengan alamat valid.');
                    }
                },
            ],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'title.required' => 'Nama inovasi wajib diisi.',
            'title.max' => 'Nama inovasi maksimal 120 karakter.',
            'subtitle.max' => 'Subjudul singkat maksimal 160 karakter.',
            'description.max' => 'Deskripsi singkat maksimal 500 karakter.',
            'target_url.required' => 'Tautan tujuan inovasi wajib diisi.',
            'target_url.max' => 'Tautan tujuan maksimal 500 karakter.',
            'sort_order.integer' => 'Urutan tampil harus berupa angka bulat.',
            'sort_order.min' => 'Urutan tampil minimal 0.',
            'sort_order.max' => 'Urutan tampil maksimal 9.999.',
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
