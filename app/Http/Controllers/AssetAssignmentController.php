<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\AssetAssignment;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class AssetAssignmentController extends Controller
{
    public function index()
    {
        $assignments = AssetAssignment::with(['asset', 'user'])
            ->orderBy('assigned_at', 'desc')
            ->paginate(10);

        return Inertia::render('AssetAssignments/Index', [
            'assignments' => $assignments,
        ]);
    }

    public function create()
    {
        $availableAssets = Asset::where('status', 'available')->get(['id', 'asset_code', 'name']);
        $users = User::orderBy('name')->get(['id', 'name', 'email']);

        return Inertia::render('AssetAssignments/Create', [
            'availableAssets' => $availableAssets,
            'users' => $users,
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'asset_id' => 'required|exists:assets,id',
            'user_id' => 'required|exists:users,id',
            'assigned_at' => 'required|date',
            'expected_return_date' => 'nullable|date|after:assigned_at',
            'condition_at_assignment' => 'required|in:new,good,fair,poor,damaged',
            'assignment_notes' => 'nullable|string',
        ]);

        $asset = Asset::find($validated['asset_id']);

        // Create assignment record
        AssetAssignment::create($validated);

        // Update asset status
        $asset->update([
            'status' => 'assigned',
            'user_id' => $validated['user_id'],
            'assigned_at' => $validated['assigned_at'],
            'expected_return_date' => $validated['expected_return_date'],
            'condition_at_assignment' => $validated['condition_at_assignment'],
        ]);

        return redirect()->route('asset-assignments.index')
            ->with('success', 'Aset berhasil diassign ke user.');
    }

    public function show(AssetAssignment $assetAssignment)
    {
        $assetAssignment->load(['asset', 'user']);

        return Inertia::render('AssetAssignments/Show', [
            'assignment' => $assetAssignment,
        ]);
    }

    public function edit(AssetAssignment $assetAssignment)
    {
        $assetAssignment->load(['asset', 'user']);
        $users = User::orderBy('name')->get(['id', 'name', 'email']);

        return Inertia::render('AssetAssignments/Edit', [
            'assignment' => $assetAssignment,
            'users' => $users,
        ]);
    }

    public function update(Request $request, AssetAssignment $assetAssignment)
    {
        $validated = $request->validate([
            'expected_return_date' => 'nullable|date',
            'assignment_notes' => 'nullable|string',
        ]);

        $assetAssignment->update($validated);

        return redirect()->route('asset-assignments.index')
            ->with('success', 'Penugasan aset berhasil diperbarui.');
    }

    public function destroy(AssetAssignment $assetAssignment)
    {
        $asset = $assetAssignment->asset;
        
        // Return asset to available
        $asset->update([
            'status' => 'available',
            'user_id' => null,
            'assigned_at' => null,
            'expected_return_date' => null,
        ]);

        $assetAssignment->delete();

        return redirect()->route('asset-assignments.index')
            ->with('success', 'Penugasan aset berhasil dibatalkan.');
    }
}
