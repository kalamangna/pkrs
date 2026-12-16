@extends('layouts.admin')

@section('title', 'Pratinjau QR Code — Panel Admin')
@section('heading', 'Pratinjau QR Code')

@section('content')
    <div class="max-w-lg mx-auto bg-white border border-slate-200 rounded-2xl p-6 sm:p-8 text-center space-y-5">
        <div class="space-y-1">
            <p class="text-xs font-bold uppercase tracking-wider text-primary">IKAN LELE PKRS UPT RSUD Sinjai</p>
            <h2 class="text-xl font-extrabold text-slate-900">{{ $title }}</h2>
            <p class="text-xs text-slate-500 break-all">{{ $targetUrl }}</p>
        </div>

        <div class="inline-block p-4 bg-white border border-slate-200 rounded-2xl">
            <div class="w-56 h-56 mx-auto [&>svg]:w-full [&>svg]:h-full">
                {!! $svgInline !!}
            </div>
        </div>

        <p class="text-xs text-slate-600">
            Pindai QR Code ini untuk membuka materi edukasi kesehatan langsung dari ponsel.
        </p>

        <div class="grid grid-cols-1 sm:flex sm:flex-wrap items-center justify-center gap-2.5 pt-2">
            <x-button variant="secondary" :href="$downloadPngUrl" class="w-full sm:w-auto">Unduh QR PNG</x-button>
            <x-button variant="primary" :href="$downloadSvgUrl" class="w-full sm:w-auto">Unduh QR SVG</x-button>
            <x-button variant="ghost" :href="route('admin.categories.index')" class="w-full sm:w-auto">Kembali ke Kategori</x-button>
        </div>
    </div>
@endsection
