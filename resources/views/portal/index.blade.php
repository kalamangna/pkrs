@extends('layouts.app')

@section('title', 'Portal PKRS — UPT RSUD Sinjai')
@section('meta_description', 'Portal inovasi layanan dan edukasi kesehatan digital UPT RSUD Sinjai untuk pasien dan keluarga.')

@section('content')
    <div class="space-y-8">
        <section class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-8 lg:p-10 flex flex-col md:flex-row items-start md:items-center justify-between gap-6 md:gap-8">
            <div class="space-y-4 flex-1 min-w-0">
                <p class="text-sm font-medium text-primary">
                    Promosi Kesehatan Rumah Sakit
                </p>
                <h1 class="text-2xl sm:text-3xl lg:text-4xl font-semibold text-slate-900 tracking-tight">
                    Portal PKRS UPT RSUD Sinjai
                </h1>
                <p class="text-sm sm:text-base text-slate-600 max-w-2xl leading-relaxed">
                    Akses layanan inovasi dan edukasi kesehatan digital untuk pasien serta keluarga
                </p>
            </div>

            <div class="order-first md:order-last self-center md:self-auto w-44 sm:w-52 md:w-64 lg:w-72 shrink-0">
                <img src="{{ asset('images/portal-hero.svg') }}"
                     width="360"
                     height="270"
                     alt="Ilustrasi Layanan Edukasi Kesehatan Digital Portal PKRS UPT RSUD Sinjai"
                     class="w-full h-auto object-contain">
            </div>
        </section>

        <section class="space-y-4">
            <h2 class="text-lg sm:text-xl font-semibold text-slate-900">
                Inovasi Layanan
            </h2>

            @if ($innovations->isEmpty())
                <x-empty-state message="Belum ada inovasi layanan yang dipublikasikan" />
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @foreach ($innovations as $innovation)
                        <article class="bg-white border border-slate-200 hover:border-primary/40 active:border-primary/60 transition-colors rounded-2xl p-5 sm:p-6 flex flex-col justify-between gap-6 min-w-0">
                            <div class="space-y-4">
                                <div class="space-y-1">
                                    <h3 class="text-lg sm:text-xl font-semibold text-primary-dark leading-snug break-words">
                                        {{ $innovation->title }}
                                    </h3>
                                    @if ($innovation->subtitle)
                                        <p class="text-sm font-medium text-primary">
                                            {{ $innovation->subtitle }}
                                        </p>
                                    @endif
                                </div>

                                @if ($innovation->description)
                                    <p class="text-sm text-slate-600 leading-relaxed">
                                        {{ $innovation->description }}
                                    </p>
                                @elseif ($innovation->slug === 'ikan-lele')
                                    <p class="text-sm text-slate-600 leading-relaxed">
                                        Leaflet dan video edukasi berbasis scan QR Code
                                    </p>
                                @endif
                            </div>

                            <div class="space-y-3 pt-4 border-t border-slate-100">
                                @if ($innovation->slug === 'ikan-lele')
                                    <p class="text-xs font-medium text-primary tabular-nums">
                                        {{ $categoriesCount }} kategori &bull; {{ $materialsCount }} materi
                                    </p>
                                @endif

                                <div>
                                    @if ($innovation->is_external)
                                        <x-button variant="primary" :href="$innovation->resolved_url" target="_blank" rel="noopener noreferrer"
                                                  :aria-label="'Buka inovasi ' . $innovation->title . ' (tab baru)'"
                                                  class="w-full sm:w-auto">
                                            Buka Inovasi
                                        </x-button>
                                    @else
                                        <x-button variant="primary" :href="$innovation->resolved_url"
                                                  :aria-label="'Buka inovasi ' . $innovation->title"
                                                  class="w-full sm:w-auto">
                                            Buka Inovasi
                                        </x-button>
                                    @endif
                                </div>
                            </div>
                        </article>
                    @endforeach
                </div>
            @endif
        </section>
    </div>
@endsection
