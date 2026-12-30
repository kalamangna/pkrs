@extends('layouts.app')

@section('title', 'IKAN LELE — PKRS UPT RSUD Sinjai')
@section('meta_description', 'Leaflet dan video edukasi pasien pada layanan Informasi Kesehatan Melalui Leaflet Elektronik (IKAN LELE) UPT RSUD Sinjai.')

@section('content')
    <div class="space-y-8 sm:space-y-10">
        <!-- Hero & Pencarian Cepat -->
        <section class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-8 lg:p-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-5 md:gap-8">
            <div class="space-y-4 flex-1 w-full min-w-0">
                <div class="space-y-2 max-w-2xl">
                    <p class="text-sm font-medium text-primary">
                        Inovasi PKRS UPT RSUD Sinjai
                    </p>
                    <h1 class="text-2xl sm:text-3xl lg:text-4xl font-semibold text-slate-900 tracking-tight">
                        IKAN LELE
                    </h1>
                    <p class="text-sm sm:text-base font-medium text-primary">
                        Informasi Kesehatan Melalui Leaflet Elektronik
                    </p>
                </div>

                <form action="{{ route('ikanlele.catalog') }}" method="GET" class="flex flex-col sm:flex-row gap-3 max-w-2xl">
                    <label for="home-search" class="sr-only">Cari materi edukasi</label>
                    <input id="home-search" type="search" name="q" enterkeyhint="search"
                           placeholder="Contoh: katarak, cuci tangan, gizi bayi"
                           class="flex-1 min-h-11 px-4 py-2 rounded-xl border border-slate-300 text-sm text-slate-900 placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary">
                    <x-button variant="primary" type="submit" class="w-full sm:w-auto">
                        Cari Materi
                    </x-button>
                </form>
            </div>

            <div class="order-first md:order-last self-center md:self-auto w-44 sm:w-52 md:w-64 lg:w-72 shrink-0">
                <img src="{{ asset('images/ikanlele-hero.svg') }}"
                     width="360"
                     height="270"
                     alt="Ilustrasi Edukasi IKAN LELE UPT RSUD Sinjai"
                     class="w-full h-auto object-contain">
            </div>
        </section>

        <!-- Daftar 26 Kategori Edukasi -->
        <section class="space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <h2 class="text-lg sm:text-xl font-semibold text-slate-900">
                    Kategori Edukasi Kesehatan
                </h2>
                <a href="{{ route('ikanlele.catalog') }}" class="min-h-11 sm:min-h-10 inline-flex items-center text-sm font-medium text-primary hover:underline whitespace-nowrap">
                    Lihat Semua Materi
                </a>
            </div>

            @if ($categories->isEmpty())
                <x-empty-state message="Belum ada kategori edukasi yang aktif" />
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-3 sm:gap-4">
                    @foreach ($categories as $category)
                        <a href="{{ route('ikanlele.category', $category->slug) }}"
                           class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 hover:border-primary/50 active:border-primary/60 transition-colors flex flex-col justify-between gap-3 min-w-0">
                            <div class="space-y-1.5">
                                <h3 class="text-base font-semibold text-slate-900 leading-snug break-words">
                                    {{ $category->name }}
                                </h3>
                                @if ($category->description)
                                    <p class="text-xs text-slate-600 line-clamp-2">
                                        {{ $category->description }}
                                    </p>
                                @endif
                            </div>
                            <div class="flex items-center justify-between pt-2 border-t border-slate-100 text-xs font-medium">
                                <span class="{{ $category->materials_count > 0 ? 'text-primary' : 'text-slate-500' }} tabular-nums">
                                    {{ $category->materials_count > 0 ? $category->materials_count . ' materi' : 'Belum ada materi' }}
                                </span>
                                <span class="text-slate-400" aria-hidden="true">&rarr;</span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </section>

        <!-- Materi Populer -->
        @if ($featuredMaterials->isNotEmpty())
            <section class="space-y-4">
                <h2 class="text-lg sm:text-xl font-semibold text-slate-900">
                    Materi Paling Banyak Dibaca
                </h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                    @foreach ($featuredMaterials as $material)
                        <x-material-card :material="$material" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
