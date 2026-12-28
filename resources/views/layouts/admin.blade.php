@php
    $siteSettings = \App\Models\Setting::allMap();
    $siteTitle = $siteSettings['site_title'] ?? 'IKAN LELE';
    $institutionName = $siteSettings['institution_name'] ?? 'UPT RSUD Sinjai';
    $logoPath = $siteSettings['logo_path'] ?? '';
@endphp
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', 'Panel Admin — ' . (auth()->user()?->isSuperAdmin() ? $institutionName : (auth()->user()?->innovation?->title ?? $institutionName)))</title>
    <meta name="robots" content="noindex, nofollow">
    <meta name="theme-color" content="#065f46">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body x-data="{ sidebarOpen: false }" @keydown.escape.window="if (sidebarOpen) sidebarOpen = false" class="min-h-screen min-h-dvh bg-slate-50 text-slate-900 font-sans antialiased">
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:rounded-xl focus:bg-primary focus:text-white focus:text-sm focus:font-semibold focus:outline-none focus:ring-2 focus:ring-white">
        Lewati ke konten utama
    </a>

    <div class="min-h-screen min-h-dvh flex">
        <!-- Mobile Drawer Backdrop -->
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-slate-900/50 lg:hidden no-print"></div>

        <!-- Sidebar -->
        <aside id="admin-sidebar"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-slate-200 text-slate-900 flex flex-col justify-between transition-transform lg:translate-x-0 lg:sticky lg:top-0 lg:h-dvh shrink-0 overflow-hidden pb-[env(safe-area-inset-bottom)] no-print">
            <div class="flex-1 flex flex-col min-h-0">
                <div class="h-16 px-5 shrink-0 flex items-center justify-between border-b border-slate-200">
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
                        @if ($logoPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($logoPath))
                            <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($logoPath) }}"
                                 width="36"
                                 height="36"
                                 alt="Logo {{ $institutionName }}"
                                 class="h-9 w-9 object-contain rounded-lg shrink-0">
                        @else
                            <img src="{{ asset('images/logo.png') }}"
                                 width="36"
                                 height="36"
                                 alt="Logo {{ $institutionName }}"
                                 class="h-9 w-9 object-contain shrink-0">
                        @endif
                        <div class="min-w-0">
                            <span class="block text-sm font-semibold text-primary-dark truncate">Panel Admin</span>
                            <span class="block text-xs text-slate-500 font-medium truncate">{{ $institutionName }}</span>
                        </div>
                    </a>
                    <button type="button" @click="sidebarOpen = false" aria-label="Tutup menu"
                            class="lg:hidden h-11 w-11 inline-flex items-center justify-center rounded-xl text-slate-500 hover:bg-slate-100 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <nav class="flex-1 overflow-y-auto p-4 space-y-1" aria-label="Menu admin">
                    <a href="{{ route('admin.dashboard') }}"
                       class="min-h-11 px-3 py-2 rounded-xl text-sm font-medium flex items-center gap-3 transition-colors {{ request()->routeIs('admin.dashboard') ? 'bg-primary text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                        {{ auth()->user()->canManageIkanLele() ? 'Dasbor Statistik' : 'Dasbor Inovasi' }}
                    </a>

                    @if (auth()->user()->isSuperAdmin())
                        <p class="px-3 pt-4 pb-1 text-xs font-medium text-slate-500">
                            Portal PKRS
                        </p>
                        <a href="{{ route('admin.innovations.index') }}"
                           class="min-h-11 px-3 py-2 rounded-xl text-sm font-medium flex items-center gap-3 transition-colors {{ request()->routeIs('admin.innovations.*') ? 'bg-primary text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            Inovasi PKRS
                        </a>
                    @elseif (auth()->user()->innovation)
                        <p class="px-3 pt-4 pb-1 text-xs font-medium text-slate-500">
                            Inovasi Saya
                        </p>
                        <a href="{{ route('admin.innovations.edit', auth()->user()->innovation) }}"
                           class="min-h-11 px-3 py-2 rounded-xl text-sm font-medium flex items-center gap-3 transition-colors {{ request()->routeIs('admin.innovations.*') ? 'bg-primary text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            Profil {{ auth()->user()->innovation->title }}
                        </a>
                    @endif

                    @if (auth()->user()->canManageIkanLele())
                        <p class="px-3 pt-4 pb-1 text-xs font-medium text-slate-500">
                            Modul IKAN LELE
                        </p>
                        <a href="{{ route('admin.categories.index') }}"
                           class="min-h-11 px-3 py-2 rounded-xl text-sm font-medium flex items-center gap-3 transition-colors {{ request()->routeIs('admin.categories.*', 'admin.qr.*') ? 'bg-primary text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            Kategori dan QR Code
                        </a>
                        <a href="{{ route('admin.materials.index') }}"
                           class="min-h-11 px-3 py-2 rounded-xl text-sm font-medium flex items-center gap-3 transition-colors {{ request()->routeIs('admin.materials.*') ? 'bg-primary text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            Materi Edukasi
                        </a>
                        <a href="{{ route('admin.reports.index') }}"
                           class="min-h-11 px-3 py-2 rounded-xl text-sm font-medium flex items-center gap-3 transition-colors {{ request()->routeIs('admin.reports.*') ? 'bg-primary text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            Laporan STARKES
                        </a>
                    @endif

                    @if (auth()->user()->isSuperAdmin())
                        <p class="px-3 pt-4 pb-1 text-xs font-medium text-slate-500">
                            Sistem
                        </p>
                        <a href="{{ route('admin.users.index') }}"
                           class="min-h-11 px-3 py-2 rounded-xl text-sm font-medium flex items-center gap-3 transition-colors {{ request()->routeIs('admin.users.*') ? 'bg-primary text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            Akun Petugas
                        </a>
                        <a href="{{ route('admin.activity-logs.index') }}"
                           class="min-h-11 px-3 py-2 rounded-xl text-sm font-medium flex items-center gap-3 transition-colors {{ request()->routeIs('admin.activity-logs.*') ? 'bg-primary text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            Log Aktivitas
                        </a>
                        <a href="{{ route('admin.settings.edit') }}"
                           class="min-h-11 px-3 py-2 rounded-xl text-sm font-medium flex items-center gap-3 transition-colors {{ request()->routeIs('admin.settings.*') ? 'bg-primary text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                            Pengaturan Portal
                        </a>
                    @endif

                    <p class="px-3 pt-4 pb-1 text-xs font-medium text-slate-500">
                        Akun Saya
                    </p>
                    <a href="{{ route('admin.profile.edit') }}"
                       class="min-h-11 px-3 py-2 rounded-xl text-sm font-medium flex items-center gap-3 transition-colors {{ request()->routeIs('admin.profile.*') ? 'bg-primary text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                        Profil Akun
                    </a>
                </nav>
            </div>

            <div class="shrink-0 p-4 border-t border-slate-200 space-y-1 bg-white">
                <a href="{{ route('portal.index') }}" target="_blank" rel="noopener noreferrer"
                   aria-label="Buka Portal PKRS (tab baru)"
                   class="min-h-11 sm:min-h-10 px-3 py-2 rounded-xl text-xs font-medium text-slate-700 hover:bg-slate-100 flex items-center justify-between">
                    <span>Buka Portal PKRS</span>
                    <span aria-hidden="true">&rarr;</span>
                </a>
                @if (! auth()->user()->isSuperAdmin() && auth()->user()->innovation)
                    <a href="{{ auth()->user()->innovation->resolved_url }}" target="_blank" rel="noopener noreferrer"
                       aria-label="Buka {{ auth()->user()->innovation->title }} (tab baru)"
                       class="min-h-11 sm:min-h-10 px-3 py-2 rounded-xl text-xs font-medium text-slate-700 hover:bg-slate-100 flex items-center justify-between">
                        <span class="truncate">Buka {{ auth()->user()->innovation->title }}</span>
                        <span aria-hidden="true" class="shrink-0">&rarr;</span>
                    </a>
                @endif
                <form action="{{ route('logout') }}" method="POST" x-data="{ submitting: false }" @submit="submitting = true" @pageshow.window="submitting = false">
                    @csrf
                    <button type="submit"
                            x-bind:disabled="submitting"
                            x-bind:aria-busy="submitting.toString()"
                            class="w-full min-h-11 px-3 py-2 rounded-xl text-sm font-medium text-left text-red-700 hover:bg-red-50 transition-colors disabled:opacity-60 disabled:cursor-not-allowed cursor-pointer">
                        <span x-show="!submitting">Logout</span>
                        <span x-show="submitting" x-cloak>Logout...</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Main Area -->
        <div class="flex-1 flex flex-col min-w-0">
            <header class="min-h-16 pt-[env(safe-area-inset-top)] bg-white border-b border-slate-200 px-4 sm:px-6 flex items-center justify-between gap-4 sticky top-0 z-20 no-print">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button" @click="sidebarOpen = true" aria-label="Buka menu"
                            aria-controls="admin-sidebar"
                            :aria-expanded="sidebarOpen.toString()"
                            class="lg:hidden min-h-11 min-w-11 p-2 rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-50 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <h1 class="text-base sm:text-lg font-semibold text-slate-900 truncate">
                        @yield('heading', 'Dasbor')
                    </h1>
                </div>

                <div class="hidden sm:flex items-center gap-3">
                    <x-badge :variant="auth()->user()->isSuperAdmin() ? 'info' : 'success'">
                        {{ auth()->user()->isSuperAdmin() ? 'Super Admin' : 'Admin Inovasi' }}
                    </x-badge>
                    <span class="text-xs sm:text-sm font-medium text-slate-600 truncate max-w-xs">
                        {{ auth()->user()->name ?? $institutionName }}
                    </span>
                </div>
            </header>

            <main id="main-content" tabindex="-1" class="flex-1 p-4 pb-[max(1rem,env(safe-area-inset-bottom))] sm:p-6 lg:p-8 max-w-6xl w-full mx-auto space-y-6 focus:outline-none">
                @if (session('success'))
                    <x-alert variant="success" :message="session('success')" />
                @endif
                @if (session('error'))
                    <x-alert variant="danger" :message="session('error')" />
                @endif

                @yield('content')
            </main>
        </div>
    </div>

    <x-confirm-modal />
    @stack('scripts')
</body>
</html>
