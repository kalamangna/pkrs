@extends('layouts.admin')

@section('title', 'Pratinjau QR Code — Panel Admin')
@section('heading', 'Pratinjau QR Code')

@section('content')
    <div class="max-w-lg mx-auto bg-white border border-slate-200 rounded-2xl p-5 sm:p-8 text-center space-y-5"
         x-data="{
             copied: false,
             copyUrl(url) {
                 navigator.clipboard?.writeText(url).then(() => {
                     this.copied = true;
                     setTimeout(() => this.copied = false, 2000);
                 });
             }
         }">
        @if ($category && ! $category->is_active)
            <div class="text-left">
                <x-alert variant="warning" message="Kategori ini sedang nonaktif. Saat dipindai, QR Code membuka halaman tidak ditemukan (404) sampai kategori diaktifkan kembali." />
            </div>
        @endif

        <div class="space-y-1">
            <p class="text-sm font-medium text-primary">IKAN LELE PKRS UPT RSUD Sinjai</p>
            <h2 class="text-xl font-semibold text-slate-900">{{ $title }}</h2>
            <p class="text-xs text-slate-600 break-all">Tautan QR: {{ $targetUrl }}</p>
            <p class="text-xs text-slate-500 break-all">Membuka: {{ $destinationUrl }}</p>
        </div>

        <div class="inline-block p-4 bg-white border border-slate-200 rounded-2xl">
            <div class="w-48 h-48 sm:w-56 sm:h-56 max-w-full mx-auto [&>svg]:w-full [&>svg]:h-full">
                {!! $svgInline !!}
            </div>
        </div>

        <p class="text-xs text-slate-600">
            Pindai QR Code ini untuk membuka materi edukasi kesehatan langsung dari ponsel.
        </p>

        <div class="grid grid-cols-1 sm:flex sm:flex-wrap items-center justify-center gap-3 pt-2">
            <x-button variant="secondary" type="button" @click="copyUrl({{ \Illuminate\Support\Js::from($targetUrl) }})" class="w-full sm:w-auto">
                <span x-show="!copied">Salin Tautan QR</span>
                <span x-show="copied" x-cloak>Tautan Tersalin</span>
            </x-button>
            <x-button variant="secondary" :href="$downloadPngUrl" class="w-full sm:w-auto">Unduh QR PNG</x-button>
            <x-button variant="primary" :href="$downloadSvgUrl" class="w-full sm:w-auto">Unduh QR SVG</x-button>
            <x-button variant="ghost" :href="route('admin.categories.index')" class="w-full sm:w-auto">Kembali ke Kategori</x-button>
        </div>
    </div>
@endsection
