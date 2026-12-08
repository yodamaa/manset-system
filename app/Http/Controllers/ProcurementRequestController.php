<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Department;
use App\Models\ProcurementRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ProcurementRequestController extends Controller
{
    public function index()
    {
        return Inertia::render('Procurement/Requests/Index', [
            'requests' => ProcurementRequest::with(['user', 'department', 'category', 'approver'])
                ->orderBy('created_at', 'desc')
                ->paginate(10),
        ]);
    }

    public function create()
    {
        return Inertia::render('Procurement/Requests/Create', [
            'categories' => Category::orderBy('name')->get(['id', 'name']),
            'departments' => Department::orderBy('name')->get(['id', 'name']),
            'nextNumber' => 'REQ-' . str_pad(ProcurementRequest::withTrashed()->count() + 1, 4, '0', STR_PAD_LEFT),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'department_id' => 'nullable|exists:departments,id',
            'description' => 'required|string',
            'quantity' => 'required|integer|min:1',
            'unit_of_measure' => 'required|string|max:20',
            'estimated_unit_price' => 'nullable|numeric|min:0',
            'priority' => 'required|in:low,medium,high,critical',
            'required_by' => 'nullable|date',
            'justification' => 'nullable|string',
        ]);

        $validated['request_number'] = 'REQ-' . str_pad(ProcurementRequest::withTrashed()->count() + 1, 4, '0', STR_PAD_LEFT);
        $validated['user_id'] = Auth::id();
        $validated['estimated_total_price'] = ($validated['estimated_unit_price'] ?? 0) * $validated['quantity'];
        $validated['status'] = 'submitted';

        ProcurementRequest::create($validated);

        return redirect()->route('procurement-requests.index')->with('success', 'Request pengadaan berhasil diajukan.');
    }

    public function show(ProcurementRequest $procurementRequest)
    {
        $procurementRequest->load(['user', 'department', 'category', 'approver', 'purchaseOrders.vendor']);

        return Inertia::render('Procurement/Requests/Show', [
            'requestItem' => $procurementRequest,
        ]);
    }

    public function destroy(ProcurementRequest $procurementRequest)
    {
        $procurementRequest->delete();
        return redirect()->route('procurement-requests.index')->with('success', 'Request pengadaan berhasil dihapus.');
    }
}
