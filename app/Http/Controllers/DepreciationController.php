<?php

namespace App\Http\Controllers;

use App\Models\Asset;
use App\Models\Category;
use Illuminate\Http\Request;
use Inertia\Inertia;

class DepreciationController extends Controller
{
    public function index()
    {
        $assets = Asset::with('category')
            ->whereNotNull('initial_value')
            ->where('initial_value', '>', 0)
            ->orderBy('purchase_date', 'desc')
            ->paginate(20);

        return Inertia::render('Depreciation/Index', [
            'assets' => $assets,
        ]);
    }

    public function calculate(Request $request)
    {
        $assets = Asset::whereNotNull('initial_value')
            ->where('initial_value', '>', 0)
            ->get();

        foreach ($assets as $asset) {
            if (!$asset->purchase_date || !$asset->category) continue;

            $purchaseDate = $asset->purchase_date;
            $monthsElapsed = now()->diffInMonths($purchaseDate);
            $depreciationRate = $asset->category->depreciation_rate ?? 20;

            // Straight line depreciation
            $annualDepreciation = ($asset->initial_value - $asset->salvage_value) * ($depreciationRate / 100);
            $monthlyDepreciation = $annualDepreciation / 12;
            $totalDepreciation = $monthlyDepreciation * $monthsElapsed;

            $bookValue = max($asset->initial_value - $totalDepreciation, $asset->salvage_value);

            $asset->update([
                'book_value' => $bookValue,
                'depreciation_method' => 'straight_line',
            ]);
        }

        return redirect()->route('depreciation.index')
            ->with('success', 'Depresiasi berhasil dihitung untuk ' . $assets->count() . ' aset.');
    }
}
