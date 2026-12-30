@extends('layouts.app')

@section('title', $material->title . ' — IKAN LELE UPT RSUD Sinjai')
@section('meta_description', \Illuminate\Support\Str::limit(\Illuminate\Support\Str::squish(strip_tags((string) $material->description)) ?: ($material->type === 'video' ? 'Video' : 'Leaflet') . ' edukasi kesehatan ' . $material->title . ' untuk pasien dan keluarga dari UPT RSUD Sinjai.', 155))
@section('og_type', 'article')

@section('content')
    @php
        $itemsPayload = $material->items->map(function ($item, $idx) {
            return [
                'index' => $idx,
                'label' => $item->label ?: 'Halaman ' . ($idx + 1),
                'is_image' => $item->isImage(),
                'is_drive_folder' => $item->isDriveFolder(),
                'is_youtube' => $item->isYoutube(),
                'is_portrait' => $item->isPortrait(),
                'embed_url' => $item->embed_url,
                'open_url' => $item->open_url,
            ];
        })->values();
    @endphp

    <div class="space-y-6" x-data="{
        activeIndex: 0,
        items: {{ \Illuminate\Support\Js::from($itemsPayload) }},
        get current() {
            return this.items[this.activeIndex] || null;
        },
        prev() {
            if (this.activeIndex > 0) this.activeIndex--;
        },
        next() {
            if (this.activeIndex < this.items.length - 1) this.activeIndex++;
        }
    }">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ $backUrl }}"
               class="min-h-11 sm:min-h-10 inline-flex items-center text-sm font-semibold text-primary hover:underline">
                &larr; {{ $backLabel }}
            </a>
        </div>

        <!-- Informasi Materi -->
        <section class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 space-y-3">
            <div class="flex flex-wrap items-center justify-between gap-2">
                <div class="flex flex-wrap items-center gap-2">
                    <x-badge :variant="$material->type === 'video' ? 'info' : 'success'">
                        {{ $material->type === 'video' ? 'Video' : 'Leaflet' }}
                    </x-badge>
                    <span class="text-xs font-semibold text-primary">{{ $material->category->name }}</span>
                </div>
                <span class="inline-flex items-center gap-2 text-xs font-medium text-slate-500">
                    <svg class="w-4 h-4 text-slate-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    <span class="tabular-nums">{{ number_format($material->clicks_count ?? 0, 0, ',', '.') }} {{ $material->type === 'video' ? 'kali ditonton' : 'kali dibaca' }}</span>
                </span>
            </div>

            <h1 class="text-2xl sm:text-3xl font-semibold text-slate-900 break-words">{{ $material->title }}</h1>

            @if ($material->description)
                <p class="text-sm text-slate-600 leading-relaxed">{{ $material->description }}</p>
            @endif
        </section>

        <!-- Pembaca Materi -->
        @if ($itemsPayload->isEmpty())
            <x-empty-state message="Materi ini belum memiliki lampiran"
                           actionLabel="Lihat Semua Materi"
                           :actionHref="route('ikanlele.catalog')" />
        @else
            <section class="bg-white border border-slate-200 rounded-2xl overflow-hidden">
                <!-- Toolbar Pembaca -->
                <div class="px-4 sm:px-6 py-3 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center justify-between gap-3 bg-slate-50">
                    <div aria-live="polite" class="text-sm font-semibold text-slate-800 min-w-0 break-words">
                        <span x-text="current ? current.label : ''"></span>
                        <template x-if="items.length > 1">
                            <span class="text-slate-500 font-medium tabular-nums">
                                &middot; Bagian <span x-text="activeIndex + 1"></span> dari <span x-text="items.length"></span>
                            </span>
                        </template>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 w-full sm:w-auto">
                        <template x-if="items.length > 1">
                            <div class="flex items-center gap-2 flex-1 sm:flex-none">
                                <x-button variant="secondary" type="button" @click="prev()" x-bind:disabled="activeIndex === 0" class="flex-1 sm:flex-none">
                                    Sebelumnya
                                </x-button>
                                <x-button variant="secondary" type="button" @click="next()" x-bind:disabled="activeIndex >= items.length - 1" class="flex-1 sm:flex-none">
                                    Berikutnya
                                </x-button>
                            </div>
                        </template>

                        <template x-if="current && current.open_url">
                            <a :href="current.open_url" target="_blank" rel="noopener noreferrer"
                               :aria-label="(current.is_youtube ? 'Buka video ' : 'Buka dokumen ') + current.label + ' (tab baru)'"
                               class="w-full sm:w-auto inline-flex items-center justify-center min-h-11 px-4 py-2 rounded-xl text-sm font-semibold bg-primary text-white hover:bg-primary-dark transition-colors"
                               x-text="current.is_youtube ? 'Buka Video' : 'Buka Dokumen'">
                            </a>
                        </template>
                    </div>
                </div>

                <!-- Area Pratinjau -->
                <div class="p-3 sm:p-6 bg-slate-100">
                    <template x-if="current && current.is_image">
                        <div class="flex justify-center">
                            <img :src="current.embed_url" :alt="current.label"
                                 class="max-h-[75dvh] w-auto rounded-xl border border-slate-200 bg-white">
                        </div>
                    </template>

                    <template x-if="current && !current.is_image && current.is_drive_folder">
                        <div class="bg-white border border-slate-200 rounded-xl p-5 sm:p-8 text-center space-y-4">
                            <p class="text-sm text-slate-700 font-medium">
                                Lampiran berupa folder Google Drive
                            </p>
                            <a :href="current.open_url" target="_blank" rel="noopener noreferrer"
                               aria-label="Buka folder dokumen di Google Drive (tab baru)"
                               class="inline-flex items-center justify-center min-h-11 px-5 py-2 rounded-xl text-sm font-semibold bg-primary text-white hover:bg-primary-dark transition-colors">
                                Buka Folder Dokumen
                            </a>
                        </div>
                    </template>

                    <template x-if="current && !current.is_image && !current.is_drive_folder && current.embed_url">
                        <div :class="current.is_portrait ? 'w-full max-w-sm mx-auto aspect-[9/16]' : (current.is_youtube ? 'w-full aspect-video' : 'w-full aspect-[3/4] sm:aspect-[4/3] lg:aspect-[16/10]')"
                             class="rounded-xl overflow-hidden border border-slate-200 bg-white">
                            <iframe :src="current.embed_url"
                                    :title="current.label"
                                    referrerpolicy="strict-origin-when-cross-origin"
                                    class="w-full h-full border-0"
                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                                    allowfullscreen></iframe>
                        </div>
                    </template>
                </div>

                <!-- Navigasi Cepat Multi-Lampiran -->
                <template x-if="items.length > 1">
                    <div role="group" aria-label="Pilih bagian lampiran"
                         class="px-4 sm:px-6 py-3 border-t border-slate-200 flex overflow-x-auto sm:flex-wrap sm:overflow-visible gap-2 snap-x">
                        <template x-for="(item, idx) in items" :key="idx">
                            <button type="button"
                                    @click="activeIndex = idx"
                                    :aria-pressed="(activeIndex === idx).toString()"
                                    :class="activeIndex === idx ? 'bg-primary text-white border-primary' : 'bg-white text-slate-700 border-slate-300 hover:bg-slate-50'"
                                    class="shrink-0 snap-start whitespace-nowrap min-h-11 sm:min-h-10 px-4 py-2 rounded-xl border text-xs font-medium transition-colors cursor-pointer"
                                    x-text="item.label">
                            </button>
                        </template>
                    </div>
                </template>
            </section>
        @endif

        @if ($relatedMaterials->isNotEmpty())
            <section class="space-y-4 pt-4">
                <h2 class="text-lg sm:text-xl font-semibold text-slate-900">Materi Terkait</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
                    @foreach ($relatedMaterials as $related)
                        <x-material-card :material="$related" />
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
