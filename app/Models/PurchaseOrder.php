<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PurchaseOrder extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'po_number', 'procurement_request_id', 'vendor_id', 'po_date', 'delivery_date',
        'status', 'terms_and_conditions', 'total_amount', 'tax_amount', 'grand_total',
        'issued_by', 'issued_at', 'approved_by', 'approved_at', 'line_items', 'attachments',
    ];

    protected $casts = [
        'po_date' => 'date',
        'delivery_date' => 'date',
        'issued_at' => 'datetime',
        'approved_at' => 'datetime',
        'total_amount' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'line_items' => 'array',
        'attachments' => 'array',
    ];

    public function procurementRequest()
    {
        return $this->belongsTo(ProcurementRequest::class);
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function issuer()
    {
        return $this->belongsTo(User::class, 'issued_by');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }
}
