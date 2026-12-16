<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Petugas PKRS — UPT RSUD Sinjai</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset('images/logo-sinjai.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 font-sans antialiased flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 space-y-6">
        <div class="space-y-1">
            <p class="text-xs font-bold uppercase tracking-wider text-primary">UPT RSUD Sinjai</p>
            <h1 class="text-2xl font-extrabold text-slate-900">Login Petugas PKRS</h1>
            <p class="text-sm text-slate-600">Kelola materi edukasi dan laporan STARKES.</p>
        </div>

        <form action="{{ route('login.attempt') }}" method="POST"
              x-data="{ submitting: false }"
              @submit="submitting = true"
              class="space-y-4">
            @csrf

            <div class="space-y-1.5">
                <label for="username" class="block text-sm font-semibold text-slate-800">Username</label>
                <input id="username" name="username" type="text" value="{{ old('username') }}" required autofocus
                       placeholder="admin"
                       class="w-full min-h-11 px-3.5 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('username') ? 'border-red-500' : 'border-slate-300' }}">
                @error('username')
                    <p class="text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="space-y-1.5" x-data="{ showPassword: false }">
                <label for="password" class="block text-sm font-semibold text-slate-800">Password</label>
                <div class="relative">
                    <input id="password" name="password" :type="showPassword ? 'text' : 'password'" required
                           placeholder="********"
                           class="w-full min-h-11 pl-3.5 pr-12 py-2.5 rounded-xl border text-sm focus:outline-none focus:ring-2 focus:ring-primary {{ $errors->has('password') ? 'border-red-500' : 'border-slate-300' }}">
                    <button type="button"
                            @click="showPassword = !showPassword"
                            :aria-label="showPassword ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi'"
                            class="absolute inset-y-0 right-0 px-3 flex items-center text-slate-500 hover:text-slate-800 focus:outline-none focus:ring-2 focus:ring-primary rounded-r-xl cursor-pointer">
                        <svg x-show="!showPassword" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                        </svg>
                        <svg x-show="showPassword" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <p class="text-xs font-medium text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <label class="flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                <input type="checkbox" name="remember" value="1" class="rounded border-slate-300 text-primary focus:ring-primary">
                <span>Ingat sesi login</span>
            </label>

            <x-button variant="primary" type="submit" x-bind:disabled="submitting" class="w-full">
                <span x-show="!submitting">Login</span>
                <span x-show="submitting" x-cloak>Memproses...</span>
            </x-button>
        </form>
    </div>

</body>
</html>
