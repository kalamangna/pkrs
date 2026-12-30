@extends('layouts.app')

@section('title', $category->name . ' — IKAN LELE UPT RSUD Sinjai')
@section('meta_description', \Illuminate\Support\Str::limit(\Illuminate\Support\Str::squish(strip_tags((string) $category->description)) ?: 'Leaflet dan video edukasi kesehatan kategori ' . $category->name . ' dari UPT RSUD Sinjai.', 155))

@section('content')
    <div class="space-y-6">
        <div class="space-y-3">
            <a href="{{ route('ikanlele.home') }}" class="min-h-11 sm:min-h-10 inline-flex items-center text-sm font-semibold text-primary hover:underline">
                &larr; Kembali ke Kategori
            </a>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 space-y-2">
                <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 break-words">{{ $category->name }}</h1>
                @if ($category->description)
                    <p class="text-sm text-slate-600">{{ $category->description }}</p>
                @endif
            </div>
        </div>

        <form action="{{ route('ikanlele.category', $category->slug) }}" method="GET"
              class="bg-white border border-slate-200 rounded-2xl p-4 flex flex-col md:flex-row gap-3">
            <label for="category-q" class="sr-only">Kata kunci</label>
            <input id="category-q" type="search" name="q" value="{{ $search }}" enterkeyhint="search"
                   placeholder="Contoh: katarak, cuci tangan, gizi bayi"
                   class="flex-1 min-w-0 min-h-11 px-4 py-2 rounded-xl border border-slate-300 text-sm placeholder-slate-500 focus:outline-none focus:ring-2 focus:ring-primary">

            <label for="category-type" class="sr-only">Tipe materi</label>
            <x-select id="category-type" name="type" wrapper-class="w-full md:w-44 shrink-0">
                <option value="">Semua Tipe</option>
                <option value="leaflet" @selected($type === 'leaflet')>Leaflet</option>
                <option value="video" @selected($type === 'video')>Video</option>
            </x-select>

            <div class="flex flex-wrap items-center gap-2 shrink-0">
                <x-button variant="primary" type="submit" class="flex-1 md:flex-none">Filter</x-button>
                @if ($search !== '' || $type !== '')
                    <x-button variant="secondary" :href="route('ikanlele.category', $category->slug)" class="flex-1 md:flex-none">Reset</x-button>
                @endif
            </div>
        </form>

        @if ($materials->isEmpty())
            @if ($search !== '' || $type !== '')
                <x-empty-state message="Tidak ada materi yang sesuai pencarian atau filter"
                               actionLabel="Reset Filter"
                               :actionHref="route('ikanlele.category', $category->slug)" />
            @else
                <x-empty-state message="Belum ada materi pada kategori ini"
                               actionLabel="Lihat Semua Materi"
                               :actionHref="route('ikanlele.catalog')" />
            @endif
        @else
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
