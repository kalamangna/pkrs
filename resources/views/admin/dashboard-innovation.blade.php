@extends('layouts.admin')

@section('title', 'Dasbor Inovasi — Panel Admin')
@section('heading', 'Dasbor Inovasi')

@section('content')
    @if (! $innovation)
        <x-empty-state message="Akun Anda belum terhubung ke inovasi PKRS." />
    @else
        <div class="bg-white border border-slate-200 rounded-2xl p-6 space-y-5">
            <div class="flex flex-col sm:flex-row items-start gap-4">
                @if ($innovation->logo_url)
                    <img src="{{ $innovation->logo_url }}"
                         alt="Logo {{ $innovation->title }}"
                         class="w-16 h-16 object-contain shrink-0">
                @endif
                <div class="space-y-1.5 flex-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <x-badge :variant="$innovation->is_active ? 'success' : 'neutral'">
                            {{ $innovation->is_active ? 'Aktif' : 'Nonaktif' }}
                        </x-badge>
                    </div>
                    <h2 class="text-xl font-extrabold text-slate-900">{{ $innovation->title }}</h2>
                    @if ($innovation->subtitle)
                        <p class="text-sm font-semibold text-primary">{{ $innovation->subtitle }}</p>
                    @endif
                </div>
            </div>

            @if ($innovation->description)
                <p class="text-sm text-slate-600 leading-relaxed">{{ $innovation->description }}</p>
            @endif

            <div class="text-xs text-slate-500">
                Tautan tujuan: <span class="font-mono text-primary">{{ $innovation->target_url }}</span>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-1">
                <x-button variant="primary" :href="route('admin.innovations.edit', $innovation)" class="w-full sm:w-auto">
                    Ubah Inovasi
                </x-button>
                <x-button variant="secondary" :href="$innovation->resolved_url" target="_blank" rel="noopener noreferrer" class="w-full sm:w-auto">
                    Buka {{ $innovation->title }}
                </x-button>
            </div>
        </div>
    @endif
@endsection
