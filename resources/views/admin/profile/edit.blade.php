@extends('layouts.admin')

@section('title', 'Profil Akun — Panel Admin')
@section('heading', 'Profil Akun')

@section('content')
    <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6">
        <form action="{{ route('admin.profile.update') }}" method="POST"
              x-data="{ submitting: false }"
              @submit="submitting = true"
              @pageshow.window="submitting = false"
              class="space-y-5">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="space-y-2">
                    <label for="name" class="block text-sm font-semibold text-slate-800">Nama Petugas <span aria-hidden="true" class="text-red-600">*</span></label>
                    <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required
                           @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                           placeholder="Petugas Inovasi PKRS"
                           class="w-full min-h-11 px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('name') ? 'border-red-500' : 'border-slate-300' }}">
                    @error('name')
                        <p id="name-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-2">
                    <label for="username" class="block text-sm font-semibold text-slate-800">Username</label>
                    <input id="username" type="text" value="{{ $user->username }}" disabled
                           aria-describedby="username-help"
                           class="w-full min-h-11 px-4 py-2 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-500 cursor-not-allowed">
                    <p id="username-help" class="text-xs text-slate-500">Username tidak dapat diubah.</p>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 space-y-4">
                <div>
                    <h2 class="text-sm font-semibold text-slate-900">Ganti Password</h2>
                    <p class="text-xs text-slate-500">Kosongkan kolom di bawah jika tidak ingin mengganti password.</p>
                </div>

                <div class="space-y-2" x-data="{ showCurrent: false }">
                    <label for="current_password" class="block text-sm font-semibold text-slate-800">Password Saat Ini</label>
                    <div class="relative">
                        <input id="current_password" name="current_password" :type="showCurrent ? 'text' : 'password'"
                               autocomplete="current-password"
                               @error('current_password') aria-invalid="true" aria-describedby="current-password-error" @enderror
                               placeholder="Masukkan password saat ini"
                               class="w-full min-h-11 pl-4 pr-12 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('current_password') ? 'border-red-500' : 'border-slate-300' }}">
                        <button type="button"
                                @click="showCurrent = !showCurrent"
                                :aria-pressed="showCurrent.toString()"
                                :aria-label="showCurrent ? 'Sembunyikan password saat ini' : 'Tampilkan password saat ini'"
                                class="absolute inset-y-0 right-0 min-w-11 px-3 flex items-center justify-center text-slate-500 hover:text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary rounded-r-xl cursor-pointer">
                            <svg x-show="!showCurrent" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                            <svg x-show="showCurrent" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                            </svg>
                        </button>
                    </div>
                    @error('current_password')
                        <p id="current-password-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-2" x-data="{ showNew: false }">
                        <label for="password" class="block text-sm font-semibold text-slate-800">Password Baru</label>
                        <div class="relative">
                            <input id="password" name="password" :type="showNew ? 'text' : 'password'"
                                   autocomplete="new-password"
                                   minlength="8"
                                   @error('password') aria-invalid="true" @enderror
                                   aria-describedby="password-help{{ $errors->has('password') ? ' password-error' : '' }}"
                                   placeholder="Minimal 8 karakter"
                                   class="w-full min-h-11 pl-4 pr-12 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('password') ? 'border-red-500' : 'border-slate-300' }}">
                            <button type="button"
                                    @click="showNew = !showNew"
                                    :aria-pressed="showNew.toString()"
                                    :aria-label="showNew ? 'Sembunyikan password baru' : 'Tampilkan password baru'"
                                    class="absolute inset-y-0 right-0 min-w-11 px-3 flex items-center justify-center text-slate-500 hover:text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary rounded-r-xl cursor-pointer">
                                <svg x-show="!showNew" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="showNew" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                        <p id="password-help" class="text-xs text-slate-500">Minimal 8 karakter.</p>
                        @error('password')
                            <p id="password-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2" x-data="{ showConfirm: false }">
                        <label for="password_confirmation" class="block text-sm font-semibold text-slate-800">Konfirmasi Password Baru</label>
                        <div class="relative">
                            <input id="password_confirmation" name="password_confirmation" :type="showConfirm ? 'text' : 'password'"
                                   autocomplete="new-password"
                                   minlength="8"
                                   placeholder="Ulangi password baru"
                                   class="w-full min-h-11 pl-4 pr-12 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                            <button type="button"
                                    @click="showConfirm = !showConfirm"
                                    :aria-pressed="showConfirm.toString()"
                                    :aria-label="showConfirm ? 'Sembunyikan konfirmasi password' : 'Tampilkan konfirmasi password'"
                                    class="absolute inset-y-0 right-0 min-w-11 px-3 flex items-center justify-center text-slate-500 hover:text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary rounded-r-xl cursor-pointer">
                                <svg x-show="!showConfirm" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                </svg>
                                <svg x-show="showConfirm" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="pt-2">
                <x-button variant="primary" type="submit" x-bind:disabled="submitting" x-bind:aria-busy="submitting.toString()" class="w-full sm:w-auto">
                    <span x-show="!submitting">Simpan Perubahan</span>
                    <span x-show="submitting" x-cloak>Menyimpan...</span>
                </x-button>
            </div>
        </form>
    </div>
@endsection
