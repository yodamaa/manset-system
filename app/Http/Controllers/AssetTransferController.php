<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetTransfer;
use App\Models\Department;
use App\Models\Location;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class AssetTransferController extends Controller
{
    public function index()
    {
        $transfers = AssetTransfer::with(['asset.location', 'asset.department', 'fromLocation', 'toLocation', 'fromDepartment', 'toDepartment', 'approver'])
            ->orderBy('transfer_date', 'desc')
            ->paginate(10);

        return Inertia::render('AssetTransfers/Index', [
            'transfers' => $transfers,
        ]);
    }

    public function create()
    {
        $assets = Asset::whereIn('status', ['available', 'assigned'])->get(['id', 'asset_code', 'name', 'location_id', 'department_id']);
        $locations = Location::orderBy('name')->get(['id', 'name', 'code']);
        $departments = Department::orderBy('name')->get(['id', 'name', 'code']);

        return Inertia::render('AssetTransfers/Create', [
            'assets' => $assets,
            'locations' => $locations,
            'departments' => $departments,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'to_location_id' => 'nullable|exists:locations,id',
            'to_department_id' => 'nullable|exists:departments,id',
            'transfer_date' => 'required|date',
            'transfer_reason' => 'nullable|string',
        ]);

        $asset = Asset::find($validated['asset_id']);

        $validated['from_location_id'] = $asset->location_id;
        $validated['from_department_id'] = $asset->department_id;
        $validated['approved_by'] = Auth::id();
        $validated['approval_date'] = now();

        AssetTransfer::create($validated);

        // Update asset location/department
        $asset->update([
            'location_id' => $validated['to_location_id'] ?? $asset->location_id,
            'department_id' => $validated['to_department_id'] ?? $asset->department_id,
        ]);

        return redirect()->route('asset-transfers.index')
            ->with('success', 'Transfer aset berhasil dicatat.');
    }

    public function show(AssetTransfer $assetTransfer)
    {
        $assetTransfer->load(['asset.location', 'asset.department', 'fromLocation', 'toLocation', 'fromDepartment', 'toDepartment', 'approver']);

        return Inertia::render('AssetTransfers/Show', [
            'transfer' => $assetTransfer,
        ]);
    }

    public function destroy(AssetTransfer $assetTransfer)
    {
        $assetTransfer->delete();

        return redirect()->route('asset-transfers.index')
            ->with('success', 'Data transfer berhasil dihapus.');
    }
}
