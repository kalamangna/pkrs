<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Innovation;
use App\Models\User;
use App\Services\AnalyticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(
        protected AnalyticsService $analytics
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user()->load('innovation');

        if (! $user->canManageIkanLele()) {
            return view('admin.dashboard-innovation', [
                'innovation' => $user->innovation,
            ]);
        }

        $metrics = $this->analytics->getMetrics();
        $categoriesCount = Category::query()->active()->count();
        $innovationsCount = Innovation::query()->active()->count();
        $usersCount = User::query()->count();

        return view('admin.dashboard', compact('metrics', 'categoriesCount', 'innovationsCount', 'usersCount'));
    }
}
