<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Material;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class IkanLeleController extends Controller
{
    public function __construct(
        protected AnalyticsService $analytics
    ) {}

    public function home(Request $request): View
    {
        $this->analytics->recordVisit(null, 'direct', $request);

        $categories = Category::query()
            ->active()
            ->ordered()
            ->withCount(['materials' => fn ($q) => $q->active()])
            ->get();

        $featuredMaterials = Material::query()
            ->active()
            ->with('category')
            ->withCount('items')
            ->orderByDesc('clicks_count')
            ->limit(6)
            ->get();

        return view('ikanlele.home', compact('categories', 'featuredMaterials'));
    }

    public function catalog(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $type = (string) $request->string('type');
        $categorySlug = (string) $request->string('category');

        $categories = Category::query()->active()->ordered()->get();

        $materials = Material::query()
            ->active()
            ->with('category')
            ->withCount('items')
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%")
                        ->orWhereHas('category', fn ($cat) => $cat->where('name', 'like', "%{$search}%"));
                });
            })
            ->when(in_array($type, ['leaflet', 'video'], true), fn ($q) => $q->where('type', $type))
            ->when($categorySlug !== '', fn ($q) => $q->whereHas('category', fn ($cat) => $cat->where('slug', $categorySlug)))
            ->orderByDesc('clicks_count')
            ->orderBy('title')
            ->paginate(12)
            ->onEachSide(1)
            ->withQueryString();

        return view('ikanlele.catalog', compact('materials', 'categories', 'search', 'type', 'categorySlug'));
    }

    public function category(Category $category, Request $request): View
    {
        abort_unless($category->is_active, 404);

        $this->analytics->recordVisit($category->id, 'direct', $request);

        $search = trim((string) $request->string('q'));
        $type = (string) $request->string('type');

        $materials = $category->materials()
            ->active()
            ->with('category')
            ->withCount('items')
            ->when($search !== '', fn ($q) => $q->where('title', 'like', "%{$search}%"))
            ->when(in_array($type, ['leaflet', 'video'], true), fn ($q) => $q->where('type', $type))
            ->orderByDesc('clicks_count')
            ->orderBy('title')
            ->paginate(12)
            ->onEachSide(1)
            ->withQueryString();

        return view('ikanlele.category', compact('category', 'materials', 'search', 'type'));
    }

    public function show(Material $material, Request $request): View
    {
        abort_unless($material->is_active && $material->category?->is_active, 404);

        $this->analytics->recordMaterialClick($material, $request);

        $material->load(['category', 'items']);

        $relatedMaterials = Material::query()
            ->active()
            ->where('category_id', $material->category_id)
            ->where('id', '!=', $material->id)
            ->withCount('items')
            ->limit(4)
            ->get();

        [$backUrl, $backLabel] = $this->resolveBackNavigation($request, $material);

        return view('ikanlele.show', compact('material', 'relatedMaterials', 'backUrl', 'backLabel'));
    }

    protected function resolveBackNavigation(Request $request, Material $material): array
    {
        $previous = url()->previous();
        $previousHost = parse_url($previous, PHP_URL_HOST);
        $previousPath = rtrim((string) parse_url($previous, PHP_URL_PATH), '/');

        if ($previousHost === $request->getHost()) {
            $catalogPath = rtrim((string) parse_url(route('ikanlele.catalog'), PHP_URL_PATH), '/');
            $homePath = rtrim((string) parse_url(route('ikanlele.home'), PHP_URL_PATH), '/');
            $categoryPath = rtrim((string) parse_url(route('ikanlele.category', $material->category->slug), PHP_URL_PATH), '/');

            if ($previousPath === $catalogPath) {
                return [$previous, 'Kembali ke Katalog Materi'];
            }

            if ($previousPath === $homePath) {
                return [$previous, 'Kembali ke Beranda'];
            }

            if ($previousPath === $categoryPath) {
                return [$previous, 'Kembali ke '.$material->category->name];
            }
        }

        return [route('ikanlele.category', $material->category->slug), 'Kembali ke '.$material->category->name];
    }
}
