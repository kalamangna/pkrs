<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\InnovationController;
use App\Http\Controllers\Admin\MaterialController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\QrCodeController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\IkanLeleController;
use App\Http\Controllers\PortalController;
use App\Http\Controllers\QrRedirectController;
use App\Http\Middleware\EnsureIkanLeleAccess;
use App\Http\Middleware\EnsureSuperAdmin;
use Illuminate\Support\Facades\Route;

// Halaman depan Unit PKRS UPT RSUD Sinjai
Route::get('/', [PortalController::class, 'index'])->name('portal.index');

// Inovasi IKAN LELE
Route::prefix('ikanlele')->name('ikanlele.')->group(function () {
    Route::get('/', [IkanLeleController::class, 'home'])->name('home');
    Route::get('/materi', [IkanLeleController::class, 'catalog'])->name('catalog');
    Route::get('/kategori/{category:slug}', [IkanLeleController::class, 'category'])->name('category');
    Route::get('/materi/{material:slug}', [IkanLeleController::class, 'show'])->name('show');
    Route::get('/q/{code}', [QrRedirectController::class, 'redirect'])->name('qr');
});

// Autentikasi petugas (diakses langsung lewat URL)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Panel admin PKRS
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    Route::resource('innovations', InnovationController::class)->except(['show']);
    Route::patch('/innovations/{innovation}/toggle-status', [InnovationController::class, 'toggleStatus'])->name('innovations.toggle-status');

    Route::middleware(EnsureIkanLeleAccess::class)->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::get('/qr/portal/{format}', [QrCodeController::class, 'portal'])->name('qr.portal');
        Route::get('/categories/{category}/qr/{format}', [QrCodeController::class, 'category'])->name('categories.qr');

        Route::resource('materials', MaterialController::class)->except(['show']);
        Route::patch('/materials/{material}/toggle-status', [MaterialController::class, 'toggleStatus'])->name('materials.toggle-status');

        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
    });

    Route::middleware(EnsureSuperAdmin::class)->group(function () {
        Route::resource('users', UserController::class)->except(['show']);
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
        Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
        Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');
    });
});
