<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\MaintenanceSchedule;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MaintenanceScheduleController extends Controller
{
    public function index()
    {
        $schedules = MaintenanceSchedule::with('asset')
            ->orderBy('next_maintenance_date')
            ->paginate(10);

        return Inertia::render('Maintenance/Schedules/Index', [
            'schedules' => $schedules,
        ]);
    }

    public function create()
    {
        return Inertia::render('Maintenance/Schedules/Create', [
            'assets' => Asset::orderBy('name')->get(['id', 'asset_code', 'name']),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'schedule_type' => 'required|string|max:50',
            'next_maintenance_date' => 'required|date',
            'frequency_value' => 'required|integer|min:1',
            'frequency_unit' => 'required|in:days,weeks,months,years',
            'maintenance_type' => 'required|in:preventive,corrective,emergency,calibration',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|string|max:255',
            'estimated_hours' => 'nullable|numeric|min:0',
            'estimated_cost' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,paused,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        MaintenanceSchedule::create($validated);

        return redirect()->route('maintenance-schedules.index')
            ->with('success', 'Jadwal maintenance berhasil dibuat.');
    }

    public function edit(MaintenanceSchedule $maintenanceSchedule)
    {
        return Inertia::render('Maintenance/Schedules/Edit', [
            'schedule' => $maintenanceSchedule,
            'assets' => Asset::orderBy('name')->get(['id', 'asset_code', 'name']),
        ]);
    }

    public function update(Request $request, MaintenanceSchedule $maintenanceSchedule)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'schedule_type' => 'required|string|max:50',
            'next_maintenance_date' => 'required|date',
            'frequency_value' => 'required|integer|min:1',
            'frequency_unit' => 'required|in:days,weeks,months,years',
            'maintenance_type' => 'required|in:preventive,corrective,emergency,calibration',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|string|max:255',
            'estimated_hours' => 'nullable|numeric|min:0',
            'estimated_cost' => 'nullable|numeric|min:0',
            'status' => 'required|in:active,paused,completed,cancelled',
            'notes' => 'nullable|string',
        ]);

        $maintenanceSchedule->update($validated);

        return redirect()->route('maintenance-schedules.index')
            ->with('success', 'Jadwal maintenance berhasil diperbarui.');
    }

    public function destroy(MaintenanceSchedule $maintenanceSchedule)
    {
        $maintenanceSchedule->delete();
        return redirect()->route('maintenance-schedules.index')
            ->with('success', 'Jadwal maintenance berhasil dihapus.');
    }
}
