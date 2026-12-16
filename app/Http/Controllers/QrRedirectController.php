<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Services\AnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class QrRedirectController extends Controller
{
    public function __construct(
        protected AnalyticsService $analytics
    ) {}

    public function redirect(string $code, Request $request): RedirectResponse
    {
        if ($code === 'portal') {
            $this->analytics->recordVisit(null, 'qr_scan', $request);

            return redirect()->route('ikanlele.home');
        }

        $category = Category::query()
            ->active()
            ->where('qr_code', $code)
            ->firstOrFail();

        $this->analytics->recordVisit($category->id, 'qr_scan', $request);

        return redirect()->route('ikanlele.category', $category->slug);
    }
}
