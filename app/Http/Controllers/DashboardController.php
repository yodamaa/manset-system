<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\AssetTransfer;
use App\Models\Category;
use App\Models\Department;
use App\Models\Location;
use App\Models\MaintenanceLog;
use App\Models\ProcurementRequest;
use App\Models\PurchaseOrder;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_assets' => Asset::count(),
            'available_assets' => Asset::where('status', 'available')->count(),
            'assigned_assets' => Asset::where('status', 'assigned')->count(),
            'maintenance_assets' => Asset::where('status', 'under_maintenance')->count(),
            'total_categories' => Category::count(),
            'total_locations' => Location::count(),
            'total_departments' => Department::count(),
            'pending_requests' => ProcurementRequest::whereIn('status', ['submitted', 'review'])->count(),
            'active_maintenance' => MaintenanceLog::whereIn('status', ['scheduled', 'in_progress'])->count(),
            'total_value' => Asset::sum('purchase_price'),
        ];

        $recentAssets = Asset::with('category')->latest()->take(5)->get();
        $recentAssignments = AssetAssignment::with(['asset', 'user'])->latest()->take(5)->get();
        $upcomingMaintenance = MaintenanceLog::with('asset')
            ->where('status', 'scheduled')
            ->orderBy('maintenance_date')
            ->take(5)
            ->get();

        return Inertia::render('Dashboard', [
            'stats' => $stats,
            'recentAssets' => $recentAssets,
            'recentAssignments' => $recentAssignments,
            'upcomingMaintenance' => $upcomingMaintenance,
        ]);
    }
}
