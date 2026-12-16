<?php

namespace Tests\Feature;

use App\Models\Asset;
use App\Models\Category;
use App\Models\Location;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MaintenanceTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Asset $asset;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();

        $category = Category::create([
            'category_code' => 'CAT-M1',
            'name' => 'Machinery',
        ]);
        $location = Location::create([
            'code' => 'LOC-M1',
            'name' => 'Workshop',
        ]);

        $this->asset = Asset::create([
            'asset_code' => 'AST-M001',
            'name' => 'Generator',
            'category_id' => $category->id,
            'location_id' => $location->id,
            'condition' => 'good',
            'status' => 'available',
            'purchase_price' => 5000000,
            'initial_value' => 5000000,
            'book_value' => 5000000,
        ]);
    }

    public function test_user_can_create_maintenance_schedule(): void
    {
        $response = $this->actingAs($this->user)->post('/maintenance-schedules', [
            'asset_id' => $this->asset->id,
            'schedule_type' => 'routine',
            'next_maintenance_date' => '2026-12-20',
            'frequency_value' => 1,
            'frequency_unit' => 'months',
            'maintenance_type' => 'preventive',
            'description' => 'Monthly check',
            'assigned_to' => 'Technician A',
            'estimated_hours' => 2,
            'estimated_cost' => 150000,
            'status' => 'active',
            'notes' => 'Bring tools',
        ]);

        $response->assertRedirect(route('maintenance-schedules.index'));
        $this->assertDatabaseHas('maintenance_schedules', [
            'asset_id' => $this->asset->id,
            'maintenance_type' => 'preventive',
            'status' => 'active',
        ]);
    }

    public function test_user_can_create_maintenance_log(): void
    {
        $response = $this->actingAs($this->user)->post('/maintenance-logs', [
            'asset_id' => $this->asset->id,
            'maintenance_date' => '2026-12-16',
            'maintenance_type' => 'corrective',
            'status' => 'completed',
            'work_description' => 'Fixed oil leak',
            'action_taken' => 'Replaced seal',
            'parts_used' => 'Seal',
            'actual_hours' => 3,
            'actual_cost' => 200000,
            'technician_name' => 'John Doe',
            'technician_contact' => '0800000000',
            'next_suggested_date' => '2027-01-16',
            'notes' => 'OK',
        ]);

        $response->assertRedirect(route('maintenance-logs.index'));
        $this->assertDatabaseHas('maintenance_logs', [
            'asset_id' => $this->asset->id,
            'work_description' => 'Fixed oil leak',
            'status' => 'completed',
        ]);
    }

    public function test_user_can_view_maintenance_pages(): void
    {
        $this->actingAs($this->user)->get('/maintenance-schedules')->assertStatus(200);
        $this->actingAs($this->user)->get('/maintenance-logs')->assertStatus(200);
    }
}
