@extends('layouts.app')

@section('title', 'Portal PKRS — UPT RSUD Sinjai')
@section('meta_description', 'Portal inovasi layanan publik dan edukasi kesehatan digital resmi Unit PKRS UPT RSUD Sinjai.')
@section('og_image', asset('images/logo-sinjai.png'))

@section('content')
    <div class="space-y-8">
        <section class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 space-y-4">
            <p class="text-xs font-bold uppercase tracking-wider text-primary">
                Unit Promosi Kesehatan Rumah Sakit
            </p>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                Portal Inovasi PKRS UPT RSUD Sinjai
            </h1>
            <p class="text-sm sm:text-base text-slate-600 max-w-2xl leading-relaxed">
                Edukasi kesehatan digital resmi UPT RSUD Sinjai.
            </p>
        </section>

        <section class="space-y-4">
            <h2 class="text-lg sm:text-xl font-bold text-slate-900">
                Inovasi Layanan Aktif
            </h2>

            @if ($innovations->isEmpty())
                <x-empty-state message="Belum ada inovasi layanan yang dipublikasikan." />
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($innovations as $innovation)
                        <article class="bg-white border-2 border-primary/20 rounded-2xl p-6 flex flex-col justify-between gap-6">
                            <div class="space-y-4">
                                <div class="flex flex-col sm:flex-row items-start gap-4">
                                    @if ($innovation->logo_url)
                                        <img src="{{ $innovation->logo_url }}"
                                             alt="Logo {{ $innovation->title }}"
                                             class="w-16 h-16 object-contain shrink-0">
                                    @endif
                                    <div class="space-y-2 flex-1 w-full">
                                        @if ($innovation->slug === 'ikan-lele')
                                            <span class="inline-block text-xs font-semibold text-slate-500">
                                                {{ $categoriesCount }} kategori tersedia
                                            </span>
                                        @endif
                                        <h3 class="text-xl font-extrabold text-primary-dark">
                                            {{ $innovation->title }}
                                        </h3>
                                        @if ($innovation->subtitle)
                                            <p class="text-sm font-semibold text-primary">
                                                {{ $innovation->subtitle }}
                                            </p>
                                        @endif
                                    </div>
                                </div>

                                @if ($innovation->description)
                                    <p class="text-sm text-slate-600 leading-relaxed">
                                        {{ $innovation->description }}
                                    </p>
                                @elseif ($innovation->slug === 'ikan-lele')
                                    <p class="text-sm text-slate-600 leading-relaxed">
                                        Leaflet dan video edukasi berbasis scan QR Code dengan {{ $materialsCount }} materi aktif.
                                    </p>
                                @endif
                            </div>

                            <div>
                                @if ($innovation->is_external)
                                    <x-button variant="primary" :href="$innovation->resolved_url" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto">
                                        Buka {{ $innovation->title }}
                                    </x-button>
                                @else
                                    <x-button variant="primary" :href="$innovation->resolved_url" class="w-full sm:w-auto">
                                        Buka {{ $innovation->title }}
                                    </x-button>
                                @endif
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
