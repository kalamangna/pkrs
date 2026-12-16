@extends('layouts.app')

@section('title', 'Portal PKRS — UPT RSUD Sinjai')
@section('meta_description', 'Portal inovasi layanan dan edukasi kesehatan UPT RSUD Sinjai.')

@section('content')
    <div class="space-y-8">
        <section class="bg-white border border-slate-200 rounded-2xl p-6 sm:p-10 space-y-4">
            <p class="text-xs font-bold uppercase tracking-wider text-primary">
                Promosi Kesehatan Rumah Sakit
            </p>
            <h1 class="text-2xl sm:text-4xl font-extrabold text-slate-900 tracking-tight">
                Portal PKRS UPT RSUD Sinjai
            </h1>
            <p class="text-sm sm:text-base text-slate-600 max-w-2xl leading-relaxed">
                Inovasi layanan dan edukasi kesehatan digital UPT RSUD Sinjai.
            </p>
        </section>

        <section class="space-y-4">
            <h2 class="text-lg sm:text-xl font-bold text-slate-900">
                Inovasi Layanan
            </h2>

            @if ($innovations->isEmpty())
                <x-empty-state message="Belum ada inovasi layanan yang dipublikasikan." />
            @else
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    @foreach ($innovations as $innovation)
                        <article class="bg-white border border-slate-200 hover:border-primary/40 transition-colors rounded-2xl p-6 flex flex-col justify-between gap-5">
                            <div class="space-y-3.5">
                                <div class="flex items-start gap-4">
                                    @if ($innovation->logo_url)
                                        <img src="{{ $innovation->logo_url }}"
                                             alt="Logo {{ $innovation->title }}"
                                             class="w-14 h-14 object-contain shrink-0">
                                    @endif
                                    <div class="space-y-1 flex-1 min-w-0">
                                        <h3 class="text-lg sm:text-xl font-extrabold text-primary-dark leading-snug">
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
                                        Leaflet dan video edukasi berbasis scan QR Code.
                                    </p>
                                @endif
                            </div>

                            <div class="space-y-3 pt-2 border-t border-slate-100">
                                @if ($innovation->slug === 'ikan-lele')
                                    <p class="text-xs font-semibold text-primary">
                                        {{ $categoriesCount }} kategori &bull; {{ $materialsCount }} materi
                                    </p>
                                @endif

                                <div>
                                    @if ($innovation->is_external)
                                        <x-button variant="primary" :href="$innovation->resolved_url" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto">
                                            Buka Inovasi
                                        </x-button>
                                    @else
                                        <x-button variant="primary" :href="$innovation->resolved_url" class="w-full sm:w-auto">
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
