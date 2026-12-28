<?php

namespace App\Services;

use App\Models\Material;
use App\Models\MaterialClick;
use App\Models\VisitLog;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnalyticsService
{
    public function hashIp(Request $request): string
    {
        return hash_hmac('sha256', (string) $request->ip(), (string) config('app.key'));
    }

    public function recordVisit(?int $categoryId, string $source, Request $request): void
    {
        $ipHash = $this->hashIp($request);
        $cutoff = now()->subMinutes(30);

        $exists = VisitLog::query()
            ->where('ip_hash', $ipHash)
            ->where('source', $source)
            ->when($categoryId !== null, fn ($q) => $q->where('category_id', $categoryId), fn ($q) => $q->whereNull('category_id'))
            ->where('visited_at', '>=', $cutoff)
            ->exists();

        if ($exists) {
            return;
        }

        VisitLog::query()->create([
            'category_id' => $categoryId,
            'source' => $source,
            'ip_hash' => $ipHash,
            'region' => 'Kab. Sinjai',
            'user_agent' => substr((string) $request->userAgent(), 0, 255),
            'visited_at' => now(),
        ]);
    }

    public function recordMaterialClick(Material $material, Request $request): void
    {
        $ipHash = $this->hashIp($request);
        $cutoff = now()->subMinutes(10);

        $exists = MaterialClick::query()
            ->where('material_id', $material->id)
            ->where('ip_hash', $ipHash)
            ->where('clicked_at', '>=', $cutoff)
            ->exists();

        if ($exists) {
            return;
        }

        DB::transaction(function () use ($material, $ipHash) {
            MaterialClick::query()->create([
                'material_id' => $material->id,
                'ip_hash' => $ipHash,
                'clicked_at' => now(),
            ]);

            $material->increment('clicks_count');
        });
    }

    public function getMetrics(?Carbon $startDate = null, ?Carbon $endDate = null, bool $includeTrend = true): array
    {
        $start = ($startDate ?? now()->subDays(13))->copy();
        $end = ($endDate ?? now())->copy();

        $visitsQuery = VisitLog::query()->whereBetween('visited_at', [$start, $end]);
        $clicksQuery = MaterialClick::query()->whereBetween('clicked_at', [$start, $end]);

        $totalVisits = (clone $visitsQuery)->count();
        $qrVisits = (clone $visitsQuery)->where('source', 'qr_scan')->count();
        $directVisits = (clone $visitsQuery)->where('source', 'direct')->count();

        $periodClicks = (clone $clicksQuery)->count();
        $allTimeClicks = (int) Material::query()->sum('clicks_count');
        $activeMaterialsCount = Material::query()->active()->count();
        $totalMaterialsCount = Material::query()->count();

        $ctr = $totalVisits > 0 ? round(($periodClicks / $totalVisits) * 100, 1) : 0.0;

        $dailyLabels = [];
        $dailyVisits = [];
        $dailyClicks = [];
        $topMaterials = collect();
        $regions = collect();

        if ($includeTrend) {
            // Kelompokkan tren harian di PHP agar kompatibel penuh dengan SQLite maupun MySQL
            $timezone = config('app.timezone', 'Asia/Makassar');
            $visitsByDate = (clone $visitsQuery)
                ->get(['visited_at'])
                ->groupBy(fn ($row) => $row->visited_at->timezone($timezone)->format('Y-m-d'))
                ->map->count();

            $clicksByDate = (clone $clicksQuery)
                ->get(['clicked_at'])
                ->groupBy(fn ($row) => $row->clicked_at->timezone($timezone)->format('Y-m-d'))
                ->map->count();

            foreach (CarbonPeriod::create($start->copy()->startOfDay(), $end->copy()->startOfDay()) as $date) {
                $key = $date->format('Y-m-d');
                $dailyLabels[] = $date->copy()->locale('id')->translatedFormat('d M');
                $dailyVisits[] = (int) ($visitsByDate[$key] ?? 0);
                $dailyClicks[] = (int) ($clicksByDate[$key] ?? 0);
            }

            $topMaterials = Material::query()
                ->with('category')
                ->orderByDesc('clicks_count')
                ->limit(8)
                ->get();

            $regions = (clone $visitsQuery)
                ->select('region', DB::raw('COUNT(*) as total'))
                ->groupBy('region')
                ->orderByDesc('total')
                ->limit(10)
                ->get();
        }

        return [
            'total_visits' => $totalVisits,
            'qr_visits' => $qrVisits,
            'direct_visits' => $directVisits,
            'period_clicks' => $periodClicks,
            'all_time_clicks' => $allTimeClicks,
            'active_materials_count' => $activeMaterialsCount,
            'total_materials_count' => $totalMaterialsCount,
            'ctr' => $ctr,
            'daily_labels' => $dailyLabels,
            'daily_visits' => $dailyVisits,
            'daily_clicks' => $dailyClicks,
            'top_materials' => $topMaterials,
            'regions' => $regions,
        ];
    }
}
