<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class ProcurementRequest extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'request_number', 'user_id', 'department_id', 'category_id', 'title', 'description',
        'quantity', 'unit_of_measure', 'estimated_unit_price', 'estimated_total_price',
        'priority', 'required_by', 'justification', 'status', 'approved_by', 'approved_at',
        'approval_notes', 'attachments',
    ];

    protected $casts = [
        'required_by' => 'date',
        'approved_at' => 'datetime',
        'estimated_unit_price' => 'decimal:2',
        'estimated_total_price' => 'decimal:2',
        'attachments' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function purchaseOrders()
    {
        return $this->hasMany(PurchaseOrder::class);
    }
}
