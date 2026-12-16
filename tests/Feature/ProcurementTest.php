<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Department;
use App\Models\ProcurementRequest;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProcurementTest extends TestCase
{
    use RefreshDatabase;

    private User $user;
    private Category $category;
    private Department $department;
    private Vendor $vendor;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();

        $this->category = Category::create([
            'category_code' => 'CAT-P1',
            'name' => 'Office Equipment',
        ]);

        $this->department = Department::create([
            'code' => 'DEP-P1',
            'name' => 'Procurement Department',
            'location_id' => null,
        ]);

        $this->vendor = Vendor::create([
            'code' => 'VEN-001',
            'name' => 'PT Test Supplier',
            'type' => 'Manufacturer',
            'contact_person' => 'Test Person',
            'phone' => '0812345678',
            'email' => 'test@vendor.com',
            'status' => 'active',
        ]);
    }

    public function test_authenticated_user_can_view_vendors(): void
    {
        $response = $this->actingAs($this->user)->get('/vendors');
        $response->assertStatus(200);
    }

    public function test_user_can_create_procurement_request(): void
    {
        $requestData = [
            'title' => 'Laptop x 10 units',
            'category_id' => $this->category->id,
            'department_id' => $this->department->id,
            'description' => 'Laptop untuk tim operasional',
            'quantity' => 10,
            'unit_of_measure' => 'unit',
            'estimated_unit_price' => 5000000,
            'priority' => 'high',
            'required_by' => '2026-12-30',
            'justification' => 'Kebutuhan operasional semester ganjil',
        ];

        $response = $this->actingAs($this->user)->post('/procurement-requests', $requestData);

        $response->assertRedirect('/procurement-requests');
        $this->assertDatabaseHas('procurement_requests', [
            'request_number' => 'REQ-0001',
            'title' => 'Laptop x 10 units',
            'user_id' => $this->user->id,
            'status' => 'submitted',
            'estimated_total_price' => 50000000.00,
        ]);
    }

    public function test_user_can_create_purchase_order(): void
    {
        $procurementRequest = ProcurementRequest::create([
            'request_number' => 'REQ-0099',
            'title' => 'Monitor x 5 units',
            'description' => 'Monitor LED 24 inch',
            'quantity' => 5,
            'unit_of_measure' => 'unit',
            'estimated_unit_price' => 1500000,
            'priority' => 'medium',
            'user_id' => $this->user->id,
            'status' => 'submitted',
        ]);

        $poData = [
            'procurement_request_id' => $procurementRequest->id,
            'vendor_id' => $this->vendor->id,
            'po_date' => '2026-12-17',
            'delivery_date' => '2027-01-17',
            'total_amount' => 7500000,
            'tax_amount' => 750000,
            'terms_and_conditions' => 'Term Net 30',
        ];

        $response = $this->actingAs($this->user)->post('/purchase-orders', $poData);

        $response->assertRedirect('/purchase-orders');
        $this->assertDatabaseHas('purchase_orders', [
            'po_number' => 'PO-0001',
            'procurement_request_id' => $procurementRequest->id,
            'vendor_id' => $this->vendor->id,
            'status' => 'issued',
            'grand_total' => 8250000.00,
        ]);
    }

    public function test_user_can_view_procurement_pages(): void
    {
        $this->actingAs($this->user)->get('/procurement-requests')->assertStatus(200);
        $this->actingAs($this->user)->get('/purchase-orders')->assertStatus(200);
        $this->actingAs($this->user)->get('/vendors')->assertStatus(200);
    }
}
