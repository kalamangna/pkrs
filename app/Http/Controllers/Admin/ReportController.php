<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Material;
use App\Models\MaterialClick;
use App\Models\Setting;
use App\Services\AnalyticsService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ReportController extends Controller
{
    protected const REPORT_TIMEZONE = 'Asia/Makassar';

    public function __construct(
        protected AnalyticsService $analytics
    ) {}

    public function index(Request $request): View
    {
        [$startDate, $endDate, $periodAdjusted] = $this->resolvePeriod($request);

        return view('admin.reports.index', array_merge(
            $this->buildReportData($startDate, $endDate),
            ['periodAdjusted' => $periodAdjusted]
        ));
    }

    public function exportPdf(Request $request): Response
    {
        [$startDate, $endDate] = $this->resolvePeriod($request);
        $data = $this->buildReportData($startDate, $endDate);

        $settings = $data['settings'];
        $logoContent = null;
        $logoMime = 'image/png';

        if (! empty($settings['logo_path']) && Storage::disk('public')->exists($settings['logo_path'])) {
            $logoContent = Storage::disk('public')->get($settings['logo_path']);
            $logoMime = Storage::disk('public')->mimeType($settings['logo_path']) ?: 'image/png';
        } elseif (is_file(public_path('images/logo.png'))) {
            $logoContent = (string) file_get_contents(public_path('images/logo.png'));
        }

        $data['logoBase64'] = $logoContent !== null
            ? 'data:'.$logoMime.';base64,'.base64_encode($logoContent)
            : null;

        $pdf = Pdf::loadView('admin.reports.pdf', $data)
            ->setPaper('a4', 'portrait');

        $filename = 'Laporan_Edukasi_PKRS_STARKES_'.$startDate->format('Y-m-d').'_sampai_'.$endDate->format('Y-m-d').'.pdf';

        return $pdf->stream($filename);
    }

    protected function resolvePeriod(Request $request): array
    {
        $nowWita = now(self::REPORT_TIMEZONE);
        $startInput = trim($request->string('start_date')->toString());
        $endInput = trim($request->string('end_date')->toString());

        $startDate = $this->parseDateOrDefault($startInput, $nowWita->copy()->startOfMonth())->startOfDay();
        $endDate = $this->parseDateOrDefault($endInput, $nowWita->copy())->endOfDay();

        $periodAdjusted = false;
        if ($endDate->lt($startDate)) {
            $endDate = $startDate->copy()->endOfDay();
            $periodAdjusted = true;
        }

        return [$startDate, $endDate, $periodAdjusted];
    }

    protected function parseDateOrDefault(string $input, Carbon $fallback): Carbon
    {
        if ($input === '') {
            return $fallback->copy();
        }

        try {
            $parsed = Carbon::parse($input, self::REPORT_TIMEZONE);
            // Batasi tahun agar input ekstrem tidak memicu query rentang tak wajar.
            if ($parsed->year < 2020 || $parsed->year > now(self::REPORT_TIMEZONE)->year + 1) {
                return $fallback->copy();
            }

            return $parsed;
        } catch (\Throwable) {
            return $fallback->copy();
        }
    }

    protected function buildReportData(Carbon $startDate, Carbon $endDate): array
    {
        $dbTimezone = config('app.timezone', 'UTC');
        $queryStart = $startDate->copy()->timezone($dbTimezone);
        $queryEnd = $endDate->copy()->timezone($dbTimezone);

        // Lewati tren harian agar laporan STARKES tidak menarik seluruh baris log untuk loop per hari.
        $metrics = $this->analytics->getMetrics($queryStart, $queryEnd, false);

        $clicksPerMaterial = MaterialClick::query()
            ->whereBetween('clicked_at', [$queryStart, $queryEnd])
            ->selectRaw('material_id, COUNT(*) as period_clicks')
            ->groupBy('material_id')
            ->pluck('period_clicks', 'material_id');

        $materials = Material::query()
            ->with('category')
            ->orderBy('title')
            ->get()
            ->map(function (Material $material) use ($clicksPerMaterial) {
                $material->period_clicks = (int) ($clicksPerMaterial[$material->id] ?? 0);

                return $material;
            })
            ->sortBy([
                ['period_clicks', 'desc'],
                ['clicks_count', 'desc'],
                ['title', 'asc'],
            ])
            ->values();

        $categoriesSummary = Category::query()
            ->ordered()
            ->get()
            ->map(function (Category $category) use ($materials) {
                $catMaterials = $materials->where('category_id', $category->id);
                $category->active_materials_count = $catMaterials->where('is_active', true)->count();
                $category->period_clicks = (int) $catMaterials->sum('period_clicks');
                $category->total_clicks = (int) $catMaterials->sum('clicks_count');

                return $category;
            });

        $totals = [
            'active_materials_count' => (int) $categoriesSummary->sum('active_materials_count'),
            'period_clicks' => (int) $materials->sum('period_clicks'),
            'total_clicks' => (int) $materials->sum('clicks_count'),
        ];

        return [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'metrics' => $metrics,
            'categoriesSummary' => $categoriesSummary,
            'materials' => $materials,
            'totals' => $totals,
            'settings' => Setting::allMap(),
        ];
    }
}
