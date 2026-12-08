<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\AssetController;
use App\Http\Controllers\AssetAssignmentController;
use App\Http\Controllers\AssetTransferController;
use App\Http\Controllers\MaintenanceScheduleController;
use App\Http\Controllers\MaintenanceLogController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\ProcurementRequestController;
use App\Http\Controllers\PurchaseOrderController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\DepreciationController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Master Data Routes
    Route::resource('categories', CategoryController::class);
    Route::resource('locations', LocationController::class);
    Route::resource('departments', DepartmentController::class);
    
    // Assets Routes
    Route::resource('assets', AssetController::class);
    Route::resource('asset-assignments', AssetAssignmentController::class);
    Route::resource('asset-transfers', AssetTransferController::class)->only(['index', 'create', 'store', 'show', 'destroy']);
    
    // Maintenance Routes
    Route::resource('maintenance-schedules', MaintenanceScheduleController::class);
    Route::resource('maintenance-logs', MaintenanceLogController::class);

    // Procurement Routes
    Route::resource('vendors', VendorController::class);
    Route::resource('procurement-requests', ProcurementRequestController::class)->except(['edit', 'update']);
    Route::resource('purchase-orders', PurchaseOrderController::class)->only(['index', 'create', 'store', 'show', 'destroy']);

    // Advanced Routes (Fase 5)
    Route::resource('depreciation', DepreciationController::class)->only(['index']);
    Route::post('depreciation/calculate', [DepreciationController::class, 'calculate'])->name('depreciation.calculate');
    Route::prefix('reports')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('reports.index');
        Route::get('assets', [ReportController::class, 'assets'])->name('reports.assets');
        Route::get('maintenance', [ReportController::class, 'maintenance'])->name('reports.maintenance');
        Route::get('depreciation', [ReportController::class, 'depreciation'])->name('reports.depreciation');
    });
});

require __DIR__.'/auth.php';
