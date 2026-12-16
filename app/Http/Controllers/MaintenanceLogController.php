<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\MaintenanceLog;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MaintenanceLogController extends Controller
{
    public function index()
    {
        $logs = MaintenanceLog::with(['asset', 'user', 'schedule'])
            ->orderBy('maintenance_date', 'desc')
            ->paginate(10);

        return Inertia::render('Maintenance/Logs/Index', [
            'logs' => $logs,
        ]);
    }

    public function create()
    {
        return Inertia::render('Maintenance/Logs/Create', [
            'assets' => Asset::orderBy('name')->get(['id', 'asset_code', 'name']),
            'users' => User::orderBy('name')->get(['id', 'name', 'email']),
            'schedules' => null,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'maintenance_schedule_id' => 'nullable|exists:maintenance_schedules,id',
            'user_id' => 'nullable|exists:users,id',
            'vendor_name' => 'nullable|string|max:255',
            'maintenance_date' => 'required|date',
            'maintenance_type' => 'required|string|max:50',
            'status' => 'required|in:scheduled,in_progress,completed,cancelled,postponed',
            'work_description' => 'required|string',
            'action_taken' => 'nullable|string',
            'parts_used' => 'nullable|string',
            'actual_hours' => 'nullable|numeric|min:0',
            'actual_cost' => 'nullable|numeric|min:0',
            'technician_name' => 'nullable|string|max:255',
            'technician_contact' => 'nullable|string|max:255',
            'next_suggested_date' => 'nullable|date',
            'photos' => 'nullable|array',
            'documents' => 'nullable|array',
            'notes' => 'nullable|string',
        ]);

        $validated['user_id'] = $validated['user_id'] ?? $request->user()->id;

        MaintenanceLog::create($validated);

        return redirect()->route('maintenance-logs.index')
            ->with('success', 'Log maintenance berhasil dicatat.');
    }

    public function edit(MaintenanceLog $maintenanceLog)
    {
        return Inertia::render('Maintenance/Logs/Edit', [
            'log' => $maintenanceLog,
            'assets' => Asset::orderBy('name')->get(['id', 'asset_code', 'name']),
            'users' => User::orderBy('name')->get(['id', 'name', 'email']),
        ]);
    }

    public function update(Request $request, MaintenanceLog $maintenanceLog)
    {
        $validated = $request->validate([
            'asset_id' => 'sometimes|required|exists:assets,id',
            'maintenance_date' => 'sometimes|required|date',
            'maintenance_type' => 'sometimes|required|string|max:50',
            'status' => 'sometimes|required|in:scheduled,in_progress,completed,cancelled,postponed',
            'work_description' => 'sometimes|required|string',
            'action_taken' => 'nullable|string',
            'parts_used' => 'nullable|string',
            'actual_hours' => 'nullable|numeric|min:0',
            'actual_cost' => 'nullable|numeric|min:0',
            'technician_name' => 'nullable|string|max:255',
            'technician_contact' => 'nullable|string|max:255',
            'next_suggested_date' => 'nullable|date',
            'photos' => 'nullable|array',
            'documents' => 'nullable|array',
            'notes' => 'nullable|string',
        ]);

        $maintenanceLog->update($validated);

        return redirect()->route('maintenance-logs.index')
            ->with('success', 'Log maintenance berhasil diperbarui.');
    }

    public function destroy(MaintenanceLog $maintenanceLog)
    {
        $maintenanceLog->delete();
        return redirect()->route('maintenance-logs.index')
            ->with('success', 'Log maintenance berhasil dihapus.');
    }
}
