@php
    $isEditingSelf = isset($user) && auth()->id() === $user->id;
@endphp

<div class="space-y-4" x-data="{
    role: {{ \Illuminate\Support\Js::from(old('role', $user->role ?? 'innovation_admin')) }}
}">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="space-y-2">
            <label for="name" class="block text-sm font-semibold text-slate-800">Nama Petugas <span aria-hidden="true" class="text-red-600">*</span></label>
            <input id="name" name="name" type="text" value="{{ old('name', $user->name ?? '') }}" required
                   @error('name') aria-invalid="true" aria-describedby="name-error" @enderror
                   placeholder="Petugas Inovasi PKRS"
                   class="w-full min-h-11 px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('name') ? 'border-red-500' : 'border-slate-300' }}">
            @error('name')
                <p id="name-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-2">
            <label for="username" class="block text-sm font-semibold text-slate-800">Username <span aria-hidden="true" class="text-red-600">*</span></label>
            <input id="username" name="username" type="text" value="{{ old('username', $user->username ?? '') }}" required
                   autocapitalize="none" autocorrect="off" spellcheck="false"
                   @error('username') aria-invalid="true" aria-describedby="username-error" @enderror
                   placeholder="Contoh: admin_sapa"
                   class="w-full min-h-11 px-4 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('username') ? 'border-red-500' : 'border-slate-300' }}">
            @error('username')
                <p id="username-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
        <div class="space-y-2">
            <label for="role" class="block text-sm font-semibold text-slate-800">Peran Akun <span aria-hidden="true" class="text-red-600">*</span></label>
            @if ($isEditingSelf)
                <input type="hidden" name="role" value="{{ $user->role }}">
                <x-select id="role" disabled :aria-describedby="$errors->has('role') ? 'role-help role-error' : 'role-help'">
                    <option value="super_admin" selected>Super Admin</option>
                </x-select>
                <p id="role-help" class="text-xs text-slate-500">Peran akun yang sedang login tidak dapat diubah.</p>
            @else
                <x-select id="role" name="role" x-model="role" required :has-error="$errors->has('role')"
                          :aria-invalid="$errors->has('role') ? 'true' : null"
                          :aria-describedby="$errors->has('role') ? 'role-error' : null">
                    <option value="innovation_admin">Admin Inovasi</option>
                    <option value="super_admin">Super Admin</option>
                </x-select>
            @endif
            @error('role')
                <p id="role-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="space-y-2" x-show="role === 'innovation_admin'" x-cloak>
            <label for="innovation_id" class="block text-sm font-semibold text-slate-800">Inovasi yang Dikelola <span aria-hidden="true" class="text-red-600">*</span></label>
            <x-select id="innovation_id" name="innovation_id" x-bind:required="role === 'innovation_admin'" :has-error="$errors->has('innovation_id')"
                      :aria-invalid="$errors->has('innovation_id') ? 'true' : null"
                      :aria-describedby="$errors->has('innovation_id') ? 'innovation-id-error' : null">
                <option value="">Pilih Inovasi</option>
                @foreach ($innovations as $innovation)
                    <option value="{{ $innovation->id }}" @selected((string) old('innovation_id', $user->innovation_id ?? '') === (string) $innovation->id)>
                        {{ $innovation->title }}{{ $innovation->is_active ? '' : ' (Nonaktif)' }}
                    </option>
                @endforeach
            </x-select>
            @error('innovation_id')
                <p id="innovation-id-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <div class="space-y-2" x-data="{ showPassword: false }">
        <label for="password" class="block text-sm font-semibold text-slate-800">
            {{ isset($user) ? 'Password Baru' : 'Password' }}@unless(isset($user)) <span aria-hidden="true" class="text-red-600">*</span>@endunless
        </label>
        <div class="relative">
            <input id="password" name="password" :type="showPassword ? 'text' : 'password'"
                   {{ isset($user) ? '' : 'required' }}
                   autocomplete="new-password"
                   minlength="8"
                   @error('password') aria-invalid="true" @enderror
                   aria-describedby="password-help{{ $errors->has('password') ? ' password-error' : '' }}"
                   placeholder="Minimal 8 karakter"
                   class="w-full min-h-11 pl-4 pr-12 py-2 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('password') ? 'border-red-500' : 'border-slate-300' }}">
            <button type="button"
                    @click="showPassword = !showPassword"
                    :aria-pressed="showPassword.toString()"
                    :aria-label="showPassword ? 'Sembunyikan password' : 'Tampilkan password'"
                    class="absolute inset-y-0 right-0 min-w-11 px-3 flex items-center justify-center text-slate-500 hover:text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary rounded-r-xl cursor-pointer">
                <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                </svg>
                <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                </svg>
            </button>
        </div>
        <p id="password-help" class="text-xs text-slate-500">
            {{ isset($user) ? 'Minimal 8 karakter. Kosongkan jika tidak ingin mengganti password.' : 'Minimal 8 karakter.' }}
        </p>
        @error('password')
            <p id="password-error" role="alert" class="text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3 pt-2">
        <x-button variant="primary" type="submit" x-bind:disabled="submitting" x-bind:aria-busy="submitting.toString()" class="w-full sm:w-auto">
            <span x-show="!submitting">{{ isset($user) ? 'Simpan Perubahan' : 'Simpan Akun' }}</span>
            <span x-show="submitting" x-cloak>Menyimpan...</span>
        </x-button>
        <x-button variant="secondary" :href="route('admin.users.index')" class="w-full sm:w-auto">Batal</x-button>
    </div>
</div>
