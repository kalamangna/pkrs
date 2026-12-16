<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Innovation;
use App\Models\Material;
use Illuminate\View\View;

class PortalController extends Controller
{
    public function index(): View
    {
        return view('portal.index', [
            'innovations' => Innovation::query()->active()->ordered()->get(),
            'categoriesCount' => Category::query()->active()->count(),
            'materialsCount' => Material::query()->active()->count(),
        ]);
    }
}
