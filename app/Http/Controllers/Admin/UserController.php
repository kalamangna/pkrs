<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Innovation;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));

        $users = User::query()
            ->with('innovation')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('username', 'like', "%{$search}%");
                });
            })
            ->orderBy('role')
            ->orderBy('name')
            ->paginate(15)
            ->withQueryString();

        return view('admin.users.index', compact('users', 'search'));
    }

    public function create(): View
    {
        $innovations = Innovation::query()->ordered()->get();

        return view('admin.users.create', compact('innovations'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateUser($request);

        $created = User::query()->create([
            'name' => $validated['name'],
            'username' => $validated['username'],
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'],
            'innovation_id' => $validated['role'] === 'innovation_admin' ? (int) $validated['innovation_id'] : null,
        ]);

        ActivityLog::record('created', 'Akun', 'Menambahkan akun '.$created->username);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun petugas berhasil ditambahkan.');
    }

    public function edit(User $user): View
    {
        $innovations = Innovation::query()->ordered()->get();

        return view('admin.users.edit', compact('user', 'innovations'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        $validated = $this->validateUser($request, $user);

        if ($request->user()->id === $user->id && $validated['role'] !== 'super_admin') {
            return back()
                ->withInput()
                ->withErrors(['role' => 'Peran akun yang sedang login tidak dapat diturunkan.']);
        }

        $payload = [
            'name' => $validated['name'],
            'username' => $validated['username'],
            'role' => $validated['role'],
            'innovation_id' => $validated['role'] === 'innovation_admin' ? (int) $validated['innovation_id'] : null,
        ];

        if (! empty($validated['password'])) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);
        ActivityLog::record('updated', 'Akun', 'Memperbarui akun '.$user->username);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun petugas berhasil diperbarui.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($request->user()->id === $user->id) {
            return back()->with('error', 'Akun yang sedang login tidak dapat dihapus.');
        }

        $username = $user->username;
        $user->delete();
        ActivityLog::record('deleted', 'Akun', 'Menghapus akun '.$username);

        return redirect()
            ->route('admin.users.index')
            ->with('success', 'Akun petugas berhasil dihapus.');
    }

    protected function validateUser(Request $request, ?User $user = null): array
    {
        $request->merge([
            'username' => trim((string) $request->input('username')),
        ]);

        $passwordRules = $user ? ['nullable', 'string', 'min:8'] : ['required', 'string', 'min:8'];

        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'username' => ['required', 'string', 'max:60', 'alpha_dash:ascii', Rule::unique('users', 'username')->ignore($user?->id)],
            'password' => $passwordRules,
            'role' => ['required', Rule::in(['super_admin', 'innovation_admin'])],
            'innovation_id' => ['nullable', 'required_if:role,innovation_admin', 'exists:innovations,id'],
        ], [
            'name.required' => 'Nama petugas wajib diisi.',
            'name.max' => 'Nama petugas maksimal 120 karakter.',
            'username.required' => 'Username wajib diisi.',
            'username.max' => 'Username maksimal 60 karakter.',
            'username.alpha_dash' => 'Username hanya boleh berisi huruf Latin, angka, tanda hubung, atau garis bawah.',
            'username.unique' => 'Username sudah digunakan akun lain.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'role.required' => 'Peran akun wajib dipilih.',
            'role.in' => 'Peran akun tidak valid.',
            'innovation_id.required_if' => 'Pilih inovasi yang dikelola untuk akun admin inovasi.',
            'innovation_id.exists' => 'Inovasi yang dipilih tidak ditemukan.',
        ]);
    }
}
