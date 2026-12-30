@extends('layouts.app')

@section('title', 'Katalog Materi — IKAN LELE UPT RSUD Sinjai')
@section('meta_description', 'Cari dan filter leaflet serta video edukasi kesehatan berdasarkan kategori di UPT RSUD Sinjai.')

@section('content')
    <div class="space-y-6">
        <div class="space-y-1">
            <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900">Katalog Materi Edukasi</h1>
            <p class="text-sm text-slate-600">Cari atau filter leaflet dan video kesehatan</p>
        </div>

        <form action="{{ route('ikanlele.catalog') }}" method="GET"
              class="bg-white border border-slate-200 rounded-2xl p-4 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3">
            <div class="min-w-0">
                <label for="catalog-q" class="sr-only">Kata kunci</label>
                <input id="catalog-q" type="search" name="q" value="{{ $search }}" enterkeyhint="search"
                       placeholder="Contoh: katarak, cuci tangan, gizi bayi"
                       class="w-full min-h-11 px-4 py-2 rounded-xl border border-slate-300 text-sm placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary">
            </div>

            <div class="min-w-0">
                <label for="catalog-category" class="sr-only">Kategori</label>
                <x-select id="catalog-category" name="category">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->slug }}" @selected($categorySlug === $cat->slug)>
                            {{ $cat->name }}
                        </option>
                    @endforeach
                </x-select>
            </div>

            <div class="min-w-0">
                <label for="catalog-type" class="sr-only">Tipe materi</label>
                <x-select id="catalog-type" name="type">
                    <option value="">Semua Tipe</option>
                    <option value="leaflet" @selected($type === 'leaflet')>Leaflet</option>
                    <option value="video" @selected($type === 'video')>Video</option>
                </x-select>
            </div>

            <div class="flex flex-wrap items-center gap-2 min-w-0">
                <x-button variant="primary" type="submit" class="flex-1">Filter</x-button>
                @if ($search !== '' || $categorySlug !== '' || $type !== '')
                    <x-button variant="secondary" :href="route('ikanlele.catalog')" class="flex-1 sm:flex-none">Reset</x-button>
                @endif
            </div>
        </form>

        @if ($materials->isEmpty())
            @if ($search !== '' || $categorySlug !== '' || $type !== '')
                <x-empty-state message="Tidak ada materi yang sesuai pencarian atau filter"
                               actionLabel="Reset Filter"
                               :actionHref="route('ikanlele.catalog')" />
            @else
                <x-empty-state message="Belum ada materi edukasi yang tersedia" />
            @endif
        @else
            @if ($search !== '' || $categorySlug !== '' || $type !== '')
                <p role="status" aria-live="polite" class="text-xs font-medium text-slate-600 tabular-nums">
                    {{ number_format($materials->total(), 0, ',', '.') }} materi ditemukan
                </p>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                @foreach ($materials as $material)
                    <x-material-card :material="$material" />
                @endforeach
            </div>

            <div class="pt-2">
                {{ $materials->links() }}
            </div>
        @endif
    </div>
@endsection
