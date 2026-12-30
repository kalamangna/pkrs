@php
    $siteSettings = \App\Models\Setting::allMap();
    $siteTitle = $siteSettings['site_title'] ?? 'IKAN LELE';
    $institutionName = $siteSettings['institution_name'] ?? 'UPT RSUD Sinjai';
    $unitName = $siteSettings['unit_name'] ?? 'Unit Promosi Kesehatan Rumah Sakit';
    $logoPath = $siteSettings['logo_path'] ?? '';
    $isPortalPage = request()->routeIs('portal.index');
    $defaultMetaDescription = $isPortalPage
        ? 'Portal inovasi layanan dan edukasi kesehatan digital UPT RSUD Sinjai untuk pasien dan keluarga.'
        : 'Leaflet dan video edukasi kesehatan digital untuk pasien dan keluarga UPT RSUD Sinjai.';
    $footerTodayVisits = \Illuminate\Support\Facades\Cache::remember(
        'pkrs_footer_today_visits',
        60,
        fn () => \App\Models\VisitLog::where('visited_at', '>=', now()->startOfDay())->count()
    );
    $footerTotalVisits = \Illuminate\Support\Facades\Cache::remember(
        'pkrs_footer_total_visits',
        60,
        fn () => \App\Models\VisitLog::count()
    );
    $defaultOgImage = asset('images/meta.png');
@endphp
<!DOCTYPE html>
<html lang="id" class="bg-primary-dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <title>@yield('title', ($isPortalPage ? 'Portal PKRS' : $siteTitle) . ' — ' . $institutionName)</title>
    <meta name="description" content="@yield('meta_description', $defaultMetaDescription)">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta name="theme-color" content="#065f46">
    <meta property="og:locale" content="id_ID">
    <meta property="og:site_name" content="{{ $institutionName }}">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', ($isPortalPage ? 'Portal PKRS' : $siteTitle) . ' — ' . $institutionName)">
    <meta property="og:description" content="@yield('meta_description', $defaultMetaDescription)">
    <meta property="og:image" content="@yield('og_image', $defaultOgImage)">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    <meta property="og:image:alt" content="@yield('og_image_alt', 'Portal PKRS — UPT RSUD Sinjai')">
    <meta property="og:url" content="@yield('canonical', url()->current())">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('title', ($isPortalPage ? 'Portal PKRS' : $siteTitle) . ' — ' . $institutionName)">
    <meta name="twitter:description" content="@yield('meta_description', $defaultMetaDescription)">
    <meta name="twitter:image" content="@yield('og_image', $defaultOgImage)">
    <meta name="twitter:image:alt" content="@yield('og_image_alt', 'Portal PKRS — UPT RSUD Sinjai')">
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>[x-cloak] { display: none !important; }</style>
</head>
<body class="min-h-screen min-h-dvh flex flex-col bg-slate-50 text-slate-900 font-sans antialiased overflow-x-hidden">
    <a href="#main-content"
       class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:px-4 focus:py-2 focus:rounded-xl focus:bg-primary focus:text-white focus:text-sm focus:font-semibold focus:outline-none focus:ring-2 focus:ring-white">
        Lewati ke konten utama
    </a>

    <header class="bg-white border-b border-slate-200 sticky top-0 z-30 pt-[env(safe-area-inset-top)] no-print"
            x-data="{ menuOpen: false }"
            @click.outside="menuOpen = false"
            @keydown.escape.window="menuOpen = false">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <a href="{{ $isPortalPage ? route('portal.index') : route('ikanlele.home') }}" class="flex items-center gap-3 min-w-0">
                @if ($logoPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($logoPath))
                    <img src="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($logoPath) }}"
                         width="40"
                         height="40"
                         alt="Logo {{ $institutionName }}"
                         class="h-9 w-9 sm:h-10 sm:w-10 object-contain rounded-lg shrink-0">
                @else
                    <img src="{{ asset('images/logo.png') }}"
                         width="40"
                         height="40"
                         alt="Logo {{ $institutionName }}"
                         class="h-9 w-9 sm:h-10 sm:w-10 object-contain shrink-0">
                @endif
                <div class="min-w-0">
                    <span class="block text-sm sm:text-base font-semibold text-primary-dark truncate">
                        {{ $isPortalPage ? 'Portal PKRS' : $siteTitle }}
                    </span>
                    <span class="block text-xs font-medium text-slate-500 truncate">
                        {{ $institutionName }}
                    </span>
                </div>
            </a>

            <button type="button"
                    @click="menuOpen = !menuOpen"
                    aria-controls="mobile-navigation"
                    :aria-expanded="menuOpen.toString()"
                    :aria-label="menuOpen ? 'Tutup menu navigasi' : 'Buka menu navigasi'"
                    class="sm:hidden h-10 w-10 inline-flex items-center justify-center rounded-xl border border-slate-200 text-slate-700 hover:bg-slate-100 focus:outline-none focus:ring-2 focus:ring-primary shrink-0 cursor-pointer">
                <svg x-show="!menuOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>
                <svg x-show="menuOpen" x-cloak class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <nav class="hidden sm:flex items-center gap-2" aria-label="Navigasi utama">
                @if ($isPortalPage)
                    <a href="{{ route('portal.index') }}"
                       class="min-h-10 px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-colors flex items-center bg-primary text-white">
                        Beranda
                    </a>
                @else
                    <a href="{{ route('portal.index') }}"
                       class="min-h-10 px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-colors flex items-center text-slate-700 hover:bg-slate-100">
                        Portal PKRS
                    </a>
                    <a href="{{ route('ikanlele.home') }}"
                       class="min-h-10 px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-colors flex items-center {{ request()->routeIs('ikanlele.home', 'ikanlele.category') ? 'bg-primary text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                        Beranda
                    </a>
                    <a href="{{ route('ikanlele.catalog') }}"
                       class="min-h-10 px-4 py-2 rounded-xl text-sm font-medium whitespace-nowrap transition-colors flex items-center {{ request()->routeIs('ikanlele.catalog', 'ikanlele.show') ? 'bg-primary text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                        Materi
                    </a>
                @endif
            </nav>
        </div>

        <nav id="mobile-navigation"
             x-show="menuOpen"
             x-cloak
             aria-label="Navigasi utama"
             class="sm:hidden border-t border-slate-200 bg-white px-4 py-3 space-y-2">
            @if ($isPortalPage)
                <a href="{{ route('portal.index') }}"
                   class="min-h-11 px-4 py-2 rounded-xl text-sm font-medium flex items-center bg-primary text-white">
                    Beranda
                </a>
            @else
                <a href="{{ route('portal.index') }}"
                   class="min-h-11 px-4 py-2 rounded-xl text-sm font-medium flex items-center text-slate-700 hover:bg-slate-100">
                    Portal PKRS
                </a>
                <a href="{{ route('ikanlele.home') }}"
                   class="min-h-11 px-4 py-2 rounded-xl text-sm font-medium flex items-center {{ request()->routeIs('ikanlele.home', 'ikanlele.category') ? 'bg-primary text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                    Beranda
                </a>
                <a href="{{ route('ikanlele.catalog') }}"
                   class="min-h-11 px-4 py-2 rounded-xl text-sm font-medium flex items-center {{ request()->routeIs('ikanlele.catalog', 'ikanlele.show') ? 'bg-primary text-white' : 'text-slate-700 hover:bg-slate-100' }}">
                    Materi
                </a>
            @endif
        </nav>
    </header>

    <main id="main-content" tabindex="-1" class="flex-1 w-full max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8 focus:outline-none">
        @yield('content')
    </main>

    <footer class="bg-primary-dark text-slate-200 mt-8 sm:mt-12 pb-[calc(4.5rem+env(safe-area-inset-bottom))] xl:pb-[env(safe-area-inset-bottom)] no-print">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
            <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4 sm:gap-6">
                <div class="space-y-1">
                    <p class="text-sm font-semibold text-white">Portal PKRS</p>
                    <p class="text-xs text-slate-300">{{ $unitName }} &bull; {{ $institutionName }}</p>
                    @if (!empty($siteSettings['institution_address']))
                        <p class="text-xs text-slate-400">{{ $siteSettings['institution_address'] }}</p>
                    @endif
                </div>

                @if (!empty($siteSettings['youtube_url']) || !empty($siteSettings['instagram_url']) || !empty($siteSettings['facebook_url']) || !empty($siteSettings['tiktok_url']))
                    <div class="flex flex-wrap items-center gap-2 text-xs font-medium w-full md:w-auto">
                        @if (!empty($siteSettings['youtube_url']))
                            <a href="{{ $siteSettings['youtube_url'] }}" target="_blank" rel="noopener noreferrer"
                               aria-label="YouTube {{ $institutionName }} (tab baru)"
                               class="min-h-10 inline-flex items-center px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition-colors">
                                YouTube
                            </a>
                        @endif
                        @if (!empty($siteSettings['instagram_url']))
                            <a href="{{ $siteSettings['instagram_url'] }}" target="_blank" rel="noopener noreferrer"
                               aria-label="Instagram {{ $institutionName }} (tab baru)"
                               class="min-h-10 inline-flex items-center px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition-colors">
                                Instagram
                            </a>
                        @endif
                        @if (!empty($siteSettings['facebook_url']))
                            <a href="{{ $siteSettings['facebook_url'] }}" target="_blank" rel="noopener noreferrer"
                               aria-label="Facebook {{ $institutionName }} (tab baru)"
                               class="min-h-10 inline-flex items-center px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition-colors">
                                Facebook
                            </a>
                        @endif
                        @if (!empty($siteSettings['tiktok_url']))
                            <a href="{{ $siteSettings['tiktok_url'] }}" target="_blank" rel="noopener noreferrer"
                               aria-label="TikTok {{ $institutionName }} (tab baru)"
                               class="min-h-10 inline-flex items-center px-3 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white transition-colors">
                                TikTok
                            </a>
                        @endif
                    </div>
                @endif
            </div>

            <div class="mt-6 pt-4 border-t border-white/10 flex flex-wrap items-center justify-between gap-3 text-xs text-slate-300">
                <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                    <span>Kunjungan hari ini: <strong class="text-white font-semibold tabular-nums">{{ number_format($footerTodayVisits, 0, ',', '.') }}</strong></span>
                    <span class="text-white/30" aria-hidden="true">&bull;</span>
                    <span>Total kunjungan: <strong class="text-white font-semibold tabular-nums">{{ number_format($footerTotalVisits, 0, ',', '.') }}</strong></span>
                </div>

                @auth
                    <a href="{{ route('admin.dashboard') }}"
                       class="min-h-11 sm:min-h-10 inline-flex items-center px-3 py-2 rounded-lg text-xs font-semibold bg-accent text-primary-dark hover:bg-accent-dark hover:text-white transition-colors">
                        Panel Admin
                    </a>
                @else
                    <a href="{{ route('login') }}"
                       class="min-h-11 sm:min-h-10 inline-flex items-center px-3 py-2 rounded-lg text-xs font-medium border border-white/20 text-slate-200 hover:bg-white/10 hover:text-white transition-colors">
                        Login Petugas
                    </a>
                @endauth
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/gh/kalamangna/a11y-sinjaikab@34e27e2fa7a8aee93c9bafe207ffcd534f8af24b/dist/widget.min.js"
            integrity="sha384-ACCkx6TTzTRNJDCzs5r2RUeaZQAthQjpbKYV54sparUqHHG7qaMpE4GUnu1UOFSf"
            crossorigin="anonymous"
            data-position="bottom-left"
            data-color="#065f46"
            data-lang="id"
            defer></script>
</body>
</html>
