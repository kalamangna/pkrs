<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Edukasi Kesehatan Digital PKRS</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; line-height: 1.4; }
        .kop { border-bottom: 2px solid #0f172a; padding-bottom: 10px; margin-bottom: 14px; }
        .kop-table { width: 100%; border-collapse: collapse; margin-bottom: 0; }
        .kop-table td { border: none; padding: 0; vertical-align: middle; }
        .kop-logo { width: 64px; text-align: left; }
        .kop-logo img { width: 52px; height: 52px; }
        .kop-text { text-align: center; padding-right: 64px !important; }
        .kop h1 { font-size: 14px; margin: 2px 0; text-transform: uppercase; }
        .kop p { margin: 2px 0; font-size: 10px; }
        .title { text-align: center; margin-bottom: 16px; }
        .title h2 { font-size: 13px; margin: 0 0 4px 0; text-transform: uppercase; }
        .title p { margin: 0; font-size: 10px; color: #475569; }
        h3 { font-size: 11px; margin: 14px 0 6px 0; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        th, td { border: 1px solid #94a3b8; padding: 6px 8px; }
        th { background: #f1f5f9; text-align: left; font-weight: bold; }
        .center { text-align: center; }
        .bold { font-weight: bold; }
        .footer { margin-top: 20px; font-size: 9px; color: #64748b; text-align: right; }
    </style>
</head>
<body>
    <div class="kop">
        <table class="kop-table">
            <tr>
                <td class="kop-logo">
                    @if (!empty($logoBase64))
                        <img src="{{ $logoBase64 }}" alt="Logo Kabupaten Sinjai">
                    @endif
                </td>
                <td class="kop-text">
                    <p class="bold">PEMERINTAH KABUPATEN SINJAI</p>
                    <h1>{{ $settings['institution_name'] ?? 'UPT RSUD Sinjai' }}</h1>
                    <p class="bold">{{ $settings['unit_name'] ?? 'Unit Promosi Kesehatan Rumah Sakit' }}</p>
                    @if (!empty($settings['institution_address']))
                        <p>{{ $settings['institution_address'] }}</p>
                    @endif
                </td>
            </tr>
        </table>
    </div>

    <div class="title">
        <h2>LAPORAN EDUKASI KESEHATAN DIGITAL PKRS</h2>
        <p>Periode: {{ $startDate->copy()->locale('id')->translatedFormat('d F Y') }} sampai {{ $endDate->copy()->locale('id')->translatedFormat('d F Y') }}</p>
    </div>

    <h3>A. Ringkasan Capaian Edukasi Digital</h3>
    <table>
        <thead>
            <tr>
                <th>Indikator Capaian</th>
                <th class="center">Kuantitas</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Total Pengunjung Portal</td>
                <td class="center bold">{{ $metrics['total_visits'] }}</td>
                <td>Kunjungan tercatat pada periode laporan</td>
            </tr>
            <tr>
                <td>Kunjungan Melalui Scan QR</td>
                <td class="center bold">{{ $metrics['qr_visits'] }}</td>
                <td>Akses pasien melalui pemindaian QR Code</td>
            </tr>
            <tr>
                <td>Total Akses Materi Periode Ini</td>
                <td class="center bold">{{ $metrics['period_clicks'] }}</td>
                <td>Frekuensi pembacaan leaflet dan pemutaran video</td>
            </tr>
            <tr>
                <td>Jumlah Materi Edukasi Aktif</td>
                <td class="center bold">{{ $metrics['active_materials_count'] }}</td>
                <td>Materi edukasi digital yang tayang</td>
            </tr>
        </tbody>
    </table>

    <h3>B. Rekapitulasi Per Kategori Edukasi</h3>
    <table>
        <thead>
            <tr>
                <th class="center">No</th>
                <th>Kategori Edukasi</th>
                <th class="center">Materi Aktif</th>
                <th class="center">Akses Periode</th>
                <th class="center">Total Kumulatif</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($categoriesSummary as $index => $cat)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $cat->name }}</td>
                    <td class="center">{{ $cat->active_materials_count }}</td>
                    <td class="center bold">{{ $cat->period_clicks }}</td>
                    <td class="center">{{ $cat->total_clicks }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <h3>C. Rincian Akses Per Materi Edukasi</h3>
    <table>
        <thead>
            <tr>
                <th class="center">No</th>
                <th>Nama Materi Edukasi</th>
                <th>Kategori</th>
                <th class="center">Tipe</th>
                <th class="center">Akses Periode</th>
                <th class="center">Total Kumulatif</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($materials as $index => $mat)
                <tr>
                    <td class="center">{{ $index + 1 }}</td>
                    <td>{{ $mat->title }}</td>
                    <td>{{ $mat->category?->name ?? '-' }}</td>
                    <td class="center">{{ $mat->type === 'video' ? 'Video' : 'Leaflet' }}</td>
                    <td class="center bold">{{ $mat->period_clicks }}</td>
                    <td class="center">{{ $mat->clicks_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="center">Belum ada data materi.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div class="footer">
        Dicetak pada {{ now()->locale('id')->translatedFormat('d F Y H:i') }} WITA
    </div>
</body>
</html>
