@extends('layouts.admin')

@section('title', 'Dasbor Inovasi — Panel Admin')
@section('heading', 'Dasbor Inovasi')

@section('content')
    @if (! $innovation)
        <x-empty-state message="Akun Anda belum terhubung ke inovasi PKRS. Hubungi Super Admin untuk menetapkan inovasi." />
    @else
        <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-6 space-y-4">
            <div class="space-y-2">
                <div class="flex flex-wrap items-center gap-2">
                    <x-badge :variant="$innovation->is_active ? 'success' : 'neutral'">
                        {{ $innovation->is_active ? 'Aktif' : 'Nonaktif' }}
                    </x-badge>
                </div>
                <h2 class="text-xl font-semibold text-slate-900">{{ $innovation->title }}</h2>
                @if ($innovation->subtitle)
                    <p class="text-sm font-medium text-primary">{{ $innovation->subtitle }}</p>
                @endif
            </div>

            @if ($innovation->description)
                <p class="text-sm text-slate-600 leading-relaxed">{{ $innovation->description }}</p>
            @endif

            <div class="text-xs text-slate-500">
                Tautan tujuan: <span class="font-mono text-primary break-all">{{ $innovation->target_url }}</span>
            </div>

            <div class="flex flex-col sm:flex-row gap-3 pt-2">
                <x-button variant="primary" :href="route('admin.innovations.edit', $innovation)" class="w-full sm:w-auto">
                    Ubah Inovasi
                </x-button>
                <x-button variant="secondary" :href="$innovation->resolved_url" target="_blank" rel="noopener noreferrer"
                          :aria-label="'Buka ' . $innovation->title . ' (tab baru)'"
                          class="w-full sm:w-auto">
                    Buka {{ $innovation->title }}
                </x-button>
            </div>
        </div>
    @endif
@endsection
