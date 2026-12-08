<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\AssetTransfer;
use App\Models\MaintenanceLog;
use App\Models\ProcurementRequest;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ReportController extends Controller
{
    public function index()
    {
        return Inertia::render('Reports/Index');
    }

    public function assets(Request $request)
    {
        $query = Asset::with(['category', 'location', 'department']);

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $assets = $query->orderBy('asset_code')->get();

        return Inertia::render('Reports/Assets', [
            'assets' => $assets,
            'filters' => $request->only(['category_id', 'status']),
        ]);
    }

    public function maintenance(Request $request)
    {
        $logs = MaintenanceLog::with(['asset', 'user'])
            ->when($request->filled('from_date'), fn($q) => $q->where('maintenance_date', '>=', $request->from_date))
            ->when($request->filled('to_date'), fn($q) => $q->where('maintenance_date', '<=', $request->to_date))
            ->orderBy('maintenance_date', 'desc')
            ->get();

        $totalCost = $logs->sum('actual_cost');
        $totalHours = $logs->sum('actual_hours');

        return Inertia::render('Reports/Maintenance', [
            'logs' => $logs,
            'totalCost' => $totalCost,
            'totalHours' => $totalHours,
            'filters' => $request->only(['from_date', 'to_date']),
        ]);
    }

    public function depreciation()
    {
        $assets = Asset::with('category')
            ->whereNotNull('book_value')
            ->orderBy('book_value', 'desc')
            ->get();

        $totalInitialValue = $assets->sum('initial_value');
        $totalBookValue = $assets->sum('book_value');
        $totalDepreciation = $totalInitialValue - $totalBookValue;

        return Inertia::render('Reports/Depreciation', [
            'assets' => $assets,
            'totalInitialValue' => $totalInitialValue,
            'totalBookValue' => $totalBookValue,
            'totalDepreciation' => $totalDepreciation,
        ]);
    }
}
