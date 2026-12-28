@extends('layouts.admin')

@section('title', 'Laporan STARKES — Panel Admin')
@section('heading', 'Laporan STARKES')

@section('content')
    <div class="space-y-6">
        <!-- Filter Periode -->
        <div class="bg-white border border-slate-200 rounded-2xl p-4 sm:p-5 flex flex-col lg:flex-row lg:items-end justify-between gap-4 no-print">
            <form action="{{ route('admin.reports.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:flex lg:flex-wrap items-end gap-3 w-full lg:w-auto">
                <div class="space-y-1">
                    <label for="start_date" class="block text-xs font-semibold text-slate-700">Tanggal Mulai</label>
                    <input id="start_date" type="date" name="start_date" value="{{ $startDate->format('Y-m-d') }}"
                           class="w-full min-h-11 px-4 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                </div>

                <div class="space-y-1">
                    <label for="end_date" class="block text-xs font-semibold text-slate-700">Tanggal Selesai</label>
                    <input id="end_date" type="date" name="end_date" value="{{ $endDate->format('Y-m-d') }}"
                           class="w-full min-h-11 px-4 py-2 rounded-xl border border-slate-300 text-sm focus:outline-none focus:ring-2 focus:ring-primary">
                </div>

                <div class="sm:col-span-2 lg:col-span-1 flex items-center gap-2">
                    <x-button variant="secondary" type="submit" class="flex-1 lg:flex-none">Filter</x-button>
                    @if (request()->filled('start_date') || request()->filled('end_date'))
                        <x-button variant="ghost" :href="route('admin.reports.index')" class="flex-1 lg:flex-none">Reset</x-button>
                    @endif
                </div>
            </form>

            <div class="w-full lg:w-auto">
                <x-button variant="primary" :href="route('admin.reports.pdf', ['start_date' => $startDate->format('Y-m-d'), 'end_date' => $endDate->format('Y-m-d')])" target="_blank" rel="noopener noreferrer" aria-label="Lihat laporan PDF (tab baru)" class="w-full lg:w-auto">
                    Lihat PDF
                </x-button>
            </div>
        </div>

        <!-- Pratinjau Laporan Resmi -->
        <div class="bg-white border border-slate-200 rounded-2xl p-5 sm:p-10 space-y-6 print:border-0 print:rounded-none print:p-0">
            <div class="border-b-2 border-slate-900 pb-4 flex flex-col sm:flex-row items-center justify-center gap-3 sm:gap-4">
                <img src="{{ asset('images/logo.png') }}"
                     width="56"
                     height="56"
                     alt="Logo Kabupaten Sinjai"
                     class="w-14 h-14 object-contain shrink-0">
                <div class="text-center space-y-0.5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-700">Pemerintah Kabupaten Sinjai</p>
                    <h2 class="text-lg font-semibold uppercase text-slate-900">
                        {{ $settings['institution_name'] ?? 'UPT RSUD Sinjai' }}
                    </h2>
                    <p class="text-xs font-semibold text-slate-700">
                        {{ $settings['unit_name'] ?? 'Unit Promosi Kesehatan Rumah Sakit' }}
                    </p>
                    @if (!empty($settings['institution_address']))
                        <p class="text-xs text-slate-500">{{ $settings['institution_address'] }}</p>
                    @endif
                </div>
            </div>

            <div class="text-center space-y-1">
                <h3 class="text-base font-semibold uppercase text-slate-900">
                    LAPORAN EDUKASI KESEHATAN DIGITAL PKRS
                </h3>
                <p class="text-xs font-medium text-slate-600 tabular-nums">
                    Periode: {{ $startDate->copy()->locale('id')->translatedFormat('d F Y') }} sampai {{ $endDate->copy()->locale('id')->translatedFormat('d F Y') }}
                </p>
            </div>

            <div class="space-y-2">
                <h4 class="text-sm font-semibold text-slate-900">A. Ringkasan Capaian Edukasi Digital</h4>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm border border-slate-300">
                        <thead class="bg-slate-100 text-slate-800">
                            <tr>
                                <th class="border border-slate-300 px-4 py-2 text-left">Indikator Capaian</th>
                                <th class="border border-slate-300 px-4 py-2 text-center">Kuantitas</th>
                                <th class="border border-slate-300 px-4 py-2 text-left">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="border border-slate-300 px-4 py-2">Total Pengunjung Portal</td>
                                <td class="border border-slate-300 px-4 py-2 text-center font-semibold tabular-nums">{{ $metrics['total_visits'] }}</td>
                                <td class="border border-slate-300 px-4 py-2">Kunjungan tercatat pada periode laporan</td>
                            </tr>
                            <tr>
                                <td class="border border-slate-300 px-4 py-2">Kunjungan Melalui Scan QR</td>
                                <td class="border border-slate-300 px-4 py-2 text-center font-semibold tabular-nums">{{ $metrics['qr_visits'] }}</td>
                                <td class="border border-slate-300 px-4 py-2">Akses pasien melalui pemindaian QR Code</td>
                            </tr>
                            <tr>
                                <td class="border border-slate-300 px-4 py-2">Total Akses Materi Periode Ini</td>
                                <td class="border border-slate-300 px-4 py-2 text-center font-semibold tabular-nums">{{ $metrics['period_clicks'] }}</td>
                                <td class="border border-slate-300 px-4 py-2">Frekuensi pembacaan leaflet dan pemutaran video</td>
                            </tr>
                            <tr>
                                <td class="border border-slate-300 px-4 py-2">Jumlah Materi Edukasi Aktif</td>
                                <td class="border border-slate-300 px-4 py-2 text-center font-semibold tabular-nums">{{ $metrics['active_materials_count'] }}</td>
                                <td class="border border-slate-300 px-4 py-2">Materi edukasi digital yang tayang</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="space-y-2">
                <h4 class="text-sm font-semibold text-slate-900">B. Rekapitulasi Per Kategori Edukasi</h4>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm border border-slate-300">
                        <thead class="bg-slate-100 text-slate-800">
                            <tr>
                                <th class="border border-slate-300 px-3 py-2 text-center">No</th>
                                <th class="border border-slate-300 px-3 py-2 text-left">Kategori Edukasi</th>
                                <th class="border border-slate-300 px-3 py-2 text-center">Materi Aktif</th>
                                <th class="border border-slate-300 px-3 py-2 text-center">Akses Periode</th>
                                <th class="border border-slate-300 px-3 py-2 text-center">Total Kumulatif</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($categoriesSummary as $index => $cat)
                                <tr>
                                    <td class="border border-slate-300 px-3 py-2 text-center tabular-nums">{{ $index + 1 }}</td>
                                    <td class="border border-slate-300 px-3 py-2 font-medium">{{ $cat->name }}</td>
                                    <td class="border border-slate-300 px-3 py-2 text-center tabular-nums">{{ $cat->active_materials_count }}</td>
                                    <td class="border border-slate-300 px-3 py-2 text-center font-semibold tabular-nums">{{ $cat->period_clicks }}</td>
                                    <td class="border border-slate-300 px-3 py-2 text-center tabular-nums">{{ $cat->total_clicks }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="space-y-2">
                <h4 class="text-sm font-semibold text-slate-900">C. Rincian Akses Per Materi Edukasi</h4>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm border border-slate-300">
                        <thead class="bg-slate-100 text-slate-800">
                            <tr>
                                <th class="border border-slate-300 px-3 py-2 text-center">No</th>
                                <th class="border border-slate-300 px-3 py-2 text-left">Nama Materi Edukasi</th>
                                <th class="border border-slate-300 px-3 py-2 text-left">Kategori</th>
                                <th class="border border-slate-300 px-3 py-2 text-center">Tipe</th>
                                <th class="border border-slate-300 px-3 py-2 text-center">Akses Periode</th>
                                <th class="border border-slate-300 px-3 py-2 text-center">Total Kumulatif</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($materials as $index => $mat)
                                <tr>
                                    <td class="border border-slate-300 px-3 py-2 text-center tabular-nums">{{ $index + 1 }}</td>
                                    <td class="border border-slate-300 px-3 py-2 font-medium">{{ $mat->title }}</td>
                                    <td class="border border-slate-300 px-3 py-2">{{ $mat->category?->name ?? '-' }}</td>
                                    <td class="border border-slate-300 px-3 py-2 text-center">{{ $mat->type === 'video' ? 'Video' : 'Leaflet' }}</td>
                                    <td class="border border-slate-300 px-3 py-2 text-center font-semibold tabular-nums">{{ $mat->period_clicks }}</td>
                                    <td class="border border-slate-300 px-3 py-2 text-center tabular-nums">{{ $mat->clicks_count }}</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="border border-slate-300 px-3 py-4 text-center text-slate-500">Belum ada data materi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
