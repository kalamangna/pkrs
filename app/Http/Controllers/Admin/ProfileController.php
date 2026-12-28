<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('admin.profile.edit', [
            'user' => $request->user(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'current_password' => ['nullable', 'required_with:password', 'current_password'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ], [
            'name.required' => 'Nama petugas wajib diisi.',
            'current_password.required_with' => 'Password saat ini wajib diisi untuk mengganti password.',
            'current_password.current_password' => 'Password saat ini tidak sesuai.',
            'password.min' => 'Password baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak sesuai.',
        ]);

        $payload = [
            'name' => $validated['name'],
        ];

        $passwordChanged = ! empty($validated['password']);
        if ($passwordChanged) {
            $payload['password'] = Hash::make($validated['password']);
        }

        $user->update($payload);
        if ($passwordChanged) {
            $request->session()->regenerate();
        }
        ActivityLog::record('updated', 'Profil', 'Memperbarui profil akun sendiri');

        return redirect()
            ->route('admin.profile.edit')
            ->with('success', 'Profil akun berhasil diperbarui.');
    }
}
