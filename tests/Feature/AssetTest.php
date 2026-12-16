<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Department;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AssetTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Category $category;
    private Location $location;
    private Department $department;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::factory()->create();

        $this->category = Category::create([
            'category_code' => 'CAT-001',
            'name' => 'Electronics',
            'description' => 'Electronic devices',
            'depreciation_rate' => 10.0,
        ]);

        $this->location = Location::create([
            'code' => 'LOC-001',
            'name' => 'Main Office',
            'description' => 'Headquarters',
        ]);

        $this->department = Department::create([
            'code' => 'DEP-001',
            'name' => 'IT Department',
            'location_id' => $this->location->id,
            'description' => 'Information Technology',
        ]);
    }

    public function test_authenticated_user_can_view_assets_list(): void
    {
        $response = $this->actingAs($this->user)->get('/assets');

        $response->assertStatus(200);
    }

    public function test_user_can_create_an_asset(): void
    {
        $assetData = [
            'name' => 'MacBook Pro',
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'department_id' => $this->department->id,
            'brand_manufacturer' => 'Apple',
            'model_type' => 'M1 Max',
            'serial_number' => 'SN123456789',
            'purchase_date' => '2026-01-01',
            'purchase_price' => 25000000,
            'supplier' => 'Apple Store',
            'condition' => 'new',
            'status' => 'available',
            'description' => 'Test laptop',
        ];

        $response = $this->actingAs($this->user)->post('/assets', $assetData);

        $response->assertRedirect('/assets');
        $this->assertDatabaseHas('assets', [
            'name' => 'MacBook Pro',
            'serial_number' => 'SN123456789',
            'status' => 'available',
        ]);
    }

    public function test_user_can_update_an_asset(): void
    {
        $asset = Asset::create([
            'asset_code' => 'AST-0001',
            'name' => 'Old Laptop',
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'department_id' => $this->department->id,
            'condition' => 'fair',
            'status' => 'available',
            'purchase_price' => 10000000,
            'initial_value' => 10000000,
            'book_value' => 10000000,
        ]);

        $response = $this->actingAs($this->user)->put("/assets/{$asset->id}", [
            'name' => 'Updated Laptop',
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'department_id' => $this->department->id,
            'condition' => 'good',
            'status' => 'available',
            'purchase_price' => 10000000,
        ]);

        $response->assertRedirect('/assets');
        $this->assertDatabaseHas('assets', [
            'id' => $asset->id,
            'name' => 'Updated Laptop',
            'condition' => 'good',
        ]);
    }

    public function test_user_can_delete_an_asset(): void
    {
        $asset = Asset::create([
            'asset_code' => 'AST-0002',
            'name' => 'To Be Deleted',
            'category_id' => $this->category->id,
            'location_id' => $this->location->id,
            'department_id' => $this->department->id,
            'condition' => 'poor',
            'status' => 'retired',
            'purchase_price' => 5000000,
            'initial_value' => 5000000,
            'book_value' => 5000000,
        ]);

        $response = $this->actingAs($this->user)->delete("/assets/{$asset->id}");

        $response->assertRedirect('/assets');
        $this->assertSoftDeleted('assets', [
            'id' => $asset->id,
        ]);
    }
}
