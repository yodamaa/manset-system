<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Asset extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'asset_code',
        'name',
        'category_id',
        'location_id',
        'department_id',
        'brand_manufacturer',
        'model_type',
        'serial_number',
        'purchase_date',
        'purchase_price',
        'supplier',
        'warranty_period',
        'warranty_expiry_date',
        'condition',
        'status',
        'description',
        'photos',
        'attachments',
        'user_id',
        'assigned_at',
        'expected_return_date',
        'condition_at_assignment',
        'assignment_notes',
        'depreciation_method',
        'salvage_value',
        'book_value',
        'initial_value',
    ];

    protected $casts = [
        'photos' => 'json',
        'attachments' => 'json',
        'purchase_date' => 'date',
        'warranty_expiry_date' => 'date',
        'assigned_at' => 'datetime',
        'expected_return_date' => 'date',
        'purchase_price' => 'decimal:2',
        'salvage_value' => 'decimal:2',
        'book_value' => 'decimal:2',
        'initial_value' => 'decimal:2',
    ];

    // Relasi
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function assignments()
    {
        return $this->hasMany(AssetAssignment::class);
    }

    public function transfers()
    {
        return $this->hasMany(AssetTransfer::class);
    }
}