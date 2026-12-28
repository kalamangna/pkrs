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
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        protected AnalyticsService $analytics
    ) {}

    public function index(Request $request): View
    {
        [$startDate, $endDate] = $this->resolvePeriod($request);

        return view('admin.reports.index', $this->buildReportData($startDate, $endDate));
    }

    public function exportPdf(Request $request): Response
    {
        [$startDate, $endDate] = $this->resolvePeriod($request);
        $data = $this->buildReportData($startDate, $endDate);

        $logoFile = public_path('images/logo.png');
        $data['logoBase64'] = is_file($logoFile)
            ? 'data:image/png;base64,'.base64_encode((string) file_get_contents($logoFile))
            : null;

        $pdf = Pdf::loadView('admin.reports.pdf', $data)
            ->setPaper('a4', 'portrait');

        $filename = 'Laporan_Edukasi_PKRS_STARKES_'.$startDate->format('Y-m-d').'_sampai_'.$endDate->format('Y-m-d').'.pdf';

        return $pdf->stream($filename);
    }

    protected function resolvePeriod(Request $request): array
    {
        $startInput = trim($request->string('start_date')->toString());
        $endInput = trim($request->string('end_date')->toString());

        $startDate = $this->parseDateOrDefault($startInput, now()->startOfMonth())->startOfDay();
        $endDate = $this->parseDateOrDefault($endInput, now())->endOfDay();

        if ($endDate->lt($startDate)) {
            $endDate = $startDate->copy()->endOfDay();
        }

        return [$startDate, $endDate];
    }

    protected function parseDateOrDefault(string $input, Carbon $fallback): Carbon
    {
        if ($input === '') {
            return $fallback->copy();
        }

        try {
            return Carbon::parse($input);
        } catch (\Throwable) {
            return $fallback->copy();
        }
    }

    protected function buildReportData(Carbon $startDate, Carbon $endDate): array
    {
        $metrics = $this->analytics->getMetrics($startDate, $endDate);

        $clicksPerMaterial = MaterialClick::query()
            ->whereBetween('clicked_at', [$startDate, $endDate])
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

        return [
            'startDate' => $startDate,
            'endDate' => $endDate,
            'metrics' => $metrics,
            'categoriesSummary' => $categoriesSummary,
            'materials' => $materials,
            'settings' => Setting::allMap(),
        ];
    }
}
