@extends('layouts.admin')

@section('title', 'Dasbor Statistik — Panel Admin')
@section('heading', 'Dasbor Statistik')

@section('content')
    <div class="space-y-6">
        @if (auth()->user()->isSuperAdmin())
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div class="bg-white border border-slate-200 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <p class="text-xs font-semibold text-slate-500">Inovasi PKRS Aktif</p>
                        <p class="text-2xl font-semibold text-primary-dark tabular-nums">{{ number_format($innovationsCount, 0, ',', '.') }}</p>
                    </div>
                    <x-button variant="secondary" :href="route('admin.innovations.index')" class="w-full sm:w-auto">Kelola Inovasi</x-button>
                </div>
                <div class="bg-white border border-slate-200 rounded-2xl p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div class="space-y-1">
                        <p class="text-xs font-semibold text-slate-500">Akun Petugas Terdaftar</p>
                        <p class="text-2xl font-semibold text-slate-900 tabular-nums">{{ number_format($usersCount, 0, ',', '.') }}</p>
                    </div>
                    <x-button variant="secondary" :href="route('admin.users.index')" class="w-full sm:w-auto">Kelola Akun</x-button>
                </div>
            </div>
        @endif

        <!-- Ringkasan KPI -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-4">
            <div class="bg-white border border-slate-200 rounded-2xl p-5 space-y-1">
                <p class="text-xs font-semibold text-slate-500">Kunjungan (14 Hari)</p>
                <p class="text-2xl font-semibold text-slate-900 tabular-nums">{{ number_format($metrics['total_visits'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white border border-slate-200 rounded-2xl p-5 space-y-1">
                <p class="text-xs font-semibold text-slate-500">Scan QR (14 Hari)</p>
                <p class="text-2xl font-semibold text-primary tabular-nums">{{ number_format($metrics['qr_visits'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white border border-slate-200 rounded-2xl p-5 space-y-1">
                <p class="text-xs font-semibold text-slate-500">Akses Materi Kumulatif</p>
                <p class="text-2xl font-semibold text-slate-900 tabular-nums">{{ number_format($metrics['all_time_clicks'], 0, ',', '.') }}</p>
            </div>
            <div class="bg-white border border-slate-200 rounded-2xl p-5 space-y-1">
                <p class="text-xs font-semibold text-slate-500">Materi Edukasi Aktif</p>
                <p class="text-2xl font-semibold text-slate-900 tabular-nums">{{ $metrics['active_materials_count'] }} dari {{ $metrics['total_materials_count'] }}</p>
            </div>
        </div>

        <!-- Grafik -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl p-5 space-y-4">
                <h2 class="text-base font-semibold text-slate-900">Tren Kunjungan dan Akses Materi</h2>
                <div class="h-56 sm:h-64">
                    <canvas id="trendChart"
                            role="img"
                            aria-label="Grafik tren kunjungan portal dan akses materi 14 hari terakhir"
                            data-labels="{{ json_encode($metrics['daily_labels']) }}"
                            data-visits="{{ json_encode($metrics['daily_visits']) }}"
                            data-clicks="{{ json_encode($metrics['daily_clicks']) }}"></canvas>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 space-y-4">
                <h2 class="text-base font-semibold text-slate-900">Sumber Akses (14 Hari)</h2>
                <div class="h-56 sm:h-64 flex items-center justify-center">
                    <canvas id="sourceChart"
                            role="img"
                            aria-label="Diagram perbandingan sumber akses Scan QR Code dan akses langsung"
                            data-values="{{ json_encode([$metrics['qr_visits'], $metrics['direct_visits']]) }}"></canvas>
                </div>
            </div>
        </div>

        <!-- Tabel Materi Terpopuler & Sebaran Wilayah -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <div class="lg:col-span-2 bg-white border border-slate-200 rounded-2xl overflow-hidden">
                <div class="px-5 py-4 border-b border-slate-200 flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-base font-semibold text-slate-900">Materi Paling Banyak Dibaca</h2>
                    <a href="{{ route('admin.materials.index') }}" class="min-h-11 sm:min-h-10 inline-flex items-center text-xs font-medium text-primary hover:underline whitespace-nowrap">
                        Kelola Materi
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-slate-50 text-slate-600 text-xs font-semibold">
                            <tr>
                                <th class="px-5 py-3">Judul Materi</th>
                                <th class="px-5 py-3">Kategori</th>
                                <th class="px-5 py-3">Tipe</th>
                                <th class="px-5 py-3 text-right">Jumlah Akses</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($metrics['top_materials'] as $item)
                                <tr>
                                    <td class="px-5 py-3 font-semibold text-slate-900">{{ $item->title }}</td>
                                    <td class="px-5 py-3 text-slate-600">{{ $item->category?->name ?? '-' }}</td>
                                    <td class="px-5 py-3">
                                        <x-badge :variant="$item->type === 'video' ? 'info' : 'success'">
                                            {{ $item->type === 'video' ? 'Video' : 'Leaflet' }}
                                        </x-badge>
                                    </td>
                                    <td class="px-5 py-3 text-right font-semibold text-slate-900 tabular-nums">{{ number_format($item->clicks_count, 0, ',', '.') }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-6 text-center text-slate-500">Belum ada data materi</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="bg-white border border-slate-200 rounded-2xl p-5 space-y-4">
                <h2 class="text-base font-semibold text-slate-900">Wilayah Pengunjung (14 Hari)</h2>
                @if ($metrics['regions']->isEmpty())
                    <p class="text-sm text-slate-500">Belum ada data kunjungan tercatat</p>
                @else
                    <ul class="space-y-3">
                        @foreach ($metrics['regions'] as $region)
                            <li class="flex items-center justify-between gap-3 text-sm">
                                <span class="text-slate-700 font-medium min-w-0 truncate">{{ $region->region }}</span>
                                <span class="font-semibold text-slate-900 tabular-nums shrink-0">{{ number_format($region->total, 0, ',', '.') }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    @vite(['resources/js/admin-charts.js'])
@endpush
