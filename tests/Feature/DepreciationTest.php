<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DepreciationTest extends TestCase
{
    use RefreshDatabase;

    public function test_calculate_depreciation_updates_book_value(): void
    {
        $user = User::factory()->create();
        $category = Category::create([
            'category_code' => 'CAT-D1',
            'name' => 'IT',
            'depreciation_rate' => 20,
        ]);
        $location = Location::create([
            'code' => 'LOC-D1',
            'name' => 'HQ',
        ]);

        $asset = Asset::create([
            'asset_code' => 'AST-D001',
            'name' => 'Laptop Dep',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'condition' => 'good',
            'status' => 'available',
            'purchase_date' => now()->subMonths(12)->toDateString(),
            'purchase_price' => 12000000,
            'initial_value' => 12000000,
            'salvage_value' => 2000000,
            'book_value' => 12000000,
        ]);

        $response = $this->actingAs($user)->post('/depreciation/calculate');

        $response->assertRedirect(route('depreciation.index'));
        $asset->refresh();

        // annual depreciation = (12,000,000 - 2,000,000) * 20% = 2,000,000
        // monthly = 166,666.67; 12 months = 2,000,000; book = 10,000,000
        $this->assertEquals(10000000.00, (float) $asset->book_value);
        $this->assertEquals('straight_line', $asset->depreciation_method);
    }
}
