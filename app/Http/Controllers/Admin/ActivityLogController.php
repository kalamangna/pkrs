<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('q'));
        $targetType = (string) $request->string('target_type');

        $logs = ActivityLog::query()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('actor_name', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($targetType !== '', fn ($q) => $q->where('target_type', $targetType))
            ->latest('id')
            ->paginate(20)
            ->onEachSide(1)
            ->withQueryString();

        $targetTypes = ['Autentikasi', 'Inovasi', 'Kategori', 'Materi', 'Akun', 'Pengaturan', 'Profil'];

        return view('admin.activity-logs.index', compact('logs', 'search', 'targetType', 'targetTypes'));
    }
}
