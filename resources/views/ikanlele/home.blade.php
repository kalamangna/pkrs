@extends('layouts.app')

@section('title', 'IKAN LELE — Portal Edukasi PKRS UPT RSUD Sinjai')
@section('meta_description', 'Akses leaflet dan video edukasi kesehatan resmi Unit PKRS UPT RSUD Sinjai melalui inovasi IKAN LELE.')
@section('og_image', asset('images/logo-ikanlele.png'))

@section('content')
    <div class="space-y-10">
        <!-- Hero & Pencarian Cepat -->
        <section class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-8 flex flex-col md:flex-row items-center justify-between gap-6 md:gap-8">
            <div class="space-y-5 flex-1 w-full">
                <div class="space-y-2 max-w-2xl">
                    <p class="text-xs font-bold uppercase tracking-wider text-primary">
                        Inovasi PKRS UPT RSUD Sinjai
                    </p>
                    <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                        IKAN LELE
                    </h1>
                    <p class="text-sm sm:text-base font-semibold text-primary">
                        Informasi Kesehatan Melalui Leaflet Elektronik
                    </p>
                    <p class="text-sm text-slate-600 leading-relaxed">
                        Leaflet dan video edukasi kesehatan resmi UPT RSUD Sinjai.
                    </p>
                </div>

                <form action="{{ route('ikanlele.catalog') }}" method="GET" class="flex flex-col sm:flex-row gap-3 max-w-2xl">
                    <label for="home-search" class="sr-only">Cari materi edukasi</label>
                    <input id="home-search" type="text" name="q"
                           placeholder="Katarak, cuci tangan, gizi bayi"
                           class="flex-1 min-h-11 px-4 py-2.5 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-primary">
                    <x-button variant="primary" type="submit" class="w-full sm:w-auto">
                        Cari Materi
                    </x-button>
                </form>
            </div>

            <div class="w-36 sm:w-44 md:w-48 lg:w-56 shrink-0">
                <img src="{{ asset('images/logo-ikanlele.png') }}"
                     alt="Ilustrasi Edukasi IKAN LELE UPT RSUD Sinjai"
                     class="w-full h-auto object-contain">
            </div>
        </section>

        <!-- Daftar 26 Kategori Edukasi -->
        <section class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-lg sm:text-xl font-bold text-slate-900">
                    Kategori Edukasi Kesehatan
                </h2>
                <a href="{{ route('ikanlele.catalog') }}" class="min-h-10 inline-flex items-center text-sm font-semibold text-primary hover:underline whitespace-nowrap">
                    Lihat Semua Materi
                </a>
            </div>

            @if ($categories->isEmpty())
                <x-empty-state message="Belum ada kategori edukasi yang aktif." />
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach ($categories as $category)
                        <a href="{{ route('ikanlele.category', $category->slug) }}"
                           class="bg-white border border-slate-200 rounded-2xl p-5 hover:border-primary/50 transition-colors flex flex-col justify-between gap-3">
                            <div class="space-y-1.5">
                                <h3 class="text-base font-bold text-slate-900 leading-snug">
                                    {{ $category->name }}
                                </h3>
                                @if ($category->description)
                                    <p class="text-xs text-slate-600 line-clamp-2">
                                        {{ $category->description }}
                                    </p>
                                @endif
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs font-semibold">
                                <span class="text-primary">{{ $category->materials_count }} materi tersedia</span>
                                <span class="text-slate-400">&rarr;</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Materi Populer -->
        @if ($featuredMaterials->isNotEmpty())
            <section class="space-y-4">
                <h2 class="text-lg sm:text-xl font-bold text-slate-900">
                    Materi Paling Sering Dibaca
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
                    @foreach ($featuredMaterials as $material)
                        <x-material-card :material="$material" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
