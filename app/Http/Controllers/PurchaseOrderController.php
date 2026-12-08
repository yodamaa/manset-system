<?php

namespace App\Http\Controllers;

use App\Models\ProcurementRequest;
use App\Models\PurchaseOrder;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class PurchaseOrderController extends Controller
{
    public function index()
    {
        return Inertia::render('Procurement/Orders/Index', [
            'orders' => PurchaseOrder::with(['procurementRequest', 'vendor', 'issuer'])
                ->orderBy('created_at', 'desc')
                ->paginate(10),
        ]);
    }

    public function create()
    {
        return Inertia::render('Procurement/Orders/Create', [
            'requests' => ProcurementRequest::whereIn('status', ['submitted', 'approved'])->get(['id', 'request_number', 'title']),
            'vendors' => Vendor::where('status', 'active')->get(['id', 'code', 'name']),
            'nextNumber' => 'PO-' . str_pad(PurchaseOrder::withTrashed()->count() + 1, 4, '0', STR_PAD_LEFT),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'procurement_request_id' => 'required|exists:procurement_requests,id',
            'vendor_id' => 'required|exists:vendors,id',
            'po_date' => 'required|date',
            'delivery_date' => 'nullable|date',
            'total_amount' => 'required|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'terms_and_conditions' => 'nullable|string',
        ]);

        $validated['po_number'] = 'PO-' . str_pad(PurchaseOrder::withTrashed()->count() + 1, 4, '0', STR_PAD_LEFT);
        $validated['issued_by'] = Auth::id();
        $validated['issued_at'] = now();
        $validated['grand_total'] = $validated['total_amount'] + ($validated['tax_amount'] ?? 0);
        $validated['status'] = 'issued';
        $validated['line_items'] = [];

        PurchaseOrder::create($validated);

        return redirect()->route('purchase-orders.index')->with('success', 'Purchase Order berhasil dibuat.');
    }

    public function show(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->load(['procurementRequest', 'vendor', 'issuer', 'approver']);

        return Inertia::render('Procurement/Orders/Show', [
            'order' => $purchaseOrder,
        ]);
    }

    public function destroy(PurchaseOrder $purchaseOrder)
    {
        $purchaseOrder->delete();
        return redirect()->route('purchase-orders.index')->with('success', 'Purchase Order berhasil dihapus.');
    }
}
