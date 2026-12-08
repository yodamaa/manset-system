<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Department;
use App\Models\Location;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Inertia\Inertia;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $query = Asset::with(['category', 'location', 'department', 'user']);

        // Filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('asset_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('serial_number', 'like', "%{$search}%");
            });
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('location_id')) {
            $query->where('location_id', $request->location_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('condition')) {
            $query->where('condition', $request->condition);
        }

        $assets = $query->orderBy('created_at', 'desc')->paginate(10)->withQueryString();

        return Inertia::render('Assets/Index', [
            'assets' => $assets,
            'categories' => Category::orderBy('name')->get(['id', 'name', 'category_code']),
            'locations' => Location::orderBy('name')->get(['id', 'name', 'code']),
            'filters' => $request->only(['search', 'category_id', 'location_id', 'status', 'condition']),
        ]);
    }

    public function create()
    {
        return Inertia::render('Assets/Create', [
            'categories' => Category::orderBy('name')->get(['id', 'name', 'category_code']),
            'locations' => Location::orderBy('name')->get(['id', 'name', 'code']),
            'departments' => Department::orderBy('name')->get(['id', 'name', 'code']),
            'users' => User::orderBy('name')->get(['id', 'name', 'email']),
            'nextCode' => $this->generateAssetCode(),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'location_id' => 'nullable|exists:locations,id',
            'department_id' => 'nullable|exists:departments,id',
            'brand_manufacturer' => 'nullable|string|max:255',
            'model_type' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255|unique:assets,serial_number',
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
            'warranty_period' => 'nullable|integer|min:0',
            'warranty_expiry_date' => 'nullable|date',
            'condition' => 'required|in:new,good,fair,poor,damaged',
            'status' => 'required|in:available,assigned,under_maintenance,retired',
            'description' => 'nullable|string',
            'photos.*' => 'nullable|image|max:2048',
            'attachments.*' => 'nullable|file|max:5120',
        ]);

        $validated['asset_code'] = $this->generateAssetCode();
        $validated['initial_value'] = $validated['purchase_price'] ?? 0;
        $validated['book_value'] = $validated['initial_value'];

        // Handle photos
        if ($request->hasFile('photos')) {
            $photos = [];
            foreach ($request->file('photos') as $photo) {
                $photos[] = $photo->store('assets/photos', 'public');
            }
            $validated['photos'] = $photos;
        }

        // Handle attachments
        if ($request->hasFile('attachments')) {
            $attachments = [];
            foreach ($request->file('attachments') as $file) {
                $attachments[] = $file->store('assets/attachments', 'public');
            }
            $validated['attachments'] = $attachments;
        }

        Asset::create($validated);

        return redirect()->route('assets.index')->with('success', 'Aset berhasil dibuat.');
    }

    public function show(Asset $asset)
    {
        $asset->load(['category', 'location', 'department', 'user', 'assignments.user', 'transfers']);

        return Inertia::render('Assets/Show', [
            'asset' => $asset,
        ]);
    }

    public function edit(Asset $asset)
    {
        return Inertia::render('Assets/Edit', [
            'asset' => $asset,
            'categories' => Category::orderBy('name')->get(['id', 'name', 'category_code']),
            'locations' => Location::orderBy('name')->get(['id', 'name', 'code']),
            'departments' => Department::orderBy('name')->get(['id', 'name', 'code']),
            'users' => User::orderBy('name')->get(['id', 'name', 'email']),
        ]);
    }

    public function update(Request $request, Asset $asset)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'nullable|exists:categories,id',
            'location_id' => 'nullable|exists:locations,id',
            'department_id' => 'nullable|exists:departments,id',
            'brand_manufacturer' => 'nullable|string|max:255',
            'model_type' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255|unique:assets,serial_number,' . $asset->id,
            'purchase_date' => 'nullable|date',
            'purchase_price' => 'nullable|numeric|min:0',
            'supplier' => 'nullable|string|max:255',
            'warranty_period' => 'nullable|integer|min:0',
            'warranty_expiry_date' => 'nullable|date',
            'condition' => 'required|in:new,good,fair,poor,damaged',
            'status' => 'required|in:available,assigned,under_maintenance,retired',
            'description' => 'nullable|string',
            'photos.*' => 'nullable|image|max:2048',
            'attachments.*' => 'nullable|file|max:5120',
        ]);

        if ($request->hasFile('photos')) {
            $photos = $asset->photos ?? [];
            foreach ($request->file('photos') as $photo) {
                $photos[] = $photo->store('assets/photos', 'public');
            }
            $validated['photos'] = $photos;
        }

        if ($request->hasFile('attachments')) {
            $attachments = $asset->attachments ?? [];
            foreach ($request->file('attachments') as $file) {
                $attachments[] = $file->store('assets/attachments', 'public');
            }
            $validated['attachments'] = $attachments;
        }

        $asset->update($validated);

        return redirect()->route('assets.index')->with('success', 'Aset berhasil diperbarui.');
    }

    public function destroy(Asset $asset)
    {
        $asset->delete();
        return redirect()->route('assets.index')->with('success', 'Aset berhasil dihapus.');
    }

    /**
     * Generate next asset code: AST-0001
     */
    private function generateAssetCode(): string
    {
        $last = Asset::withTrashed()->orderByDesc('id')->first();
        $number = $last ? ((int) substr($last->asset_code, -4)) + 1 : 1;
        return 'AST-' . str_pad($number, 4, '0', STR_PAD_LEFT);
    }
}